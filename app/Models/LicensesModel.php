<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LicensesModel extends Model
{
    use HasFactory;

    protected $table = 'licenses';

    protected $fillable = [
        'idacct',
        'type',
        'number'
    ];

    public static function licenses($id){
        $licenses = self::where('idacct', $id)->get();

        $data =[];
        foreach($licenses as $item) {
            $data[] = array(
                'idacct' => $item->idacct, 
                'type' => $item->type, 
                'number' => $item->number
            );
        }
        return $data;
    }
}
