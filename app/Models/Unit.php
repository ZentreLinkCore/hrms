<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Unit extends Model
{
    use HasFactory;

    protected $table = 'units';

    protected $fillable = [
        'name',
        'idhead',
        'site',
        'idunder',
        'unittype',
        'status'
    ];

    public static function head($id){
        $head = self::selectRaw("CONCAT(accounts.fname, ' ', accounts.lname) as head")
                    ->leftJoin('accounts', 'units.idhead', '=', 'accounts.id')
                    ->where('units.id', $id)
                    ->first();

        return $head;
    }
}
