<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PayrollLoanSchedule extends Model
{
    protected $table = 'payroll_loan_schedule';

    protected $fillable = [
        'idloan',
        'seq',
        'idpayperiod',
        'due_amount',
        'paid',
        'idpayrollentry',
    ];

    protected $casts = [
        'idloan'         => 'integer',
        'seq'            => 'integer',
        'idpayperiod'    => 'integer',
        'due_amount'     => 'float',
        'paid'           => 'integer',
        'idpayrollentry' => 'integer',
    ];

    public $timestamps = true;

    /**
     * Parent loan.
     */
    public function loan(): BelongsTo
    {
        return $this->belongsTo(PayrollLoan::class, 'idloan', 'id');
    }

    /**
     * Pay period this row was applied to.
     */
    public function payPeriod(): BelongsTo
    {
        return $this->belongsTo(PayPeriod::class, 'idpayperiod', 'id');
    }
}
