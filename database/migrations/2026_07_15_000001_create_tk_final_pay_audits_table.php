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
        Schema::create('tk_final_pay_audits', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('account_id')->unique();
            $table->string('status')->default('Draft');
            $table->string('separation_type')->default('Resignation');
            $table->date('effective_date')->nullable();
            $table->decimal('daily_rate', 15, 2)->nullable();
            $table->boolean('attendance_verified')->default(false);
            $table->boolean('leave_balances_verified')->default(false);
            $table->boolean('missing_logs_resolved')->default(false);
            $table->boolean('payroll_adjustments_reviewed')->default(false);
            $table->boolean('employee_cleared')->default(false);
            $table->boolean('ready_for_endorsement')->default(false);
            $table->timestamps();
            $table->softDeletes();

            $table->index('account_id', 'idx_tk_final_pay_audits_account_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tk_final_pay_audits');
    }
};
