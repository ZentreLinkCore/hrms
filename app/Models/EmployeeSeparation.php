<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EmployeeSeparation extends Model
{
    use SoftDeletes;

    protected $table = 'employee_separation';

    protected $fillable = [
        'idacct',
        'separation_type',
        'reason',
        'filed_date',
        'last_working_day',
        'effective_date',
        'status',
        'approved_by',
        'approved_date',
        'remarks',
        'created_by',
    ];

    public function account()
    {
        return $this->belongsTo(Account::class, 'idacct');
    }

    public function clearance()
    {
        return $this->hasMany(EmployeeClearance::class, 'id_separation');
    }
}
