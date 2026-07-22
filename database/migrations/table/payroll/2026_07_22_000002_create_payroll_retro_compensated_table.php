<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tracks which past regular cutoff periods have already been retro-compensated
     * per employee when running in merged mode. Acts as the double-payment guard —
     * a period listed here is excluded from future retro differential calculations.
     */
    public function up(): void
    {
        Schema::create('payroll_retro_compensated', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('idacct')->index('idx_retro_comp_idacct');
            $table->unsignedInteger('idpayperiod');   // the PAST cutoff that was retro-paid
            $table->unsignedInteger('paid_in_run');   // payroll_run.id that compensated it
            $table->timestamp('created_at')->useCurrent();

            $table->unique(['idacct', 'idpayperiod'], 'uq_retro_comp_acct_period');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payroll_retro_compensated');
    }
};
