<?php

namespace App\Models;

use App\Traits\CastNumericStrings;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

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
        'reported_by',
        'idacct',
        'department',
        'location',
        'reported_at',
        'assignee',
        'description',
        'witnesses',
        'actions',
    ];

    protected $casts = [
        'id' => 'integer',
        'idacct' => 'integer',
        'witnesses' => 'array',
        'actions' => 'array',
        'reported_at' => 'datetime',
    ];
}
