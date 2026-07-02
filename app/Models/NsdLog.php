<?php

namespace App\Models;

use App\Traits\CastNumericStrings;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class NsdLog extends Model
{
    use HasFactory, SoftDeletes, CastNumericStrings;

    protected $table = 'nsd_logs';

    protected $fillable = [
        'timesheet_id',
        'override_hours',
        'status',
        'remarks',
    ];

    protected $casts = [
        'id' => 'integer',
        'timesheet_id' => 'integer',
        'override_hours' => 'float',
    ];

    /**
     * Get the timesheet record linked to this log override
     */
    public function timesheet()
    {
        return $this->belongsTo(Timesheet::class, 'timesheet_id');
    }
}
