<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Preferences extends Model
{
    use HasFactory;

    protected $table = 'preferences';

    protected $fillable = [
        'alias',
        'prefname',
        'remarks',
        'idmeasure',
        'value',
        'createdby',
        'flags'
    ];

    public static function getPreference($req = array()) {
        $sort = $req['sort'] ?? null;
        $search = $req['search'] ?? null;
        $entries = $req['entries'] ?? 10;

        $query = self::leftJoin('prefmeasure', 'preferences.idmeasure', '=', 'prefmeasure.id')
            ->select('preferences.id', 'preferences.alias', 'preferences.remarks', 'preferences.prefname', 'prefmeasure.measure', 'preferences.idmeasure',
                'preferences.value');

        $query->orderBy('preferences.prefname', $sort ?? 'asc');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('preferences.alias', 'like', "%{$search}%")
                    ->orWhere('preferences.prefname', 'like', "%{$search}%")
                    ->orWhere('preferences.remarks', 'like', "%{$search}%")
                    ->orWhere('prefmeasure.measure', 'like', "%{$search}%")
                    ->orWhere('prefmeasure.value', 'like', "%{$search}%");
            });
        }

        $preferences = $query->paginate($entries);

        return $preferences;
    }
}
