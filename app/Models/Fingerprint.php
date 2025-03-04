<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fingerprint extends Model
{
    use HasFactory;
    
    protected $table = 'fingerprints';
    
    protected $fillable = [
        'idacct',
        'fingerprint_data',
    ];
    
    public static function checkFingerprint($id) {
        $fingerprint = self::where('idacct', $id)->first();

        return $fingerprint;
    }
}