<?php

namespace App\Models;

use App\Traits\CastNumericStrings;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IncidentReportParty extends Model
{
    use HasFactory, CastNumericStrings;

    protected $table = 'incident_report_parties';

    protected $fillable = [
        'id_incident',
        'role',
        'idacct',
        'name',
        'remarks',
    ];

    protected $casts = [
        'id' => 'integer',
        'id_incident' => 'integer',
        'idacct' => 'integer',
    ];

    public function incident(): BelongsTo
    {
        return $this->belongsTo(IncidentReport::class, 'id_incident');
    }

    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'idacct');
    }
}
