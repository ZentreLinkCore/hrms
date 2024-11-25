<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SchoolBackground extends Model
{
    use HasFactory;

    protected $table = 'educational';

    protected $fillable = [
        'idacct',
        'from',
        'to',
        'lvl',
        'school'
    ];

    public static function education($id){
        $education = self::where('idacct', $id)->get();

        $data = [];
        foreach($education as $item){
            $data[] = array(
                'id' => $item->id,
                'from' => $item->from,
                'to' => $item->to,
                'lvl' => $item->lvl,
                'school' => $item->school,
            );
        }

        return $data;
    }
}
