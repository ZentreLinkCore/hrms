<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TkFinalPayAuditTrail extends Model
{
    protected $table = 'tk_final_pay_audit_trails';

    protected $fillable = [
        'account_id',
        'user',
        'action',
        'timestamp',
        'remarks',
    ];

    protected $casts = [
        'id' => 'integer',
        'account_id' => 'integer',
        'timestamp' => 'datetime',
    ];

    public function account()
    {
        return $this->belongsTo(Account::class, 'account_id', 'id');
    }
}
