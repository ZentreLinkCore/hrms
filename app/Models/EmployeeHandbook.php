<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EmployeeHandbook extends Model
{
    use HasFactory;

    protected $table = 'employee_handbook';

    protected $fillable = [
        'company_id',
        'doctype',
        'attachment',
    ];

    public static function empHandbookByID($id) {
        $emphandbook = self::select(columns: ['employee_handbook.doctype'
                    ])
                    ->where('employee_handbook.id', $id)
                    ->first();

        return $emphandbook;
    }
}
