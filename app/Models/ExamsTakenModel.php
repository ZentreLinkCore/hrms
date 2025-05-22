<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExamsTakenModel extends Model
{
    use HasFactory;

    protected $table = 'trainings_or_exam';

    protected $fillable = [
        'idacct',
        'date',
        'issueorg',
        'description',
        'location'
    ];

    public static function examtaken($id){
        $training = self::where('idacct', $id)->where('type', 'exam')->get();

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

    public static function getExamsTaken($id) {
        $exams = self::where('idacct', $id)
            ->where('type', '=', 'exam')
            ->select('date', 'issueorg', 'description', 'location', 'facilitator')
            ->orderBy('date', 'desc')
            ->get();

        return $exams;
    }
}
