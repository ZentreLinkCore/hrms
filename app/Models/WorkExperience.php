<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkExperience extends Model
{
    use HasFactory;

    protected $table = 'work_experience';
    
    protected $fillable = [
        'idacct',
        'from',
        'to',
        'company',
        'address',
        'position'
    ];

    public static function experience($id){
        $experience = self::where('idacct', $id)->get();

        $data = [];
        foreach($experience as $item){
            $data[] = array(
                'id' => $item->id,
                'from' => $item->from,
                'to' => $item->to,
                'company' => $item->company,
                'address' => $item->address,
                'position' => $item->position
            );
        }

        return $data;
    }
}
