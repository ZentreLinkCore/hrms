<?php

namespace App\Models;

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
    ];

    protected $casts = [
        'is_edited'           => 'boolean',
        'is_deleted'          => 'boolean',
        'is_thread_broadcast' => 'boolean',
        'linked_ticket_data'  => 'array',
        'mentions'            => 'array',
        'system_event'        => 'array',
    ];

    public function conversation(): BelongsTo
    {
        return $this->belongsTo(Conversation::class, 'conversation_id');
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'sender_id');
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
