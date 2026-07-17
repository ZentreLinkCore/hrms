<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Creates payroll_loan_schedule — the amortization ledger per loan.
     * Spec ref: .agents/specs/subhrms/payroll/loans.md §3b
     */
    public function up(): void
    {
        Schema::create('payroll_loan_schedule', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('idloan')->index();   // → payroll_loan.id
            $table->integer('seq');                           // amortization number (1..term)
            $table->integer('idpayperiod')->nullable();       // period it was applied to (payroll_period.id)
            $table->decimal('due_amount', 12, 2);
            $table->tinyInteger('paid')->default(0);          // 0 = pending, 1 = paid
            $table->unsignedBigInteger('idpayrollentry')->nullable(); // → payroll_entry.id (future)
            $table->timestamps();

            // Compound index for idempotency check (loan + period)
            $table->index(['idloan', 'idpayperiod']);
            $table->index(['idloan', 'seq']);

            $table->foreign('idloan')
                ->references('id')
                ->on('payroll_loan')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payroll_loan_schedule');
    }
};
