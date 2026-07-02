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
        Schema::create('attendance_disputes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('idacct')->index('idx_attendance_disputes_idacct')->constrained('accounts')->onDelete('cascade');
            $table->string('issue_type')->index('idx_attendance_disputes_issue_type');
            $table->date('date')->index('idx_attendance_disputes_date');
            $table->text('description')->nullable();
            $table->string('status', 20)->default('Pending')->index('idx_attendance_disputes_status');
            $table->json('attachments')->nullable();
            $table->json('timeline')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendance_disputes');
    }
};
