<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Creates the payroll_bonus_run header table for Bonus / Special Pay entries.
     */
    public function up(): void
    {
        if (!Schema::hasTable('payroll_bonus_run')) {
            Schema::create('payroll_bonus_run', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('idpayperiod')->index();
                $table->unsignedBigInteger('idtranstype')->nullable()->index();
                $table->string('name');
                $table->string('kind', 20)->default('earning');     // earning | deduction — driven by transaction type
                $table->string('mode', 20)->default('fixed');       // fixed | per_employee
                $table->decimal('total_amount', 14, 2)->default(0.00);
                $table->integer('headcount')->default(0);
                $table->tinyInteger('status')->default(0);          // 0=Draft, 1=Posted
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamps();

                $table->foreign('idpayperiod')
                    ->references('id')->on('payroll_period')
                    ->onDelete('cascade');

                $table->foreign('idtranstype')
                    ->references('id')->on('transactiontype')
                    ->onDelete('restrict');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payroll_bonus_run');
    }
};
