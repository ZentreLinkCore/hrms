<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('incident_reports')) {
            $hasWitnessesCol = Schema::hasColumn('incident_reports', 'witnesses');
            $hasActionsCol = Schema::hasColumn('incident_reports', 'actions');
            $hasAssigneeCol = Schema::hasColumn('incident_reports', 'assignee');

            $rows = DB::table('incident_reports')->get();

            foreach ($rows as $row) {
                // Backfill created_by if missing
                if (property_exists($row, 'idacct') && $row->idacct && (!property_exists($row, 'created_by') || !$row->created_by)) {
                    DB::table('incident_reports')
                        ->where('id', $row->id)
                        ->update(['created_by' => $row->idacct]);
                }

                // Backfill witnesses to incident_report_parties
                if ($hasWitnessesCol && !empty($row->witnesses)) {
                    $witnesses = json_decode($row->witnesses, true);
                    if (is_array($witnesses)) {
                        foreach ($witnesses as $w) {
                            $name = is_string($w) ? $w : (is_array($w) ? ($w['name'] ?? null) : null);
                            if ($name) {
                                $existing = DB::table('incident_report_parties')
                                    ->where('id_incident', $row->id)
                                    ->where('name', $name)
                                    ->first();
                                if (!$existing) {
                                    DB::table('incident_report_parties')->insert([
                                        'id_incident' => $row->id,
                                        'role' => 'Witness',
                                        'name' => $name,
                                        'created_at' => $row->created_at ?? now(),
                                        'updated_at' => $row->updated_at ?? now(),
                                    ]);
                                }
                            }
                        }
                    }
                }

                // Backfill actions to incident_report_actions
                if ($hasActionsCol && !empty($row->actions)) {
                    $actions = json_decode($row->actions, true);
                    if (is_array($actions)) {
                        foreach ($actions as $act) {
                            $actionText = is_string($act) ? $act : (is_array($act) ? ($act['action'] ?? null) : null);
                            if ($actionText) {
                                $existing = DB::table('incident_report_actions')
                                    ->where('id_incident', $row->id)
                                    ->where('action', $actionText)
                                    ->first();
                                if (!$existing) {
                                    DB::table('incident_report_actions')->insert([
                                        'id_incident' => $row->id,
                                        'action' => $actionText,
                                        'acted_at' => $row->created_at ?? now(),
                                        'created_at' => $row->created_at ?? now(),
                                        'updated_at' => $row->updated_at ?? now(),
                                    ]);
                                }
                            }
                        }
                    }
                }
            }

            // Drop legacy JSON & text columns if they exist
            Schema::table('incident_reports', function (Blueprint $table) {
                if (Schema::hasColumn('incident_reports', 'witnesses')) {
                    $table->dropColumn('witnesses');
                }
                if (Schema::hasColumn('incident_reports', 'actions')) {
                    $table->dropColumn('actions');
                }
                if (Schema::hasColumn('incident_reports', 'assignee')) {
                    $table->dropColumn('assignee');
                }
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
                if (!Schema::hasColumn('incident_reports', 'witnesses')) {
                    $table->text('witnesses')->nullable();
                }
                if (!Schema::hasColumn('incident_reports', 'actions')) {
                    $table->text('actions')->nullable();
                }
                if (!Schema::hasColumn('incident_reports', 'assignee')) {
                    $table->string('assignee')->nullable();
                }
            });
        }
    }
};
