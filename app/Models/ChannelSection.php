<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ChannelSection extends Model
{
    protected $table = 'channel_sections';

    protected $fillable = [
        'account_id',
        'name',
        'icon',
        'sort_order',
        'status',
    ];

    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'account_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(ChannelSectionItem::class, 'channel_section_id')->where('status', 1)->orderBy('sort_order');
    }
}
