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
        Schema::create('employee_clearance', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_separation');          // -> employee_separation.id
            $table->string('area');                               // Dept Head | IT | Finance | Admin | HR
            $table->string('status')->default('Pending');         // Pending | Cleared | With Accountability
            $table->string('accountability')->nullable();
            $table->decimal('amount', 12, 2)->default(0);         // deductible accountability -> Payroll Final Pay
            $table->string('cleared_by')->nullable();             // departmental signatory who actually cleared (free text)
            $table->unsignedBigInteger('signed_by')->nullable();  // HR user who encoded/recorded the sign-off
            $table->date('signed_date')->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();

            $table->index('id_separation', 'idx_employee_clearance_id_separation');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_clearance');
    }
};
