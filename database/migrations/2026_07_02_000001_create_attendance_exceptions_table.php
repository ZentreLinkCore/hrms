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
        Schema::create('attendance_exceptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('idacct')->index('idx_attendance_exceptions_idacct')->constrained('accounts')->onDelete('cascade');
            $table->string('issue_type')->index('idx_attendance_exceptions_issue_type');
            $table->date('date')->index('idx_attendance_exceptions_date');
            $table->text('description')->nullable();
            $table->string('severity', 20)->default('Low')->index('idx_attendance_exceptions_severity');
            $table->string('status', 20)->default('Unresolved')->index('idx_attendance_exceptions_status');
            $table->string('resolved_by')->nullable();
            $table->dateTime('resolved_at')->nullable();
            $table->text('resolution_details')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendance_exceptions');
    }
};
