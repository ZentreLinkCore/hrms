<?php

namespace App\Models;

use Carbon\Traits\Cast;
use App\Traits\CastNumericStrings;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TrainingModel extends Model
{
    use HasFactory, CastNumericStrings;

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

    public static function trainingsTaken($req) {
        $search = $req['search'] ?? null;
        $sort = $req['sort'] ?? null;
        
        $query = self::where('idacct', $req['idacct'])
                    ->where('type', 'training');
        
        if(!is_null($search)){
            $query->where(function ($train) use ($search) {
               $train->where('date', 'LIKE', "%{$search}%")
                    ->orWhere('issueorg', 'LIKE', "%{$search}%")
                    ->orWhere('description', 'LIKE', "%{$search}%")
                    ->orWhere('location', 'LIKE', "%{$search}%")
                    ->orWhere('facilitator', 'LIKE', "%{$search}%");
            });
        }
        
        if (!is_null(value: $sort)){
            $query->orderBy('date', $sort);
        }
        
        $training_taken = $query->paginate(5);
        
        return $training_taken;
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
