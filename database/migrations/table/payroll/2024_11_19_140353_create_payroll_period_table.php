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
        Schema::create('payroll_period', function (Blueprint $table) {
            $table->id();
            $table->integer('period')->index('idx_payroll_period_period');
            $table->date('period_start')->index('idx_payroll_period_period_start');
            $table->date('period_end')->index('idx_payroll_period_period_end');
            $table->date('paydate')->index('idx_payroll_period_paydate');
            $table->date('month_end');
            $table->year('year_end');
            $table->tinyInteger('hascontri')->default(1)->comment('1: no contri, 2: has contri');
            $table->tinyInteger('period_type')->default(1)->comment('1: 1st half, 2: 2nd half, 3: monthly');
            $table->integer('grace_hour')->default(24);
            $table->integer('daysno')->default(0);
            $table->integer('headno')->default(0);
            $table->integer('tk_process_idacct')->nullable()->index('idx_payroll_period_tk_process_idacct');
            $table->timestamp('tk_process_date')->nullable();
            $table->tinyInteger('tk_process_status')->default(0)->comment('0: Open, 1: Closed');
            $table->integer('pay_process_idacct')->nullable()->index('idx_payroll_period_pay_process_idacct');
            $table->timestamp('pay_process_date')->nullable();
            $table->tinyInteger('pay_process_status')->nullable()->default(0)->comment('0: Open, 1: Closed');
            $table->tinyInteger('status')->default(0)->comment('0: Open, 1: Closed');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payroll_period');
    }
};
