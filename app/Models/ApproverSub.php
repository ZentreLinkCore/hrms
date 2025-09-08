<?php

namespace App\Models;

use App\Models\ApproverList;
use App\Traits\CastNumericStrings;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;

class ApproverSub extends Model
{
    use CastNumericStrings;
    
    protected $table = 'approver_sub';
    
    protected $fillable = [
        'approver_list_id',
        'idacct',
        'sdate',
        'edate',
        'status',
    ];

    public function approverList() {
        return $this->belongsTo(ApproverList::class, 'approver_list_id');
    }
    
    public function account() {
        return $this->belongsTo(Account::class, 'idacct')
            ->select(
                'accounts.id', 
                DB::raw("CONCAT(accounts.fname, ' ', accounts.lname) as approver_name"), 
                'positions.name as position_name',
                'accounts.pic')
            ->leftJoin('accountjob', 'accounts.id', '=', 'accountjob.idacct')
            ->leftJoin('positions', 'accountjob.posid', '=', 'positions.id');
    }
}
