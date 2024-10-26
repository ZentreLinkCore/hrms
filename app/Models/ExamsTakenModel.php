<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExamsTakenModel extends Model
{
    use HasFactory;

    protected $table = 'trainings_or_exam';

    protected $fillable = [
        'userid',
        'date',
        'issueorg',
        'description',
        'location'
    ];

    public static function examtaken($id){
        $training = self::where('userid', $id)->where('type', 'exam')->get();

        $data = [];
        foreach($training as $item){
            $data[] = array(
                'date' => $item->date,
                'issueorg' => $item->issueorg,
                'description' => $item->description,
                'location' => $item->location,
            );
        }
        return $data;
    }
}
