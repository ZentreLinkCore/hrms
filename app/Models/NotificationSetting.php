<?php

namespace App\Models;

use App\Traits\CastNumericStrings;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NotificationSetting extends Model
{
    use HasFactory, CastNumericStrings;

    protected $table = 'notification_settings';

    protected $fillable = [
        'idacct',
        'dnd_enabled',
        'dnd_start_time',
        'dnd_end_time',
        'email_notifications_enabled',
        'push_notifications_enabled',
        'in_app_notifications_enabled',
        'reminder_missing_attendance',
        'reminder_filing_deadlines',
        'reminder_lead_hours',
        'birthday_privacy_opt_out',
        'anniversary_privacy_opt_out',
        'status',
    ];

    protected $casts = [
        'id' => 'integer',
        'idacct' => 'integer',
        'dnd_enabled' => 'boolean',
        'email_notifications_enabled' => 'boolean',
        'push_notifications_enabled' => 'boolean',
        'in_app_notifications_enabled' => 'boolean',
        'reminder_missing_attendance' => 'boolean',
        'reminder_filing_deadlines' => 'boolean',
        'reminder_lead_hours' => 'integer',
        'birthday_privacy_opt_out' => 'boolean',
        'anniversary_privacy_opt_out' => 'boolean',
        'status' => 'integer',
    ];

    /**
     * Account relation.
     */
    public function account()
    {
        return $this->belongsTo(Account::class, 'idacct', 'id');
    }

    /**
     * Check if Do-Not-Disturb is currently active.
     */
    public function isDndActiveNow(): bool
    {
        if (!$this->dnd_enabled || empty($this->dnd_start_time) || empty($this->dnd_end_time)) {
            return false;
        }

        $now = Carbon::now();
        $startTime = Carbon::parse($this->dnd_start_time);
        $endTime = Carbon::parse($this->dnd_end_time);

        if ($startTime->lessThanOrEqualTo($endTime)) {
            return $now->between($startTime, $endTime);
        }

        // Overnight DND (e.g., 22:00 to 07:00)
        return $now->greaterThanOrEqualTo($startTime) || $now->lessThanOrEqualTo($endTime);
    }
}
