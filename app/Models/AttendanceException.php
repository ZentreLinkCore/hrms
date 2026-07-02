<?php

namespace App\Models;

use App\Traits\CastNumericStrings;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class AttendanceException extends Model
{
    use HasFactory, SoftDeletes, CastNumericStrings;

    protected $table = 'attendance_exceptions';

    protected $fillable = [
        'idacct',
        'issue_type',
        'date',
        'description',
        'severity',
        'status',
        'resolved_by',
        'resolved_at',
        'resolution_details',
    ];

    protected $casts = [
        'id' => 'integer',
        'idacct' => 'integer',
        'date' => 'date',
        'resolved_at' => 'datetime',
    ];

    /**
     * Get the account details view associated with this exception.
     */
    public function accountDetail()
    {
        return $this->belongsTo(AccountDetailVW::class, 'idacct', 'id');
    }

    /**
     * Get the raw account model.
     */
    public function account()
    {
        return $this->belongsTo(Account::class, 'idacct', 'id');
    }
}
