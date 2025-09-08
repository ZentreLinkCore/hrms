<?php

namespace App\Models;

use Carbon\Traits\Cast;
use App\Traits\CastNumericStrings;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class YtdDetail extends Model
{
    use HasFactory, CastNumericStrings;

    protected $table = 'ytd_details';

    protected $fillable = [
        'idacct','idpaygrp','type',
        'prev_employername','prev_regaddr',
        'prev_tin','prev_code','prev_gross_amount',
        'prev_taxincome','prev_nontaxincome','prev_additional_exclusion',
        'prev_13th_month_pay','prev_deminimis','prev_wtax'
    ];
}
