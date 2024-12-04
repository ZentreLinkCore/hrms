<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyAttachment extends Model
{
    use HasFactory;

    protected $table = 'company_attachment';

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
