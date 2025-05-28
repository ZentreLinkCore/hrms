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

    public static function companyAttachment($id) {
        $comp_attach = self::where('company_id', $id)->get();

        $data = [];
        foreach($comp_attach as $item) {
            $data[] = array(
                'company_id' => $item->company_id,
                'doctype' => $item->doctype,
                'attachment' => $item->filename
            );
        }
        return $data;
    }

    public static function empHandbookByID($id) {
        $emphandbook = self::select(columns: ['employee_handbook.doctype'
                    ])
                    ->where('employee_handbook.id', $id)
                    ->first();

        return $emphandbook;
    }
}
