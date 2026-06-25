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
        if (!Schema::hasTable('incident_reports')) {
            Schema::create('incident_reports', function (Blueprint $table) {
                $table->id();
                $table->string('ir_number')->unique();
                $table->string('title');
                $table->string('category');
                $table->string('severity');
                $table->string('status')->default('open');
                $table->string('reported_by')->nullable();
                $table->integer('idacct')->nullable()->index('idx_incident_reports_idacct');
                $table->string('department')->nullable();
                $table->string('location')->nullable();
                $table->timestamp('reported_at')->nullable();
                $table->string('assignee')->nullable();
                $table->text('description')->nullable();
                $table->text('witnesses')->nullable(); // JSON array
                $table->text('actions')->nullable(); // JSON array
                $table->timestamps();
            });

            // Seed mock data
            $mockIncidents = [
                [
                    'ir_number' => 'IR-2026-0042',
                    'title' => 'Slip and fall in warehouse aisle B',
                    'category' => 'Workplace Safety',
                    'severity' => 'high',
                    'status' => 'investigating',
                    'reported_by' => 'Maria Santos',
                    'idacct' => null,
                    'department' => 'Logistics',
                    'location' => 'Warehouse — Aisle B',
                    'reported_at' => '2026-06-17 09:15:00',
                    'assignee' => 'Safety Officer — Juan Dela Cruz',
                    'description' => 'Employee slipped on a wet floor near the loading dock. No serious injury reported; first aid was administered on site. Area was cordoned off pending cleanup.',
                    'witnesses' => json_encode(['Carlos Mendoza', 'Ana Reyes']),
                    'actions' => json_encode(['First aid administered', 'Area cordoned off', 'Incident form filed']),
                    'created_at' => '2026-06-17 09:15:00',
                    'updated_at' => '2026-06-17 14:30:00',
                ],
                [
                    'ir_number' => 'IR-2026-0041',
                    'title' => 'Unauthorized access attempt — server room',
                    'category' => 'Security',
                    'severity' => 'critical',
                    'status' => 'open',
                    'reported_by' => 'IT Security Desk',
                    'idacct' => null,
                    'department' => 'Information Technology',
                    'location' => 'HQ — Server Room Level 2',
                    'reported_at' => '2026-06-16 22:40:00',
                    'assignee' => 'Security Lead — Paolo Garcia',
                    'description' => 'Badge reader logged failed entry attempts outside business hours. CCTV review in progress. No physical breach confirmed.',
                    'witnesses' => json_encode(['Night shift guard']),
                    'actions' => json_encode(['CCTV footage secured', 'Access logs exported']),
                    'created_at' => '2026-06-16 22:40:00',
                    'updated_at' => '2026-06-16 23:05:00',
                ],
                [
                    'ir_number' => 'IR-2026-0040',
                    'title' => 'Verbal harassment complaint — Team Alpha',
                    'category' => 'HR Conduct',
                    'severity' => 'medium',
                    'status' => 'investigating',
                    'reported_by' => 'Anonymous (HR Hotline)',
                    'idacct' => null,
                    'department' => 'Customer Support',
                    'location' => 'Floor 3 — Open Office',
                    'reported_at' => '2026-06-15 11:20:00',
                    'assignee' => 'HR Business Partner — Liza Tan',
                    'description' => 'Report of repeated inappropriate comments during team meetings. HR interview schedule sent to involved parties.',
                    'witnesses' => json_encode(['Confidential']),
                    'actions' => json_encode(['Initial intake completed', 'Interviews scheduled']),
                    'created_at' => '2026-06-15 11:20:00',
                    'updated_at' => '2026-06-16 10:00:00',
                ],
                [
                    'ir_number' => 'IR-2026-0039',
                    'title' => 'Minor chemical spill — cleaning supply',
                    'category' => 'Environmental',
                    'severity' => 'low',
                    'status' => 'resolved',
                    'reported_by' => 'Facilities Team',
                    'idacct' => null,
                    'department' => 'Administration',
                    'location' => 'Pantry — 2nd Floor',
                    'reported_at' => '2026-06-14 08:05:00',
                    'assignee' => 'Facilities — Mark Lim',
                    'description' => 'Small quantity of cleaning agent spilled during restocking. Contained with spill kit. No exposure injuries.',
                    'witnesses' => json_encode(['Facilities staff on duty']),
                    'actions' => json_encode(['Spill contained', 'MSDS reviewed', 'Area cleared']),
                    'created_at' => '2026-06-14 08:05:00',
                    'updated_at' => '2026-06-14 12:00:00',
                ],
                [
                    'ir_number' => 'IR-2026-0038',
                    'title' => 'Equipment malfunction — forklift brake failure',
                    'category' => 'Workplace Safety',
                    'severity' => 'high',
                    'status' => 'resolved',
                    'reported_by' => 'Warehouse Supervisor',
                    'idacct' => null,
                    'department' => 'Logistics',
                    'location' => 'Warehouse — Bay 3',
                    'reported_at' => '2026-06-12 15:45:00',
                    'assignee' => 'Safety Officer — Juan Dela Cruz',
                    'description' => 'Forklift brake response delayed during routine move. Unit tagged out of service. Vendor maintenance completed.',
                    'witnesses' => json_encode(['Operator — Rico Bautista']),
                    'actions' => json_encode(['Equipment tagged out', 'Vendor repair', 'Re-inspection passed']),
                    'created_at' => '2026-06-12 15:45:00',
                    'updated_at' => '2026-06-13 09:30:00',
                ],
                [
                    'ir_number' => 'IR-2026-0037',
                    'title' => 'Data privacy — misdirected payroll email',
                    'category' => 'Data Privacy',
                    'severity' => 'medium',
                    'status' => 'closed',
                    'reported_by' => 'Payroll Team',
                    'idacct' => null,
                    'department' => 'Finance',
                    'location' => 'Remote / Email',
                    'reported_at' => '2026-06-10 16:00:00',
                    'assignee' => 'DPO — Elena Villanueva',
                    'description' => 'Payslip PDF sent to incorrect internal distribution list. Email recalled within 15 minutes. Affected users notified.',
                    'witnesses' => json_encode(['Payroll admin']),
                    'actions' => json_encode(['Email recall', 'User notification', 'Process review']),
                    'created_at' => '2026-06-10 16:00:00',
                    'updated_at' => '2026-06-11 17:00:00',
                ],
                [
                    'ir_number' => 'IR-2026-0036',
                    'title' => 'Fire alarm false activation — cafeteria',
                    'category' => 'Facilities',
                    'severity' => 'low',
                    'status' => 'closed',
                    'reported_by' => 'Building Admin',
                    'idacct' => null,
                    'department' => 'Administration',
                    'location' => 'Cafeteria',
                    'reported_at' => '2026-06-08 12:10:00',
                    'assignee' => 'Facilities — Mark Lim',
                    'description' => 'Smoke detector triggered during kitchen equipment test. Evacuation lasted 8 minutes. No fire found.',
                    'witnesses' => json_encode(['All floor occupants']),
                    'actions' => json_encode(['Evacuation drill noted', 'Detector recalibrated']),
                    'created_at' => '2026-06-08 12:10:00',
                    'updated_at' => '2026-06-08 13:00:00',
                ],
                [
                    'ir_number' => 'IR-2026-0035',
                    'title' => 'Workplace injury — repetitive strain (initial report)',
                    'category' => 'Workplace Safety',
                    'severity' => 'medium',
                    'status' => 'open',
                    'reported_by' => 'Employee Self-Report',
                    'idacct' => null,
                    'department' => 'Engineering',
                    'location' => 'Floor 5 — Dev Pod',
                    'reported_at' => '2026-06-07 10:30:00',
                    'assignee' => 'Unassigned',
                    'description' => 'Employee reports wrist discomfort after extended typing sessions. Ergonomic assessment requested.',
                    'witnesses' => json_encode([]),
                    'actions' => json_encode(['Report logged', 'Pending assignment']),
                    'created_at' => '2026-06-07 10:30:00',
                    'updated_at' => '2026-06-07 10:30:00',
                ]
            ];

            DB::table('incident_reports')->insert($mockIncidents);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('incident_reports');
    }
};
