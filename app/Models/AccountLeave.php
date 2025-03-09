<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;

class AccountLeave extends Model
{
    protected $table = 'account_leaves';
    
    protected $fillable = [
        'idacct','idleave','entitle', 'balance'
    ];
    
    public static function getLeaves($id)
    {
        $leaveCounts = AppLeave::select('idleave', 'idacct')
            ->selectRaw('SUM(CASE WHEN `status` = 1 THEN 1 ELSE 0 END) AS used')
            ->selectRaw('SUM(CASE WHEN `status` = 0 THEN 1 ELSE 0 END) AS pending')
            ->groupBy('idleave', 'idacct');
            
        $leaves_record = self::from('account_leaves AS a')
            ->leftJoinSub($leaveCounts, 'lc', function ($join) {
                $join->on('a.idleave', '=', 'lc.idleave')
                     ->on('a.idacct', '=', 'lc.idacct');
            })->leftJoin('leaves AS c', 'a.idleave', '=', 'c.id')
            ->select('a.id', 'a.idacct', 'a.idleave', 'c.type', 'a.entitle',
            DB::raw('IFNULL(lc.used, 0) AS used'),
            DB::raw('IFNULL(lc.pending, 0) AS pending'),
            DB::raw('a.entitle - (IFNULL(lc.used, 0) + IFNULL(lc.pending, 0)) AS balance'),
            'a.eto_stat', 'c.color')
            ->where('a.idacct', $id)
            ->paginate(3);
        
        $data = [];
        foreach($leaves_record as $leave){
            $data[] = array(
                'idleave' => $leave->idleave,
                'leavetype' => $leave->type,
                'entitle' => $leave->entitle,
                'used' => $leave->used,
                'pending' => $leave->pending,
                'balance' => $leave->balance,
                'color' => $leave->color,
            );
        }
        
        return [
            'data' => $data,
            'pagination' => [
                'total' => $leaves_record->total(),
                'per_page' => $leaves_record->perPage(),
                'current_page' => $leaves_record->currentPage(),
                'last_page' => $leaves_record->lastPage(),
                'from' => $leaves_record->firstItem(),
                'to' => $leaves_record->lastItem(),
            ],
        ];
    }
}
