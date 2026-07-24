<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add bonus-specific tracking columns to payroll_entry.
     *
     * - source_ref : when source='bonus', references payroll_bonus_run.id
     * - idtranstype: the transaction type that determined kind + taxability
     *
     * These are nullable so existing loan/batch/manual entries are unaffected.
     */
    public function up(): void
    {
        Schema::table('payroll_entry', function (Blueprint $table) {
            if (!Schema::hasColumn('payroll_entry', 'source_ref')) {
                $table->unsignedBigInteger('source_ref')->nullable()->index()->after('source');
            }
            if (!Schema::hasColumn('payroll_entry', 'idtranstype')) {
                $table->unsignedBigInteger('idtranstype')->nullable()->index()->after('source_ref');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payroll_entry', function (Blueprint $table) {
            $table->dropColumn(['source_ref', 'idtranstype']);
        });
    }
};
