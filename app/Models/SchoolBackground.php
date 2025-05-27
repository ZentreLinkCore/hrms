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

    public static function education($req){
        
        $search = $req['search'] ?? null;
        $sort = $req['sort'] ?? null;
        
        $query = self::where('idacct', $req['idacct']);
        
        if(!is_null($search)){
            $query->where(function ($educ) use ($search) {
               $educ->where('lvl', 'LIKE', "%{$search}%")
                    ->orWhere('school', 'LIKE', "%{$search}%")
                    ->orWhere('from', 'LIKE', "%{$search}%")
                    ->orWhere('to', 'LIKE', "%{$search}%")
                    ->orWhereRaw("CONCAT(`from`, '-', `to`) LIKE ?", ["%{$search}%"]);
            });
        }
        
        if (!is_null($sort)){
            $query->orderBy('lvl', $sort);
        }
        
        $education = $query->paginate(5);
        
        return $education;
    }

    public static function getEducAttain($id) {
        $educattain = self::where('idacct', $id)
            ->select('from', 'to', 'lvl', 'school')
            ->orderBy('from', 'desc')
            ->get();

        return $educattain;
    }
}
