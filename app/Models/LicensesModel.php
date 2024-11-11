<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LicensesModel extends Model
{
    use HasFactory;

    protected $table = 'licenses';

    protected $fillable = [
        'userid',
        'type',
        'number'
    ];

    public static function licenses($id){
        $licenses = self::where('userid', $id)->get();

        $data =[];
        foreach($licenses as $item) {
            $data[] = array(
                'userid' => $item->userid, 
                'type' => $item->type, 
                'number' => $item->number
            );
        }
        return $data;
    }
}
