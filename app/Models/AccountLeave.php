<?php

namespace App\Models;

use App\Traits\CastNumericStrings;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;

class AccountLeave extends Model
{
    use CastNumericStrings;
    
    protected $table = 'account_leaves';
    
    protected $fillable = [
        'idacct','idleave','entitle', 'balance'
    ];
    
    public static function getLeaves($id, $type = false, $req = []) 
    {
        $paginate = $type ? 5 : null;
        $sort = $req['sort'] ?? null;
        $search = $req['search'] ?? null;

        $leaveCounts = AppLeave::select('idleave', 'idacct')
            ->selectRaw('SUM(CASE WHEN `status` = 1 THEN 1 ELSE 0 END) AS used')
            ->selectRaw('SUM(CASE WHEN `status` = 0 THEN 1 ELSE 0 END) AS pending')
            ->groupBy('idleave', 'idacct');

        $query = self::from('account_leaves AS a')
            ->leftJoinSub($leaveCounts, 'lc', function ($join) {
                $join->on('a.idleave', '=', 'lc.idleave')
                     ->on('a.idacct', '=', 'lc.idacct');
            })
            ->leftJoin('leaves AS c', 'a.idleave', '=', 'c.id')
            ->select(
                'a.id', 'a.idacct', 'a.idleave', 'c.type', 'a.entitle',
                DB::raw('IFNULL(lc.used, 0) AS used'),
                DB::raw('IFNULL(lc.pending, 0) AS pending'),
                DB::raw('a.entitle - (IFNULL(lc.used, 0) + IFNULL(lc.pending, 0)) AS balance'),
                'a.eto_stat', 'c.color'
            )
            ->where('a.idacct', $id);

        if ($sort) {
            $query->orderBy('c.type', $sort);
        }

        $leavesRecord = $paginate ? $query->paginate($paginate) : $query->get();

        $data = $leavesRecord->map(function ($leave) {
            return [
                'id' => $leave->id,
                'idleave' => $leave->idleave,
                'leavetype' => $leave->type,
                'entitle' => $leave->entitle,
                'used' => $leave->used,
                'pending' => $leave->pending,
                'balance' => $leave->balance,
                'color' => $leave->color,
            ];
        })->toArray();

        if ($search) {
            $data = array_filter($data, function ($leave) use ($search) {
                return stripos($leave['leavetype'] ?? '', $search) !== false ||
                       stripos((string) $leave['entitle'] ?? '', str_replace(',', '', $search)) !== false ||
                       stripos((string) $leave['used'] ?? '', str_replace(',', '', $search)) !== false ||
                       stripos((string) $leave['balance'] ?? '', str_replace(',', '', $search)) !== false;
            });

            $data = array_values($data);
        }

        $response = ['data' => $data];

        if ($paginate) {
            $response = array_merge($response, [
                'total' => $leavesRecord->total(),
                'per_page' => $leavesRecord->perPage(),
                'current_page' => $leavesRecord->currentPage(),
                'last_page' => $leavesRecord->lastPage(),
                'from' => $leavesRecord->firstItem(),
                'to' => $leavesRecord->lastItem(),
            ]);
        }

        return $response;
    }
}
