<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccountDependent extends Model
{
    protected $table = 'accountdependent';
    
    protected $fillable = [
        'idacct', 'name', 'birthdate', 'age'
    ];

    public static function getDependents($id){
        $dependent = self::where('idacct', $id)
                    ->select('idacct', 'name', 'birthdate', 'age')
                    ->orderBy('birthdate', 'asc')
                    ->get();

        return $dependent;
    }
}
