<?php

namespace App\Models;

use App\Traits\CastNumericStrings;
use Illuminate\Database\Eloquent\Model;

class AccessType extends Model
{
    use CastNumericStrings;
    
    protected $table = 'accesstype';
    
    protected $fillable = [
        'type',
        'employees_portal_access',
        'manager_portal_access',
        'hr_portal_access',
        'tk_portal_access',
        'payroll_portal_access',
        'adm_portal_access'
    ];
}
