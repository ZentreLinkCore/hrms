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
        if (!Schema::hasTable('payroll_entry')) {
            Schema::create('payroll_entry', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('idacct')->index();
                $table->unsignedBigInteger('idpayperiod')->index();
                $table->string('description');
                $table->enum('kind', ['earning', 'deduction'])->default('earning');
                $table->string('source', 50)->default('manual'); // bonus, incentive, allowance, manual, correction
                $table->decimal('amount', 12, 2)->default(0.00);
                $table->boolean('taxable')->default(true);
                $table->tinyInteger('status')->default(1); // 1 = pending/active, 2 = processed
                $table->timestamps();

                $table->foreign('idacct')->references('id')->on('account')->onDelete('cascade');
                $table->foreign('idpayperiod')->references('id')->on('payroll_period')->onDelete('cascade');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payroll_entry');
    }
};
