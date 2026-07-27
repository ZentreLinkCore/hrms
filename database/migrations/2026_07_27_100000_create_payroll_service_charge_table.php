<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Creates the payroll_service_charge header table.
     * One row = one collected service-charge pool for a pay period, distributed
     * across eligible employees (accountjob.sc_stat = 1). Per-employee shares are
     * the produced payroll_entry rows (source='service_charge') plus the
     * payroll_service_charge_share child rows (for auditability).
     */
    public function up(): void
    {
        if (!Schema::hasTable('payroll_service_charge')) {
            Schema::create('payroll_service_charge', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('idpayperiod')->index();
                $table->unsignedBigInteger('idtranstype')->nullable()->index();  // earning transaction type to post under
                $table->decimal('pool_amount', 14, 2)->default(0.00);            // total collected pool
                $table->string('method', 20)->default('hours');                 // hours | equal
                $table->decimal('total_weight', 12, 2)->default(0.00);          // Σ weight (hours = Σ worked hrs, equal = headcount)
                $table->decimal('total_workhours', 12, 2)->default(0.00);       // Σ eligible worked hours for the period
                $table->decimal('sc_hourly_rate', 12, 4)->default(0.0000);      // pool ÷ total_workhours (hours method)
                $table->integer('headcount')->default(0);                       // eligible employees
                $table->tinyInteger('status')->default(0);                      // 0=Draft, 1=Distributed
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('payroll_service_charge');
    }
};
