<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\CastNumericStrings;

class Unit extends Model
{
    use HasFactory, CastNumericStrings;

    protected $table = 'units';
    
    protected $fillable = [
        'name',
        'unittype',
        'idhead',
        'idunder',
        'site',
        'status',
    ];

    public static function head($id){
        $head = self::selectRaw("CONCAT(accounts.fname, ' ', accounts.lname) as head")
                    ->leftJoin('accounts', 'units.idhead', '=', 'accounts.id')
                    ->where('units.id', $id)
                    ->first();

        return $head;
    }
    
    public static function getUnits($req = array()){
        
        $sort = $req['sort'] ?? null;
        $search = $req['search'] ?? null;
        $entries = $req['entries'] ?? 10;
        
        $query = self::leftJoin('unittype', 'units.unittype', '=', 'unittype.id')
            ->leftJoin('accounts', 'units.idhead', '=', 'accounts.id')
            ->leftJoin('site', 'units.site', '=', 'site.id')
            ->where('units.id', '<>', 1)
            ->select('units.id as unitid', 'units.name', 'unittype.type', 'units.unittype', 'units.idhead', 'units.idunder',
            DB::raw("CONCAT(accounts.fname, ' ', accounts.lname) as head"), 
            DB::raw("IF(units.status = 1, 'Active', 'Inactive') as status_str"), 
            'site.name as location', 'units.site', 'units.status');
            
        if ($sort) {
            $query->orderBy('unittype.type', $sort)->orderBy('units.name', $sort);
        } else {
            $query->orderBy('unittype.type', 'asc')->orderBy('units.name', 'asc');
        }
        
        if ($search) {
            $query->where(function ($q) use ($search) {
            $q->where(DB::raw("CONCAT(accounts.fname, ' ', accounts.lname)"), 'like', "%{$search}%")
              ->orWhere('units.name', 'like', "%{$search}%")
              ->orWhere('unittype.type', 'like', "%{$search}%")
              ->orWhere('site.name', 'like', "%{$search}%")
              ->orWhere(DB::raw("IF(units.status = 1, 'Active', 'Inactive')"), 'like', "%{$search}%");
            });
        }
        
        $units = $query->paginate($entries);
        
        // Apply model casting to paginated items
        $units->getCollection()->transform(function ($item) {
            return (new Unit())->forceFill((array) $item);
        });
                    
        return $units;
    }

    public static function unitByID($id){
        $unit = self::select(['units.name', 'unittype.type',
                    DB::raw("CONCAT(accounts.fname, ' ', LEFT(COALESCE(accounts.mname, ''), 1), '. ', accounts.lname) AS head"),
                    DB::raw("COALESCE((SELECT name FROM units AS u2 WHERE u2.id = units.idunder), 'Unknown Unit') AS under"),
                    'site.name as site',
                    DB::raw("IF(units.status = 1, 'Active', 'Inactive') AS status"),
                ])
                ->leftJoin('unittype', 'units.unittype', '=', 'unittype.id')
                ->leftJoin('accounts', 'units.idhead', '=', 'accounts.id')
                ->leftJoin('site', 'units.site', '=', 'site.id')
                ->where('units.id', $id)
                ->first();
                
        return $unit;
    }
}
