<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Awards extends Model
{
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
