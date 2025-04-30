<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;

class ApproverList extends Model
{
    protected $table = 'approver_list';

    protected $fillable = [
        'approver_matrix_id',
        'idacct',
        'sort',
        'status',
    ];

    public function approverMatrix() {
        return $this->belongsTo(ApproverMatrix::class, 'approver_matrix_id');
    }
    
    public function approverSub() {
        return $this->hasMany(ApproverSub::class, 'approver_list_id');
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
