<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SchoolBackground extends Model
{
    use HasFactory;

    protected $table = 'educational_background';

    protected $fillable = [
        'userid',
        'from',
        'to',
        'lvl',
        'school',
        'course'
    ];

    public static function education($id){
        $education = self::where('userid', $id)->get();

        $data = [];
        foreach($education as $item){
            $data[] = array(
                'from' => $item->from,
                'to' => $item->to,
                'lvl' => $item->lvl,
                'school' => $item->school,
                'course' => $item->course
            );
        }

        return $data;
    }
}
