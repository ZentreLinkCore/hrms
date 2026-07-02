<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Creates a normalized child table for per-leave-type breakdown
     * per employee per cutoff period. This replaces the need for
     * hard-coded sl_days, vl_days, etc. columns on timesheet_summary.
     */
    public function up(): void
    {
        Schema::create('timesheet_summary_leaves', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('idacct')->index('idx_tsl_idacct');
            $table->unsignedBigInteger('idpayperiod')->index('idx_tsl_idpayperiod');
            $table->unsignedBigInteger('idleave')->nullable()->index('idx_tsl_idleave');

            // Snapshot of the leave type at process time (immutable record)
            $table->string('leave_alias', 20)->nullable();   // e.g. SL, VL, LWOP
            $table->string('leave_type', 100)->nullable();   // e.g. Sick Leave, Vacation Leave

            $table->decimal('days', 5, 2)->default(0.00);

            // Flags whether this leave was approved in a PRIOR cutoff but
            // included in this cutoff's computation (late-approval carryover)
            $table->tinyInteger('is_carryover')->default(0);

            $table->timestamps();

            // Unique constraint: one row per employee+period+leave type+carryover flag
            $table->unique(
                ['idacct', 'idpayperiod', 'idleave', 'is_carryover'],
                'uq_tsl_acct_period_leave_carryover'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('timesheet_summary_leaves');
    }
};
