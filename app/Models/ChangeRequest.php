<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChangeRequest extends Model
{
    protected $table = 'change_request';

    protected $fillable = [
        'docnumber',
        'created_by',
        'old_data',
        'new_data',
        'approvers',
        'status',
        'date_approve',
        'approved_by',
        'remarks',
        'file'
    ];
}
