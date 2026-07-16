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
        Schema::create('employee_separation', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('idacct');                 // -> accounts.id
            $table->string('separation_type');                    // Resignation | Termination | Retirement | End of Contract | AWOL
            $table->text('reason')->nullable();
            $table->date('filed_date')->nullable();
            $table->date('last_working_day')->nullable();
            $table->date('effective_date')->nullable();
            $table->string('status')->default('Filed');           // Filed -> Approved -> For Clearance -> Cleared -> Endorsed -> Completed
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->date('approved_date')->nullable();
            $table->text('remarks')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('idacct', 'idx_employee_separation_idacct');
            $table->index('status', 'idx_employee_separation_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_separation');
    }
};
