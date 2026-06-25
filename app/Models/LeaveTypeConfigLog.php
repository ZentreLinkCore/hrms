<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeaveTypeConfigLog extends Model
{
    protected $table = 'leave_type_config_logs';

    protected $fillable = [
        'idleave',
        'action',
        'user',
    ];

    public function leave()
    {
        return $this->belongsTo(Leave::class, 'idleave');
    }
}
