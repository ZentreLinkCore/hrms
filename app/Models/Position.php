<?php

namespace App\Models;

use App\Traits\CastNumericStrings;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Position extends Model
{
    use HasFactory, CastNumericStrings;

    protected $table = 'positions';

    protected $fillable = [
        'unitid',
        'name',
        'status'
    ];

    public static function getPosition($req = array()) {
        $sort = $req['sort'] ?? null;
        $search = $req['search'] ?? null;
        $entries = $req['entries'] ?? 10;

        $query = self::leftJoin('units', 'positions.unitid', '=', 'units.id')
            ->select('positions.id as posid', 'positions.name as position', 'units.name as unitname', 'positions.unitid', 'positions.status',
            DB::raw("IF(positions.status = 1, 'Active', 'Inactive') as status_str"));

        $query->orderBy('positions.name', $sort ?? 'asc');

        if (!$search || stripos($search, 'inactive') === false) {
            $query->where('positions.status', 1);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('positions.name', 'like', "%{$search}%")
                  ->orWhere('units.name', 'like', "%{$search}%")
                  ->orWhere(DB::raw("IF(positions.status = 1, 'Active', 'Inactive')"), 'like', "%{$search}%");
            });
        }

        $positions = $query->paginate($entries);

        return $positions;
    }

    public static function positionByID($id) {
        $position = self::select(['positions.name', 'units.name as unitname',
                        DB::raw("IF(positions.status = 1, 'Active', 'Inactive') as status")
                    ])
                    ->leftJoin('units', 'positions.unitid', '=', 'units.id')
                    ->where('positions.id', $id)
                    ->first();

        return $position;
    }
}
