<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeClearance extends Model
{
    protected $table = 'employee_clearance';

    protected $fillable = [
        'id_separation',
        'area',
        'status',
        'accountability',
        'amount',
        'cleared_by',
        'signed_by',
        'signed_date',
        'remarks',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    public function separation()
    {
        return $this->belongsTo(EmployeeSeparation::class, 'id_separation');
    }
}
