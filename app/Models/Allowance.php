<?php

namespace App\Models;

use App\Traits\CastNumericStrings;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Allowance extends Model
{
    use HasFactory, CastNumericStrings;

    protected $table = 'allowances';

    protected $fillable = [
        'idacct','idtype','idmethod','amount','period'
    ];

    public static function getAllowances($id, $allowanceMethod, $req = array()){
        $sort = $req['sort'] ?? null;
        $search = $req['search'] ?? null;

        $query = self::select('allowances.id', 'allowances.idtype', 'allowances_type.type', 'allowances.idmethod', 'allowances.amount', 'allowances.period')
            ->leftJoin('allowances_type', 'allowances.idtype', '=', 'allowances_type.id')
            ->where('allowances.idacct', $id);

        if (!is_null($sort)){
            $query->orderBy('allowances_type.type', $sort);
        }

        $setAllowances = $query->paginate(5);

        if (!empty($setAllowances)) {
            $allowances = $setAllowances->toArray()['data'];
        
            foreach ($allowances as &$allowance) {  // Use reference `&` to modify the array
                if (isset($allowance['idmethod'])) {
                    $values = array_column($allowanceMethod, 'id');
                    $index = array_search($allowance['idmethod'], $values);
                    $allowance['method'] = $index !== false ? $allowanceMethod[$index]['text'] : '';
                }
        
                $allowance['period_arr'] = isset($allowance['period']) ? json_decode($allowance['period'], true) : [];
                if (!empty($allowance['period_arr']) && is_array($allowance['period_arr'])) {
                    $period = [];
                    if (in_array(1, $allowance['period_arr'])) {
                        $period[] = '1st half';
                    }
                    if (in_array(2, $allowance['period_arr'])) {
                        $period[] = '2nd half';
                    }
                    $allowance['period'] = implode(' and ', $period);
                }
            }

            if (!is_null($search)) {
                $allowances = array_filter($allowances, function ($allowance) use ($search) {
                    return stripos($allowance['type'] ?? '', $search) !== false || 
                           stripos($allowance['method'] ?? '', $search) !== false || 
                           stripos((string) $allowance['amount'] ?? '', str_replace(',', '', $search)) !== false ||
                           stripos($allowance['period'] ?? '', $search) !== false;
                });
            
                $allowances = array_values($allowances);
            }
        
            $setAllowances = collect([
                'current_page' => $setAllowances->currentPage(),
                'data' => $allowances,
                'first_page_url' => $setAllowances->url(1),
                'from' => $setAllowances->firstItem(),
                'last_page' => $setAllowances->lastPage(),
                'last_page_url' => $setAllowances->url($setAllowances->lastPage()),
                'next_page_url' => $setAllowances->nextPageUrl(),
                'per_page' => $setAllowances->perPage(),
                'prev_page_url' => $setAllowances->previousPageUrl(),
                'to' => $setAllowances->lastItem(),
                'total' => $setAllowances->total(),
            ]);
        }

        return $setAllowances;
    }
}
