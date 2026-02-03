<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserBiometricDevice extends Model
{
    protected $table = 'user_biometric_devices';

    protected $fillable = [
        'user_id',
        'device_id',
        'device_name',
        'device_platform',
        'biometric_type',
        'public_key',
        'is_active',
        'last_used_at',
        'registered_at',
        'revoked_at',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'last_used_at' => 'datetime',
        'registered_at' => 'datetime',
        'revoked_at' => 'datetime',
    ];

    /**
     * Get the user that owns this biometric device
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'user_id');
    }

    /**
     * Scope for active devices only
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)->whereNull('revoked_at');
    }

    /**
     * Scope for specific device
     */
    public function scopeForDevice($query, string $deviceId)
    {
        return $query->where('device_id', $deviceId);
    }
}
