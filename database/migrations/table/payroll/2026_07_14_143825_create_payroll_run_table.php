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
        Schema::create('payroll_run', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('idpayperiod')->index('idx_payroll_run_idpayperiod');
            $table->string('cycle', 50)->default('regular');
            $table->tinyInteger('status')->default(0)->comment('0: Draft/Open, 1: Closed');
            $table->integer('headcount')->default(0);
            $table->decimal('total_gross', 14, 2)->default(0.00);
            $table->decimal('total_net', 14, 2)->default(0.00);
            $table->unsignedInteger('processed_by')->nullable()->index('idx_payroll_run_processed_by');
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();

            $table->unique(['idpayperiod', 'cycle'], 'uq_payroll_run_period_cycle');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payroll_run');
    }
};
