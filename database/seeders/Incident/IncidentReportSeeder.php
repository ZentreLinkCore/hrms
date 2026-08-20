<?php

namespace Database\Seeders\Incident;

use Illuminate\Database\Seeder;
use App\Models\IncidentReport;
use App\Models\IncidentReportParty;
use App\Models\IncidentReportAction;
use App\Models\Account;
use App\Models\Unit;

class IncidentReportSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Find existing accounts
        $accounts = Account::limit(10)->get();
        $account1 = $accounts->get(0);
        $account2 = $accounts->get(1) ?? $account1;
        $account3 = $accounts->get(2) ?? $account1;
        $account4 = $accounts->get(3) ?? $account1;
        $account5 = $accounts->get(4) ?? $account1;

        $adminId = $account1 ? $account1->id : 1;

        $unit = Unit::where('id', '<>', 1)->first();
        $unitId = $unit ? $unit->id : null;

        $seededIncidents = [
            [
                'ir_number' => 'IR-2026-0042',
                'title' => 'Slip and fall in warehouse aisle B',
                'category' => 'Workplace Safety',
                'severity' => 'high',
                'status' => 'investigating',
                'idacct' => $account2 ? $account2->id : null,
                'created_by' => $adminId,
                'idacct_reporter' => $adminId,
                'reported_by' => 'HR Safety Officer',
                'idacct_assignee' => $account1 ? $account1->id : null,
                'unit_id' => $unitId,
                'department' => 'Logistics',
                'location' => 'Warehouse — Aisle B',
                'occurred_at' => '2026-06-17 09:15:00',
                'reported_at' => '2026-06-17 09:30:00',
                'description' => 'Employee slipped on a wet floor near the loading dock. No serious injury reported; first aid was administered on site. Area was cordoned off pending cleanup.',
                'parties' => [
                    ['role' => 'Subject', 'idacct' => $account2 ? $account2->id : null, 'name' => null],
                    ['role' => 'Witness', 'idacct' => null, 'name' => 'Carlos Mendoza'],
                    ['role' => 'Witness', 'idacct' => null, 'name' => 'Ana Reyes'],
                ],
                'actions' => [
                    ['action' => 'Report filed', 'notes' => 'Incident intake logged', 'acted_by' => $adminId, 'acted_at' => '2026-06-17 09:30:00'],
                    ['action' => 'Assigned to Safety Officer', 'notes' => 'Investigation initiated', 'acted_by' => $adminId, 'acted_at' => '2026-06-17 10:00:00'],
                    ['action' => 'Status changed to investigating', 'notes' => 'Site inspection underway', 'acted_by' => $adminId, 'acted_at' => '2026-06-17 11:00:00'],
                ],
            ],
            [
                'ir_number' => 'IR-2026-0041',
                'title' => 'Unauthorized access attempt — server room',
                'category' => 'Security',
                'severity' => 'critical',
                'status' => 'open',
                'idacct' => $account3 ? $account3->id : null,
                'created_by' => $adminId,
                'idacct_reporter' => null,
                'reported_by' => 'IT Security Desk',
                'idacct_assignee' => null,
                'unit_id' => $unitId,
                'department' => 'Information Technology',
                'location' => 'HQ — Server Room Level 2',
                'occurred_at' => '2026-06-16 22:40:00',
                'reported_at' => '2026-06-17 08:00:00',
                'description' => 'Badge reader logged failed entry attempts outside business hours. CCTV review in progress. No physical breach confirmed.',
                'parties' => [
                    ['role' => 'Subject', 'idacct' => $account3 ? $account3->id : null, 'name' => null],
                    ['role' => 'Witness', 'idacct' => null, 'name' => 'Night shift guard'],
                ],
                'actions' => [
                    ['action' => 'Report filed', 'notes' => 'Logged via IT alert', 'acted_by' => $adminId, 'acted_at' => '2026-06-17 08:00:00'],
                    ['action' => 'Access logs exported', 'notes' => 'Forwarded to HR', 'acted_by' => $adminId, 'acted_at' => '2026-06-17 08:30:00'],
                ],
            ],
            [
                'ir_number' => 'IR-2026-0040',
                'title' => 'Verbal harassment complaint — Team Alpha',
                'category' => 'HR Conduct',
                'severity' => 'medium',
                'status' => 'investigating',
                'idacct' => $account4 ? $account4->id : null,
                'created_by' => $adminId,
                'idacct_reporter' => null,
                'reported_by' => 'Anonymous (HR Hotline)',
                'idacct_assignee' => $account1 ? $account1->id : null,
                'unit_id' => $unitId,
                'department' => 'Customer Support',
                'location' => 'Floor 3 — Open Office',
                'occurred_at' => '2026-06-15 11:20:00',
                'reported_at' => '2026-06-15 14:00:00',
                'description' => 'Report of repeated inappropriate comments during team meetings. HR interview schedule sent to involved parties.',
                'parties' => [
                    ['role' => 'Subject', 'idacct' => $account4 ? $account4->id : null, 'name' => null],
                    ['role' => 'Reporter', 'idacct' => null, 'name' => 'Anonymous (HR Hotline)'],
                ],
                'actions' => [
                    ['action' => 'Report filed', 'acted_by' => $adminId, 'acted_at' => '2026-06-15 14:00:00'],
                    ['action' => 'Status changed to investigating', 'acted_by' => $adminId, 'acted_at' => '2026-06-16 10:00:00'],
                ],
            ],
            [
                'ir_number' => 'IR-2026-0039',
                'title' => 'Minor chemical spill — cleaning supply',
                'category' => 'Environmental',
                'severity' => 'low',
                'status' => 'resolved',
                'idacct' => null,
                'created_by' => $adminId,
                'idacct_reporter' => $account1 ? $account1->id : null,
                'reported_by' => 'Facilities Team',
                'idacct_assignee' => $account1 ? $account1->id : null,
                'unit_id' => $unitId,
                'department' => 'Administration',
                'location' => 'Pantry — 2nd Floor',
                'occurred_at' => '2026-06-14 08:05:00',
                'reported_at' => '2026-06-14 08:30:00',
                'description' => 'Small quantity of cleaning agent spilled during restocking. Contained with spill kit. No exposure injuries.',
                'resolution' => 'Spill contained using spill kit, MSDS reviewed, area cleared and ventilated.',
                'resolved_at' => '2026-06-14 12:00:00',
                'closed_by' => null,
                'parties' => [
                    ['role' => 'Witness', 'idacct' => null, 'name' => 'Facilities staff on duty'],
                ],
                'actions' => [
                    ['action' => 'Report filed', 'acted_by' => $adminId, 'acted_at' => '2026-06-14 08:30:00'],
                    ['action' => 'Status changed to resolved', 'notes' => 'Area safe for re-entry', 'acted_by' => $adminId, 'acted_at' => '2026-06-14 12:00:00'],
                ],
            ],
            [
                'ir_number' => 'IR-2026-0038',
                'title' => 'Equipment malfunction — forklift brake failure',
                'category' => 'Workplace Safety',
                'severity' => 'high',
                'status' => 'resolved',
                'idacct' => $account5 ? $account5->id : null,
                'created_by' => $adminId,
                'idacct_reporter' => $account1 ? $account1->id : null,
                'reported_by' => 'Warehouse Supervisor',
                'idacct_assignee' => $account1 ? $account1->id : null,
                'unit_id' => $unitId,
                'department' => 'Logistics',
                'location' => 'Warehouse — Bay 3',
                'occurred_at' => '2026-06-12 15:45:00',
                'reported_at' => '2026-06-12 16:00:00',
                'description' => 'Forklift brake response delayed during routine move. Unit tagged out of service. Vendor maintenance completed.',
                'resolution' => 'Forklift brake pads and hydraulic line replaced by accredited technician. Safety inspection passed.',
                'resolved_at' => '2026-06-13 09:30:00',
                'closed_by' => null,
                'parties' => [
                    ['role' => 'Subject', 'idacct' => $account5 ? $account5->id : null, 'name' => null],
                    ['role' => 'Witness', 'idacct' => null, 'name' => 'Operator Rico Bautista'],
                ],
                'actions' => [
                    ['action' => 'Report filed', 'acted_by' => $adminId, 'acted_at' => '2026-06-12 16:00:00'],
                    ['action' => 'Status changed to resolved', 'acted_by' => $adminId, 'acted_at' => '2026-06-13 09:30:00'],
                ],
            ],
            [
                'ir_number' => 'IR-2026-0037',
                'title' => 'Data privacy — misdirected payroll email',
                'category' => 'Data Privacy',
                'severity' => 'medium',
                'status' => 'closed',
                'idacct' => $account4 ? $account4->id : null,
                'created_by' => $adminId,
                'idacct_reporter' => $account4 ? $account4->id : null,
                'reported_by' => 'Payroll Team',
                'idacct_assignee' => $adminId,
                'unit_id' => $unitId,
                'department' => 'Finance',
                'location' => 'Remote / Email',
                'occurred_at' => '2026-06-10 16:00:00',
                'reported_at' => '2026-06-10 16:15:00',
                'description' => 'Payslip PDF sent to incorrect internal distribution list. Email recalled within 15 minutes. Affected users notified.',
                'resolution' => 'Email recalled within 15 minutes, access revoked, affected parties briefed on privacy guidelines.',
                'resolved_at' => '2026-06-11 15:00:00',
                'closed_by' => $adminId,
                'parties' => [
                    ['role' => 'Subject', 'idacct' => $account4 ? $account4->id : null, 'name' => null],
                ],
                'actions' => [
                    ['action' => 'Report filed', 'acted_by' => $adminId, 'acted_at' => '2026-06-10 16:15:00'],
                    ['action' => 'Status changed to resolved', 'acted_by' => $adminId, 'acted_at' => '2026-06-11 15:00:00'],
                    ['action' => 'Status changed to closed', 'acted_by' => $adminId, 'acted_at' => '2026-06-11 17:00:00'],
                ],
            ],
            [
                'ir_number' => 'IR-2026-0036',
                'title' => 'Fire alarm false activation — cafeteria',
                'category' => 'Facilities',
                'severity' => 'low',
                'status' => 'closed',
                'idacct' => null,
                'created_by' => $adminId,
                'idacct_reporter' => null,
                'reported_by' => 'Building Admin',
                'idacct_assignee' => $account1 ? $account1->id : null,
                'unit_id' => $unitId,
                'department' => 'Administration',
                'location' => 'Cafeteria',
                'occurred_at' => '2026-06-08 12:10:00',
                'reported_at' => '2026-06-08 12:20:00',
                'description' => 'Smoke detector triggered during kitchen equipment test. Evacuation lasted 8 minutes. No fire found.',
                'resolution' => 'Sensor recalibrated, kitchen exhaust test protocols revised.',
                'resolved_at' => '2026-06-08 13:00:00',
                'closed_by' => $adminId,
                'parties' => [],
                'actions' => [
                    ['action' => 'Report filed', 'acted_by' => $adminId, 'acted_at' => '2026-06-08 12:20:00'],
                    ['action' => 'Status changed to closed', 'acted_by' => $adminId, 'acted_at' => '2026-06-08 13:00:00'],
                ],
            ],
            [
                'ir_number' => 'IR-2026-0035',
                'title' => 'Workplace injury — repetitive strain (initial report)',
                'category' => 'Workplace Safety',
                'severity' => 'medium',
                'status' => 'open',
                'idacct' => $account1 ? $account1->id : null,
                'created_by' => $adminId,
                'idacct_reporter' => $account1 ? $account1->id : null,
                'reported_by' => 'Employee Self-Report',
                'idacct_assignee' => null,
                'unit_id' => $unitId,
                'department' => 'Engineering',
                'location' => 'Floor 5 — Dev Pod',
                'occurred_at' => '2026-06-07 10:30:00',
                'reported_at' => '2026-06-07 10:30:00',
                'description' => 'Employee reports wrist discomfort after extended typing sessions. Ergonomic assessment requested.',
                'parties' => [
                    ['role' => 'Subject', 'idacct' => $account1 ? $account1->id : null, 'name' => null],
                ],
                'actions' => [
                    ['action' => 'Report filed', 'acted_by' => $adminId, 'acted_at' => '2026-06-07 10:30:00'],
                ],
            ],
        ];

        foreach ($seededIncidents as $data) {
            $parties = $data['parties'];
            $actions = $data['actions'];
            unset($data['parties'], $data['actions']);

            $incident = IncidentReport::updateOrCreate(
                ['ir_number' => $data['ir_number']],
                $data
            );

            // Seed parties
            foreach ($parties as $p) {
                IncidentReportParty::create([
                    'id_incident' => $incident->id,
                    'role' => $p['role'],
                    'idacct' => $p['idacct'],
                    'name' => $p['name'],
                ]);
            }

            // Seed actions
            foreach ($actions as $act) {
                IncidentReportAction::create([
                    'id_incident' => $incident->id,
                    'action' => $act['action'],
                    'notes' => $act['notes'] ?? null,
                    'acted_by' => $act['acted_by'] ?? null,
                    'acted_at' => $act['acted_at'] ?? now(),
                ]);
            }
        }
    }
}
