<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Schema;

class Conversation extends Model
{
    protected $fillable = [
        'name',
        'avatar',
        'type',
        'is_private',
        'created_by',
        'description',
        'role',
        'status',
        'is_archived',
        'is_system',
        'requires_approval',
    ];

    protected $casts = [
        'is_private'         => 'boolean',
        'is_archived'        => 'boolean',
        'is_system'          => 'boolean',
        'requires_approval'  => 'boolean',
    ];

    /**
     * Whether this is a system/default channel (e.g. #General).
     * System channels: no per-user membership rows required, access
     * is determined by accounts.status = 1 (active HRMS account).
     */
    public function isSystemChannel(): bool
    {
        return (bool) $this->is_system;
    }

    public function members(): BelongsToMany
    {
        return $this->belongsToMany(Account::class, 'conversation_members', 'conversation_id', 'account_id')
                    ->withPivot('is_admin', 'last_read_message_id')
                    ->withTimestamps();
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class, 'conversation_id');
    }

    public function sectionItems(): HasMany
    {
        return $this->hasMany(ChannelSectionItem::class, 'conversation_id');
    }

    /**
     * Conversations the user may see, and so post, react, or mark read in:
     * any they are a member of, every public channel, and announcements.
     * Private channels and DMs stay limited to their members.
     */
    public function scopeVisibleTo(Builder $query, $user): Builder
    {
        return $query->where(function ($visible) use ($user) {
            $visible->whereHas('members', function ($mQuery) use ($user) {
                $mQuery->where('account_id', $user->id);
            })
            ->orWhere(function ($chQuery) {
                $chQuery->where('type', 'channel');
                if (Schema::hasColumn('conversations', 'is_private')) {
                    $chQuery->where('is_private', false);
                }
            })
            ->orWhere('type', 'announcement');
        });
    }

    /** Whether the user may see the conversation — see scopeVisibleTo(). */
    public static function isVisibleTo($conversationId, $user): bool
    {
        return static::visibleTo($user)->whereKey($conversationId)->exists();
    }
}
