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
        'idacct','idpaygrp','type','sdate','edate','year',
        'prev_employername','prev_regaddr',
        'prev_tin','prev_code','prev_gross_amount',
        'prev_taxincome','prev_nontaxincome','prev_additional_exclusion',
        'prev_13th_month_pay','prev_deminimis','prev_wtax',
        // Current employer — Year End tax annualization (see ProcessYearEndHandler)
        'gross_amount','nontaxincome','bs250kbelow','max90k','deminimis','nontaxsof',
        'gov_contri','taxbasicsalary','excess90k','taxsof','totaltaxcompincome',
        'bracket_min','fixed_tax','excess','rate','tox','tax_due',
        'wtaxjannov','wtaxdec','wtax','tax_refund','tax_payable',
    ];
}
