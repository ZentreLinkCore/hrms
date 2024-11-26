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
        Schema::create('leave_applications', function (Blueprint $table) {
            $table->id();
            $table->string('docnumber')->nullable()->index('idx_leave_applications_docnumber');
            $table->integer('idacct')->nullable()->index('idx_leave_applications_idacct');
            $table->integer('idleave')->nullable()->index('idx_leave_applications_idleave');
            $table->integer('idshift')->nullable()->index('idx_leave_applications_idshift');
            $table->integer('idtimeleavetype')->nullable()->index('idx_leave_applications_idtimeleavetype');
            $table->date('stime')->nullable()->index('idx_leave_applications_stime');
            $table->date('etime')->nullable()->index('idx_leave_applications_etime');
            $table->string('hrs', 10)->nullable();
            $table->text('remarks')->nullable();
            $table->string('file')->nullable();
            $table->integer('idpayperiod')->nullable()->index('idx_leave_applications_idpayperiod');
            $table->integer('approver1')->nullable()->index('idx_leave_applications_approver1');
            $table->timestamp('approver1_at')->nullable();
            $table->tinyInteger('approver1_stat')->default(0)->comment('0: pending, 1: approved, 2: disapproved');
            $table->integer('approver2')->nullable()->index('idx_leave_applications_approver2');
            $table->timestamp('approver2_at')->nullable();
            $table->tinyInteger('approver2_stat')->default(0)->comment('0: pending, 1: approved, 2: disapproved');
            $table->integer('approver3')->nullable()->index('idx_leave_applications_approver3');
            $table->timestamp('approver3_at')->nullable();
            $table->tinyInteger('approver3_stat')->default(0)->comment('0: pending, 1: approved, 2: disapproved');
            $table->integer('approver4')->nullable()->index('idx_leave_applications_approver4');
            $table->timestamp('approver4_at')->nullable();
            $table->tinyInteger('approver4_stat')->default(0)->comment('0: pending, 1: approved, 2: disapproved');
            $table->integer('approver5')->nullable()->index('idx_leave_applications_approver5');
            $table->timestamp('approver5_at')->nullable();
            $table->tinyInteger('approver5_stat')->default(0)->comment('0: pending, 1: approved, 2: disapproved');
            $table->integer('cancelby')->nullable()->index('idx _leave_applications_cancelby');
            $table->timestamp('cancel_at')->nullable();
            $table->text('cancel_reason')->nullable();
            $table->timestamp('date_approve')->nullable()->index('idx_leave_applications_date_approve');
            $table->tinyInteger('status')->default(0)->comment('0: pending, 1: approved, 2: disapproved');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leave_applications');
    }
};
