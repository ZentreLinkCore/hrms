<?php

namespace App\Models;

use App\Traits\CastNumericStrings;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class AttendanceDispute extends Model
{
    use HasFactory, SoftDeletes, CastNumericStrings;

    protected $table = 'attendance_disputes';

    protected $fillable = [
        'idacct',
        'issue_type',
        'date',
        'description',
        'status',
        'attachments',
        'timeline',
    ];

    protected $casts = [
        'id' => 'integer',
        'idacct' => 'integer',
        'date' => 'date',
        'attachments' => 'array',
        'timeline' => 'array',
    ];

    /**
     * Get the account details view associated with this dispute.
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
