<?php

namespace App\Models;

use App\Traits\CastNumericStrings;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IncidentReportAction extends Model
{
    use HasFactory, CastNumericStrings;

    protected $table = 'incident_report_actions';

    protected $fillable = [
        'id_incident',
        'action',
        'notes',
        'acted_by',
        'acted_at',
    ];

    protected $casts = [
        'id' => 'integer',
        'id_incident' => 'integer',
        'acted_by' => 'integer',
        'acted_at' => 'datetime',
    ];

    public function incident(): BelongsTo
    {
        return $this->belongsTo(IncidentReport::class, 'id_incident');
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'acted_by');
    }
}
