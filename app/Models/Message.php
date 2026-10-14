<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Message extends Model
{

    protected $fillable = [
        'conversation_id',
        'sender_id',
        'text',
        'is_edited',
        'is_deleted',
        'reply_to_id',
        'is_thread_broadcast',
        'linked_ticket_id',
        'linked_ticket_type',
        'linked_ticket_title',
        'linked_ticket_status',
        'linked_ticket_status_color',
        'linked_ticket_data',
        'mentions',
        'system_event',
        'is_pinned',
        'pinned_at',
        'pinned_by',
    ];

    protected $casts = [
        'is_edited'           => 'boolean',
        'is_deleted'          => 'boolean',
        'is_thread_broadcast' => 'boolean',
        'is_pinned'           => 'boolean',
        'pinned_at'           => 'datetime',
        'linked_ticket_data'  => 'array',
        'mentions'            => 'array',
        'system_event'        => 'array',
    ];

    /**
     * Messages that still show: not flagged deleted, and not carrying one of the two
     * placeholder texts that older deletes left in the text column.
     */
    public function scopeVisible(Builder $query): Builder
    {
        return $query->where(function ($notDeleted) {
            $notDeleted->where('is_deleted', false)
                ->where('text', '!=', 'This message was deleted.')
                ->where('text', '!=', 'You deleted this message');
        });
    }

    public function conversation(): BelongsTo
    {
        return $this->belongsTo(Conversation::class, 'conversation_id');
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'sender_id');
    }

    public function pinnedBy(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'pinned_by');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Message::class, 'reply_to_id');
    }

    public function replies(): HasMany
    {
        return $this->hasMany(Message::class, 'reply_to_id');
    }

    public function reactions(): HasMany
    {
        return $this->hasMany(MessageReaction::class, 'message_id');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(MessageAttachment::class, 'message_id');
    }
}
