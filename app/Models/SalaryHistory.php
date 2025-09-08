<?php

namespace App\Models;

use App\Traits\CastNumericStrings;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;

class SalaryHistory extends Model
{
    use CastNumericStrings;
    
    protected $table = 'salary_history';

    public $timestamps = false;

    protected $fillable = [
        'idacct',
        'amount',
        'effective_date',
        'status'
    ];

    public static function getSalaryHistory($req = array()){
        
        $search = $req['search'] ?? null;

        $setSalaryHistory = SalaryHistory::where('idacct', $req['idacct'])->orderByRaw('id DESC')->paginate(3);

        if($setSalaryHistory->isNotEmpty()){
            $getSalaryHistory = $setSalaryHistory;
        }else{
            $getSalaryHistory = DB::table('vw_accounts_details')
                ->select('salary as amount', 'hire_date as effective_date', 'status')
                ->where('id', $req['idacct'])
                ->paginate(3);
        }

        $statusMap = [
            0 => 'Old',
            1 => 'Current',
            2 => 'Pending',
        ];

        $data = [];
        foreach($getSalaryHistory as $salhis){
            $salhis->stat_str = $statusMap[$salhis->status] ?? 'Unknown';

            $data[] = array(
                'amount' => number_format((float)$salhis->amount, 2, '.', ','),
                'effective_date' => date("F j, Y", strtotime($salhis->effective_date)),
                'stat_str' => $salhis->stat_str,
                'status' => $salhis->status,
            );
        }
        
        if (!is_null($search)) {
            $data = array_filter($data, function ($dt) use ($search) {
                return stripos($dt['stat_str'] ?? '', $search) !== false || 
                       stripos($dt['effective_date'] ?? '', $search) !== false || 
                       stripos(str_replace(',', '', $dt['amount']), $search) !== false ||
                       stripos($dt['status'] ?? '', $search) !== false;
            });
        
            $data = array_values($data);
        }

        $getSalaryHistory = collect([
            'current_page' => $getSalaryHistory->currentPage(),
            'data' => $data,
            'first_page_url' => $getSalaryHistory->url(1),
            'from' => $getSalaryHistory->firstItem(),
            'last_page' => $getSalaryHistory->lastPage(),
            'last_page_url' => $getSalaryHistory->url($getSalaryHistory->lastPage()),
            'next_page_url' => $getSalaryHistory->nextPageUrl(),
            'per_page' => $getSalaryHistory->perPage(),
            'prev_page_url' => $getSalaryHistory->previousPageUrl(),
            'to' => $getSalaryHistory->lastItem(),
            'total' => $getSalaryHistory->total(),
        ]);

        return $getSalaryHistory;
    }
}
