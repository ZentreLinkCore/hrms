<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Creates the payroll_loan table for tracking employee loan issuances.
     * Spec ref: .agents/specs/subhrms/payroll/loans.md §3a
     */
    public function up(): void
    {
        Schema::create('payroll_loan', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('idacct')->index();            // → accounts.id
            $table->integer('idloantype')->index();        // → loantype.id
            $table->string('reference_no')->nullable();    // lender/loan reference
            $table->decimal('principal', 14, 2);           // total loan amount
            $table->integer('term_count');                 // number of amortizations
            $table->decimal('amort_amount', 12, 2);        // per-period deduction
            $table->decimal('balance', 14, 2);             // outstanding (starts = principal)
            $table->integer('start_period')->index();      // first payroll_period.id to deduct
            $table->string('status')->default('active');   // active | paid | suspended
            $table->string('remarks')->nullable();
            $table->integer('created_by')->nullable();
            $table->timestamps();

            // Indexes for common query patterns
            $table->index(['idacct', 'status']);
            $table->index(['status', 'start_period']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payroll_loan');
    }
};
