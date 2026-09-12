<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChannelSectionItem extends Model
{
    protected $table = 'channel_section_items';

    protected $fillable = [
        'channel_section_id',
        'conversation_id',
        'sort_order',
        'status',
    ];

    public function section(): BelongsTo
    {
        return $this->belongsTo(ChannelSection::class, 'channel_section_id');
    }

    public function conversation(): BelongsTo
    {
        return $this->belongsTo(Conversation::class, 'conversation_id');
    }
}
