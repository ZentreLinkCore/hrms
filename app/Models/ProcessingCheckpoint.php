<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProcessingCheckpoint extends Model
{
    use HasFactory;

    protected $table = 'processing_checkpoints';

    protected $fillable = [
        'idacct',
        'task_type',
        'scope_key',
        'total_records',
        'processed_count',
        'progress_pct',
        'last_processed_id',
        'completed_ids',
        'pending_ids',
        'payload_params',
        'status',
        'last_heartbeat_at',
        'started_at',
        'completed_at',
    ];

    protected $casts = [
        'completed_ids' => 'array',
        'pending_ids' => 'array',
        'payload_params' => 'array',
        'last_heartbeat_at' => 'datetime',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];
}
