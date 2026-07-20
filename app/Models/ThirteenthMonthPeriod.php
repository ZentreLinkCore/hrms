<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;

class ThirteenthMonthBuilder extends Builder
{
    public function where($column, $operator = null, $value = null, $boolean = 'and')
    {
        if ($column === 'pay_process_status') {
            $column = 'pay_process_status_13th';
        } elseif ($column === 'paydate') {
            $column = 'paydate_13th';
        } elseif ($column === 'pay_process_idacct') {
            $column = 'pay_process_idacct_13th';
        } elseif ($column === 'pay_process_date') {
            $column = 'pay_process_date_13th';
        }
        return parent::where($column, $operator, $value, $boolean);
    }
}

class ThirteenthMonthPeriod extends AnnualPeriod
{
    protected $table = 'payroll_annual_period';

    public function newEloquentBuilder($query)
    {
        return new ThirteenthMonthBuilder($query);
    }

    public function getPaydateAttribute()
    {
        return $this->attributes['paydate_13th'] ?? null;
    }

    public function setPaydateAttribute($value)
    {
        $this->attributes['paydate_13th'] = $value;
    }

    public function getPayProcessStatusAttribute()
    {
        return $this->attributes['pay_process_status_13th'] ?? 0;
    }

    public function setPayProcessStatusAttribute($value)
    {
        $this->attributes['pay_process_status_13th'] = $value;
    }

    public function getPayProcessIdacctAttribute()
    {
        return $this->attributes['pay_process_idacct_13th'] ?? null;
    }

    public function setPayProcessIdacctAttribute($value)
    {
        $this->attributes['pay_process_idacct_13th'] = $value;
    }

    public function getPayProcessDateAttribute()
    {
        return $this->attributes['pay_process_date_13th'] ?? null;
    }

    public function setPayProcessDateAttribute($value)
    {
        $this->attributes['pay_process_date_13th'] = $value;
    }
}
