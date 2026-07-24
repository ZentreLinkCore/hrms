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
        Schema::create('payroll_bonus_run_detail', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('idbonusrun')->index()->comment('FK to payroll_bonus_run.id');
            $table->unsignedBigInteger('idacct')->index()->comment('FK to accounts.id');
            $table->unsignedBigInteger('idpayperiod')->index()->comment('FK to payroll_period.id');
            $table->unsignedBigInteger('idtranstype')->nullable()->index()->comment('FK to transactiontype.id');

            $table->decimal('gross_amount', 12, 2)->default(0.00);
            $table->decimal('taxable_amount', 12, 2)->default(0.00);
            $table->decimal('tax_amount', 12, 2)->default(0.00);
            $table->decimal('net_amount', 12, 2)->default(0.00);

            $table->tinyInteger('status')->default(1)->comment('1: Draft/Active, 2: Released, 0: Cancelled');
            $table->timestamps();

            $table->foreign('idbonusrun')
                ->references('id')
                ->on('payroll_bonus_run')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payroll_bonus_run_detail');
    }
};
