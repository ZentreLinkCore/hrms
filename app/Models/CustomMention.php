<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomMention extends Model
{
    protected $table = 'custom_mentions';

    protected $fillable = [
        'conversation_id',
        'name',
        'display_name',
        'description',
        'user_ids',
        'created_by',
        'status',
    ];

    protected $casts = [
        'user_ids'        => 'array',
        'conversation_id' => 'integer',
        'created_by'      => 'integer',
        'status'          => 'integer',
    ];

    public function conversation()
    {
        return $this->belongsTo(Conversation::class, 'conversation_id');
    }

    public function creator()
    {
        return $this->belongsTo(Account::class, 'created_by');
    }
}
