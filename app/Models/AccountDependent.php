<?php

namespace App\Models;

use App\Traits\CastNumericStrings;
use Illuminate\Database\Eloquent\Model;

class AccountDependent extends Model
{
    use CastNumericStrings;
    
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
