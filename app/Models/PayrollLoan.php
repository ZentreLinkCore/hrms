<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\PayrollLoanSchedule;

class PayrollLoan extends Model
{
    protected $table = 'payroll_loan';

    protected $fillable = [
        'idacct',
        'idloantype',
        'reference_no',
        'principal',
        'term_count',
        'amort_amount',
        'balance',
        'start_period',
        'status',
        'remarks',
        'created_by',
    ];

    protected $casts = [
        'principal'    => 'float',
        'amort_amount' => 'float',
        'balance'      => 'float',
        'term_count'   => 'integer',
        'idacct'       => 'integer',
        'idloantype'   => 'integer',
        'start_period' => 'integer',
        'created_by'   => 'integer',
    ];

    public $timestamps = true;

    /**
     * The employee who owns this loan (account).
     */
    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'idacct', 'id');
    }

    /**
     * The loan type master record.
     */
    public function loanType(): BelongsTo
    {
        return $this->belongsTo(LoanTypes::class, 'idloantype', 'id');
    }

    /**
     * Amortization schedule rows.
     */
    public function schedule(): HasMany
    {
        return $this->hasMany(PayrollLoanSchedule::class, 'idloan', 'id');
    }
}
