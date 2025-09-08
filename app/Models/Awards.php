<?php

namespace App\Models;

use App\Traits\CastNumericStrings;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Awards extends Model
{
    use CastNumericStrings;
    
    use HasFactory;

    protected $table = 'accountawards';

    protected $fillable = [
        'idacct',
        'title',
        'date'
    ];

    public static function awards($id) {
        $awards = self::where('idacct', $id)->get();

        $data = [];
        foreach($awards as $item) {
            $data[] = array(
                'idacct' => $item->idacct,
                'title' => $item->title,
                'date' => $item->date
            );
        }
        return $data;
    }

    public static function empAward($req) {
        $search = $req['search'] ?? null;
        $sort = $req['sort'] ?? null;
        
        $query = self::where('idacct', $req['idacct']);
        
        if(!is_null($search)){
            $query->where(function ($educ) use ($search) {
               $educ->where('title', 'LIKE', "%{$search}%")
                    ->orWhere('date', 'LIKE', "%{$search}%");
            });
        }
        
        if (!is_null($sort)){
            $query->orderBy('date', $sort);
        }
        
        $award = $query->paginate(5);
        
        return $award;
    }

    public static function getAwards($id) {
        $awards = self::where('idacct', $id)
            ->select('title', 'date')
            ->orderBy('date', 'desc')
            ->get();

        return $awards;
    }
}
