<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Announcement extends Model
{
    protected $table = 'announcements';

    protected $fillable = [
        'title',
        'category',
        'importance',
        'content',
        'summary',
        'pinned',
        'idacct',
        'author_name',
        'author_role',
        'published_at',
        'status',
    ];

    protected $casts = [
        'pinned'       => 'boolean',
        'published_at' => 'date:Y-m-d',
        'status'       => 'integer',
    ];

    /**
     * Pivot read records for this announcement.
     */
    public function reads(): HasMany
    {
        return $this->hasMany(AnnouncementRead::class, 'announcement_id');
    }

    /**
     * Scope: active announcements only (status = 1).
     */
    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }
}
