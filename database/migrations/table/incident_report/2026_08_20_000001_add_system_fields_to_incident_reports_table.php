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
        if (Schema::hasTable('incident_reports')) {
            Schema::table('incident_reports', function (Blueprint $table) {
                if (!Schema::hasColumn('incident_reports', 'created_by')) {
                    $table->integer('created_by')->nullable()->after('idacct');
                }
                if (!Schema::hasColumn('incident_reports', 'idacct_reporter')) {
                    $table->integer('idacct_reporter')->nullable()->index('idx_incident_reports_idacct_reporter')->after('created_by');
                }
                if (!Schema::hasColumn('incident_reports', 'idacct_assignee')) {
                    $table->integer('idacct_assignee')->nullable()->index('idx_incident_reports_idacct_assignee')->after('reported_by');
                }
                if (!Schema::hasColumn('incident_reports', 'unit_id')) {
                    $table->integer('unit_id')->nullable()->index('idx_incident_reports_unit_id')->after('idacct_assignee');
                }
                if (!Schema::hasColumn('incident_reports', 'occurred_at')) {
                    $table->dateTime('occurred_at')->nullable()->after('location');
                }
                if (!Schema::hasColumn('incident_reports', 'resolution')) {
                    $table->text('resolution')->nullable()->after('description');
                }
                if (!Schema::hasColumn('incident_reports', 'resolved_at')) {
                    $table->dateTime('resolved_at')->nullable()->after('resolution');
                }
                if (!Schema::hasColumn('incident_reports', 'closed_by')) {
                    $table->integer('closed_by')->nullable()->after('resolved_at');
                }
            });

            // Add indexes if missing
            Schema::table('incident_reports', function (Blueprint $table) {
                // Add index for status and severity queries
                $table->index('status', 'idx_incident_reports_status');
                $table->index('severity', 'idx_incident_reports_severity');
                $table->index(['status', 'reported_at'], 'idx_incident_reports_status_reported_at');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('incident_reports')) {
            Schema::table('incident_reports', function (Blueprint $table) {
                $columns = ['created_by', 'idacct_reporter', 'idacct_assignee', 'unit_id', 'occurred_at', 'resolution', 'resolved_at', 'closed_by'];
                foreach ($columns as $col) {
                    if (Schema::hasColumn('incident_reports', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
