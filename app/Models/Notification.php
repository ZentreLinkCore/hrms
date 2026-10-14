<?php

namespace App\Models;

use App\Traits\CastNumericStrings;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory, CastNumericStrings;

    protected $table = 'notifications';

    protected $fillable = [
        'id',
        'idacct',
        'type',
        'category',
        'title',
        'body',
        'priority',
        'actor_idacct',
        'resource_type',
        'resource_id',
        'data',
        'dedup_key',
        'is_actionable',
        'action_state',
        'read_at',
        'status',
    ];

    protected $casts = [
        'id' => 'integer',
        'idacct' => 'integer',
        'actor_idacct' => 'integer',
        'resource_id' => 'integer',
        'data' => 'array',
        'is_actionable' => 'boolean',
        'read_at' => 'datetime',
        'status' => 'integer',
    ];

    /**
     * Scope to active (non-dismissed) notifications.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    /**
     * Scope to unread notifications.
     */
    public function scopeUnread($query)
    {
        return $query->whereNull('read_at');
    }

    /**
     * Scope to specific category.
     */
    public function scopeCategory($query, string $category)
    {
        return $query->where('category', $category);
    }

    /**
     * Actor who triggered the notification.
     */
    public function actor()
    {
        return $this->belongsTo(Account::class, 'actor_idacct', 'id');
    }

    /**
     * Recipient account.
     */
    public function recipient()
    {
        return $this->belongsTo(Account::class, 'idacct', 'id');
    }
}
