<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BiometricAuthLog extends Model
{
    protected $table = 'biometric_auth_logs';

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'device_id',
        'action',
        'ip_address',
        'user_agent',
        'location',
        'failure_reason',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    /**
     * Get the user that owns this log
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'user_id');
    }

    /**
     * Log a biometric action
     */
    public static function logAction(
        int $userId,
        ?string $deviceId,
        string $action,
        ?string $failureReason = null,
        ?string $ipAddress = null,
        ?string $userAgent = null
    ): self {
        return self::create([
            'user_id' => $userId,
            'device_id' => $deviceId ?: 'unspecified',
            'action' => $action,
            'failure_reason' => $failureReason,
            'ip_address' => $ipAddress,
            'user_agent' => $userAgent,
        ]);
    }
}
