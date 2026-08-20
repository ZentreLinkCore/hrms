<?php

namespace App\Handlers\Incident;

use App\Handlers\Handler;
use App\Models\IncidentReport;
use App\Models\IncidentReportParty;
use App\Models\IncidentReportAction;
use App\Models\Account;
use App\Models\AccountDetailVW;
use App\Models\Unit;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Exception;

class FileIncidentReportHandler extends Handler
{
    /**
     * File a new incident report inside a transaction with concurrency-safe
     * IR-number generation and initial party/action seeding.
     */
    public static function execute($params = [])
    {
        return DB::transaction(function () use ($params) {
            $year = date('Y');
            $irNumber = self::generateIrNumber($year);

            $subjectId = null;
            $subjectUnitId = null;
            $subjectName = null;

            if (!empty($params['idacct'])) {
                $subjectId = self::resolveAccountId($params['idacct']);
                if (!$subjectId) {
                    throw new Exception('Employee not found.');
                }
                $detail = AccountDetailVW::where('id', $subjectId)->first();
                if ($detail) {
                    $subjectName = $detail->fullname;
                    if ($detail->unit) {
                        $unit = Unit::where('name', $detail->unit)->first();
                        $subjectUnitId = $unit ? $unit->id : null;
                    }
                }
            }

            $currentUserId = Auth::id();
            $reporterId = $params['idacct_reporter'] ?? $currentUserId;
            $reportedByName = $params['reported_by'] ?? null;

            if (!$reportedByName && $reporterId) {
                $reporterDetail = AccountDetailVW::where('id', $reporterId)->first();
                $reportedByName = $reporterDetail ? $reporterDetail->fullname : 'HR Personnel';
            }

            $unitId = $params['unit_id'] ?? $subjectUnitId;
            $deptName = null;
            if ($unitId) {
                $unitObj = Unit::find($unitId);
                $deptName = $unitObj ? $unitObj->name : null;
            }

            $incident = IncidentReport::create([
                'ir_number'        => $irNumber,
                'title'            => $params['title'],
                'category'         => $params['category'],
                'severity'         => strtolower($params['severity']),
                'status'           => 'open',
                'idacct'           => $subjectId,
                'created_by'       => $currentUserId,
                'idacct_reporter'  => $reporterId,
                'reported_by'      => $reportedByName,
                'idacct_assignee'  => null,
                'unit_id'          => $unitId,
                'department'       => $deptName,
                'location'         => $params['location'] ?? null,
                'occurred_at'      => !empty($params['occurred_at']) ? $params['occurred_at'] : now(),
                'reported_at'      => now(),
                'description'      => $params['description'] ?? null,
            ]);

            // 1. Seed Subject party if employee is specified
            if ($subjectId) {
                IncidentReportParty::create([
                    'id_incident' => $incident->id,
                    'role'        => 'Subject',
                    'idacct'      => $subjectId,
                    'name'        => $subjectName,
                ]);
            }

            // 2. Seed Witnesses if provided
            if (!empty($params['witnesses']) && is_array($params['witnesses'])) {
                foreach ($params['witnesses'] as $w) {
                    $wIdacct = !empty($w['idacct']) ? self::resolveAccountId($w['idacct']) : null;
                    $wName = $w['name'] ?? null;
                    $wRemarks = $w['remarks'] ?? null;

                    if ($wIdacct || $wName) {
                        IncidentReportParty::create([
                            'id_incident' => $incident->id,
                            'role'        => 'Witness',
                            'idacct'      => $wIdacct,
                            'name'        => $wName,
                            'remarks'     => $wRemarks,
                        ]);
                    }
                }
            }

            // 3. Seed initial action
            IncidentReportAction::create([
                'id_incident' => $incident->id,
                'action'      => 'Report filed',
                'notes'       => 'Initial intake recorded',
                'acted_by'    => $currentUserId,
                'acted_at'    => now(),
            ]);

            return $incident;
        });
    }

    /**
     * Generate concurrency-safe IR number: IR-{YYYY}-{NNNN}
     * Queries MAX(ir_number) under row lock within transaction.
     */
    private static function generateIrNumber(string $year): string
    {
        $prefix = "IR-{$year}-";

        $max = IncidentReport::where('ir_number', 'like', "{$prefix}%")
            ->lockForUpdate()
            ->selectRaw('MAX(ir_number) as max_ir')
            ->value('max_ir');

        $nextNumber = 1;
        if ($max) {
            $parts = explode('-', $max);
            $lastSeq = (int) end($parts);
            $nextNumber = $lastSeq + 1;
        }

        return $prefix . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Resolve account id from numeric ID or empid string.
     */
    private static function resolveAccountId($identifier): ?int
    {
        if (empty($identifier)) {
            return null;
        }

        if (is_numeric($identifier) && (int) $identifier > 0) {
            $account = Account::find((int) $identifier);
            if ($account) {
                return (int) $account->id;
            }
        }

        $account = Account::where('empid', (string) $identifier)->first();
        return $account ? (int) $account->id : null;
    }
}
