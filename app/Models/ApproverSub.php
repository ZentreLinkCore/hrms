<?php

namespace App\Models;

use App\Models\ApproverList;
use Illuminate\Database\Eloquent\Model;

class ApproverSub extends Model
{
    protected $table = 'approver_sub';
    
    protected $fillable = [
        'approver_list_id',
        'idacct',
        'sdate',
        'edate',
        'status',
    ];

    public function approverList()
    {
        return $this->belongsTo(ApproverList::class, 'approver_list_id');
    }
}
