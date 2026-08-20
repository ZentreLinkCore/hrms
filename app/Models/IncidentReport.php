<?php

namespace App\Models;

use App\Traits\CastNumericStrings;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IncidentReport extends Model
{
    use HasFactory, CastNumericStrings;

    protected $table = 'incident_reports';

    protected $fillable = [
        'ir_number',
        'title',
        'category',
        'severity',
        'status',
        'idacct',
        'created_by',
        'idacct_reporter',
        'reported_by',
        'idacct_assignee',
        'unit_id',
        'department',
        'location',
        'occurred_at',
        'reported_at',
        'description',
        'resolution',
        'resolved_at',
        'closed_by',
    ];

    protected $casts = [
        'id' => 'integer',
        'idacct' => 'integer',
        'created_by' => 'integer',
        'idacct_reporter' => 'integer',
        'idacct_assignee' => 'integer',
        'unit_id' => 'integer',
        'closed_by' => 'integer',
        'occurred_at' => 'datetime',
        'reported_at' => 'datetime',
        'resolved_at' => 'datetime',
    ];

    public function parties(): HasMany
    {
        return $this->hasMany(IncidentReportParty::class, 'id_incident');
    }

    public function actions(): HasMany
    {
        return $this->hasMany(IncidentReportAction::class, 'id_incident');
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'idacct');
    }

    public function reporterAccount(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'idacct_reporter');
    }

    public function assigneeAccount(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'idacct_assignee');
    }

    public function creatorAccount(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'created_by');
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class, 'unit_id');
    }
}
