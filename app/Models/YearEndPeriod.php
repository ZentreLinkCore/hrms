<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;

class YearEndBuilder extends Builder
{
    public function where($column, $operator = null, $value = null, $boolean = 'and')
    {
        if ($column === 'pay_process_status') {
            $column = 'pay_process_status_yearend';
        } elseif ($column === 'paydate') {
            $column = 'paydate_yearend';
        } elseif ($column === 'pay_process_idacct') {
            $column = 'pay_process_idacct_yearend';
        } elseif ($column === 'pay_process_date') {
            $column = 'pay_process_date_yearend';
        }
        return parent::where($column, $operator, $value, $boolean);
    }
}

class YearEndPeriod extends AnnualPeriod
{
    protected $table = 'payroll_annual_period';

    public function newEloquentBuilder($query)
    {
        return new YearEndBuilder($query);
    }

    public function getPaydateAttribute()
    {
        return $this->attributes['paydate_yearend'] ?? null;
    }

    public function setPaydateAttribute($value)
    {
        $this->attributes['paydate_yearend'] = $value;
    }

    public function getPayProcessStatusAttribute()
    {
        return $this->attributes['pay_process_status_yearend'] ?? 0;
    }

    public function setPayProcessStatusAttribute($value)
    {
        $this->attributes['pay_process_status_yearend'] = $value;
    }

    public function getPayProcessIdacctAttribute()
    {
        return $this->attributes['pay_process_idacct_yearend'] ?? null;
    }

    public function setPayProcessIdacctAttribute($value)
    {
        $this->attributes['pay_process_idacct_yearend'] = $value;
    }

    public function getPayProcessDateAttribute()
    {
        return $this->attributes['pay_process_date_yearend'] ?? null;
    }

    public function setPayProcessDateAttribute($value)
    {
        $this->attributes['pay_process_date_yearend'] = $value;
    }
}
