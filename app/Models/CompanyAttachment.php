<?php

namespace App\Models;

use App\Traits\CastNumericStrings;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CompanyAttachment extends Model
{
    use CastNumericStrings;
    
    use HasFactory;

    protected $table = 'employee_handbook';

    protected $fillable = [
        'company_id',
        'doctype',
        'attachment'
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
}
