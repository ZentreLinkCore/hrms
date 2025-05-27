<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrainingModel extends Model
{
    use HasFactory;

    protected $table = 'trainings_or_exam';

    protected $fillable = [
        'idacct',
        'date',
        'issueorg',
        'description',
        'location',
        'facilitator'
    ];

    public static function training($id){
        $training = self::where('idacct', $id)->where('type', 'training')->get();

        $data = [];
        foreach($training as $item){
            $data[] = array(
                'date' => $item->date,
                'issueorg' => $item->issueorg,
                'description' => $item->description,
                'location' => $item->location,
                'facilitator' => $item->facilitator
            );
        }
        return $data;
    }

    public static function getTrainingsTaken($id) {
        $training = self::where('idacct', $id)
            ->where('type', '=', 'training')
            ->select('date', 'issueorg', 'description', 'location', 'facilitator')
            ->orderBy('date', 'desc')
            ->get();

        return $training;
    }
}
