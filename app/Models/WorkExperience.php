<?php

namespace App\Models;

use Carbon\Traits\Cast;
use App\Traits\CastNumericStrings;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class WorkExperience extends Model
{
    use HasFactory, CastNumericStrings;

    protected $table = 'work_experience';
    
    protected $fillable = [
        'idacct',
        'from',
        'to',
        'company',
        'address',
        'position'
    ];

    public static function experience($req){
        
        $sort = $req['sort'] ?? null;
        $search = $req['search'] ?? null;
        
        $query = self::select('id','from','to','company','address','position')
                    ->selectRaw('CONCAT(`from`, "-", `to`) AS from_to')
                    ->where('idacct', $req['idacct']);
                    
        if(!is_null($search)){
            $query->where(function ($exp) use ($search) {
                $exp->where('company', 'LIKE', "%{$search}%")
                    ->orWhere('position', 'LIKE', "%{$search}%")
                    ->orWhere('from', 'LIKE', "%{$search}%")
                    ->orWhere('to', 'LIKE', "%{$search}%")
                    ->orWhereRaw("CONCAT(`from`, '-', `to`) LIKE ?", ["%{$search}%"]);
            });
        }
                    
        if (!is_null($sort)){
            $query->orderBy('company', $sort);
        }
        
        $experience = $query->paginate(5);

        return $experience;
    }

    public static function getWorkExperience($id) {
        $workexp = self::where('idacct', $id)
            ->select('from', 'to', 'company', 'address', 'position')
            ->orderBy('from', 'desc')
            ->get();

        return $workexp;
    }
}
