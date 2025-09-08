<?php

namespace App\Models;

use App\Traits\CastNumericStrings;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ExamsTakenModel extends Model
{
    use HasFactory, CastNumericStrings;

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

    public static function exams($req) {
        $search = $req['search'] ?? null;
        $sort = $req['sort'] ?? null;
        
        $query = self::where('idacct', $req['idacct'])
                    ->where('type', 'exam');
        
        if(!is_null($search)){
            $query->where(function ($educ) use ($search) {
               $educ->where('date', 'LIKE', "%{$search}%")
                    ->orWhere('issueorg', 'LIKE', "%{$search}%")
                    ->orWhere('description', 'LIKE', "%{$search}%")
                    ->orWhere('location', 'LIKE', "%{$search}%")
                    ->orWhere('faciltator', 'LIKE', "%{$search}%");
            });
        }
        
        if (!is_null($sort)){
            $query->orderBy('date', $sort);
        }
        
        $exam_taken = $query->paginate(5);
        
        return $exam_taken;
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
