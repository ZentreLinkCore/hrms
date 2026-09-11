<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Conversation extends Model
{
    protected $fillable = [
        'name',
        'type',
        'created_by',
        'description',
        'role',
    ];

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
}
