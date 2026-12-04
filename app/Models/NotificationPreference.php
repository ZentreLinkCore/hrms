<?php

namespace App\Models;

use App\Traits\CastNumericStrings;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NotificationPreference extends Model
{
    use HasFactory, CastNumericStrings;

    protected $table = 'notification_preferences';

    protected $fillable = [
        'idacct',
        'category',
        'channel_in_app',
        'channel_push',
        'channel_email',
        'is_mandatory',
        'status',
    ];

    protected $casts = [
        'id' => 'integer',
        'idacct' => 'integer',
        'channel_in_app' => 'boolean',
        'channel_push' => 'boolean',
        'channel_email' => 'boolean',
        'is_mandatory' => 'boolean',
        'status' => 'integer',
    ];

    /**
     * Account relation.
     */
    public function account()
    {
        return $this->belongsTo(Account::class, 'idacct', 'id');
    }
}
