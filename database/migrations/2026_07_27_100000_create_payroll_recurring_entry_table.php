<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Creates the payroll_recurring_entry table for repeating payroll templates.
     */
    public function up(): void
    {
        if (!Schema::hasTable('payroll_recurring_entry')) {
            Schema::create('payroll_recurring_entry', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('idacct')->index();
                $table->unsignedBigInteger('idtranstype')->index();
                $table->string('kind', 20)->default('earning');            // earning | deduction
                $table->decimal('amount', 12, 2)->default(0.00);
                $table->string('frequency', 20)->default('every');         // every | monthly | first_half | second_half
                $table->unsignedBigInteger('start_period')->nullable()->index();
                $table->unsignedBigInteger('end_period')->nullable()->index();
                $table->tinyInteger('active')->default(1);                 // 1=Active, 0=Inactive
                $table->text('remarks')->nullable();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payroll_recurring_entry');
    }
};
