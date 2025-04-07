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
    
    public static function getLeaves($id, $type = null, $req = array()) {
        
        $paginate = !is_null($type) && $type === 'leaves_entitlement' ? 5 : 3;
        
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
            })->leftJoin('leaves AS c', 'a.idleave', '=', 'c.id')
            ->select('a.id', 'a.idacct', 'a.idleave', 'c.type', 'a.entitle',
            DB::raw('IFNULL(lc.used, 0) AS used'),
            DB::raw('IFNULL(lc.pending, 0) AS pending'),
            DB::raw('a.entitle - (IFNULL(lc.used, 0) + IFNULL(lc.pending, 0)) AS balance'),
            'a.eto_stat', 'c.color')
            ->where('a.idacct', $id);
            
        if (!is_null($sort)){
            $query->orderBy('c.type', $sort);
        };
        
        if(isset($type) && $type){
            $leaves_record = $query->paginate($paginate);
            $pagination = array(
                'total' => $leaves_record->total(),
                'per_page' => $leaves_record->perPage(),
                'current_page' => $leaves_record->currentPage(),
                'last_page' => $leaves_record->lastPage(),
                'from' => $leaves_record->firstItem(),
                'to' => $leaves_record->lastItem(),
            );
        }else{
            $leaves_record = $query->get();
            $pagination = array();
        }
        
        $data = [];
        foreach($leaves_record as $leave){
            $data[] = array(
                'id' => $leave->id,
                'idleave' => $leave->idleave,
                'leavetype' => $leave->type,
                'entitle' => $leave->entitle,
                'used' => $leave->used,
                'pending' => $leave->pending,
                'balance' => $leave->balance,
                'color' => $leave->color,
            );
        }
        
        if (!is_null($search)) {
            $data = array_filter($data, function ($leave) use ($search) {
                return stripos($leave['leavetype'] ?? '', $search) !== false ||
                       stripos((string) $leave['entitle'] ?? '', str_replace(',', '', $search)) !== false ||
                       stripos((string) $leave['used'] ?? '', str_replace(',', '', $search)) !== false ||
                       stripos((string) $leave['balance'] ?? '', str_replace(',', '', $search)) !== false;
            });
        
            $data = array_values($data);
        }


        
        return [
            'data' => $data,
            'pagination' => $pagination,
        ];
    }
}
