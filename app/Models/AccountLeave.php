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
        $leaves = DB::table('vw_account_leaves')->select('id','type', 'entitle', 'used', 'balance', 'pending_bal')
            ->where('idacct', $id)->get();
        
        $data = [];
        foreach($leaves as $item){
            $data[] = array(
                'id' => $item->id,
                'leavetype' => $item->type,
                'entitle' => $item->entitle,
                'used' => $item->used,
                'balance' => $item->balance,
                'pending_bal' => $item->pending_bal,
            );
        }
        
        return $data;
    }
}
