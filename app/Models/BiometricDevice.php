<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class BiometricDevice extends Model
{
    protected $table = 'biometric_devices';

    protected $fillable = [
        'location',
        'serial_no',
        'status',
        'last_update',
    ];

    protected $casts = [
        'last_update' => 'datetime',
    ];

    protected $appends = [
        'serialNo',
        'lastUpdate',
    ];

    /**
     * Accessor for serialNo (camelCase alias for database's serial_no)
     */
    public function getSerialNoAttribute()
    {
        return $this->attributes['serial_no'] ?? null;
    }

    /**
     * Accessor for lastUpdate (formatted to 'Y-m-d h:i A' to match the frontend expectations)
     */
    public function getLastUpdateAttribute()
    {
        return isset($this->attributes['last_update'])
            ? Carbon::parse($this->attributes['last_update'])->format('Y-m-d h:i A')
            : (isset($this->attributes['updated_at'])
                ? Carbon::parse($this->attributes['updated_at'])->format('Y-m-d h:i A')
                : null);
    }
}
