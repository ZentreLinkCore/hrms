<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('ytd_details', function (Blueprint $table) {
            $table->id();
            $table->integer('idacct')->index('idx_ytd_details_idacct');
            $table->integer('idpaygrp')->nullable()->index('idx_ytd_details_idpaygrp');
            $table->string('type')->nullable()->index('idx_ytd_details_type');
            $table->date('sdate')->nullable()->index('idx_ytd_details_sdate');
            $table->date('edate')->nullable()->index('idx_ytd_details_edate');
            $table->year('year')->nullable()->index('idx_ytd_details_year');
            $table->string('prev_employername')->nullable();
            $table->string('prev_regaddr')->nullable();
            $table->string('prev_tin')->nullable();
            $table->string('prev_code')->nullable();
            $table->decimal('prev_gross_amount', 15,5)->default(0.00000);
            $table->decimal('prev_taxincome', 15,5)->default(0.00000);
            $table->decimal('prev_nontaxincome', 15,5)->default(0.00000);
            $table->decimal('prev_additional_exclusion', 15,5)->default(0.00000);
            $table->decimal('prev_13th_month_pay', 15,5)->default(0.00000);
            $table->decimal('prev_deminimis', 15,5)->default(0.00000);
            $table->decimal('prev_wtax', 15,5)->default(0.00000);
            $table->decimal('gross_amount', 15,5)->default(0.00000);
            $table->decimal('nontaxincome', 15,5)->default(0.00000);
            $table->decimal('bs250kbelow', 15,5)->default(0.00000);
            $table->decimal('max90k', 15,5)->default(0.00000);
            $table->decimal('deminimis', 15,5)->default(0.00000);
            $table->decimal('nontaxsof', 15,5)->default(0.00000);
            $table->decimal('gov_contri', 15,5)->default(0.00000);
            $table->decimal('taxbasicsalary', 15,5)->default(0.00000);
            $table->decimal('excess90k', 15,5)->default(0.00000);
            $table->decimal('taxsof', 15,5)->default(0.00000);
            $table->decimal('totaltaxcompincome', 15,5)->default(0.00000);
            $table->decimal('bracket_min', 15,5)->default(0.00000);
            $table->decimal('fixed_tax', 15,5)->default(0.00000);
            $table->decimal('excess', 15,5)->default(0.00000);
            $table->decimal('rate', 15,5)->default(0.00000);
            $table->decimal('tox', 15,5)->default(0.00000);
            $table->decimal('tax_due', 15,5)->default(0.00000);
            $table->decimal('wtaxjannov', 15,5)->default(0.00000);
            $table->decimal('wtaxdec', 15,5)->default(0.00000);
            $table->decimal('wtax', 15,5)->default(0.00000);
            $table->decimal('tax_refund', 15,5)->default(0.00000);
            $table->decimal('tax_payable', 15,5)->default(0.00000);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ytd_details');
    }
};
