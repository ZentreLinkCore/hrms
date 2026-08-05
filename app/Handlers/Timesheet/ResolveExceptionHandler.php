<?php

namespace App\Handlers\Timesheet;

use App\Handlers\Handler;
use App\Models\AccountDetailVW;
use App\Models\AttendanceException;
use App\Queries\AttendanceAdjustment\HandleAttendanceAdjustmentQuery;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ResolveExceptionHandler extends Handler
{
    public static function execute($params = [])
    {
        $id = $params['id'];
        $payload = $params['payload'];

        // Clean EXC- prefix if present
        $cleanId = str_replace('EXC-', '', $id);
        $exception = AttendanceException::with('accountDetail')->findOrFail($cleanId);

        return DB::transaction(function () use ($exception, $payload) {
            $exception->status = 'Resolved';
            $exception->resolved_by = optional(AccountDetailVW::find(Auth::id()))->fullname ?? ('Account #' . Auth::id());
            $exception->resolved_at = now();

            $details = '';
            if ($payload['strategy'] === 'custom') {
                $punchIn = $payload['punchIn'] ?? null;
                $punchOut = $payload['punchOut'] ?? null;
                $hrs = ($punchIn && $punchOut)
                    ? round((strtotime($punchOut) - strtotime($punchIn)) / 3600, 2)
                    : 0.00;

                // The corrected punches are the source of truth for payroll — create
                // a pre-approved attendance adjustment so HandleTimesheet picks it up,
                // the same pipeline the employee-portal filing flow already uses.
                HandleAttendanceAdjustmentQuery::createAdjustment([
                    'docnumber' => 'EXC' . $exception->id . '-' . time(),
                    'idacct' => $exception->idacct,
                    'date' => $exception->date->format('Y-m-d'),
                    'stime' => $punchIn ? date('H:i:s', strtotime($punchIn)) : null,
                    'etime' => $punchOut ? date('H:i:s', strtotime($punchOut)) : null,
                    'hrs' => max(0, $hrs),
                    'remarks' => $payload['remark'] ?? "Resolved from exception {$exception->id}.",
                    'status' => 1,
                ]);

                $details = "Custom logs applied: In $punchIn, Out $punchOut.";
            } else if ($payload['strategy'] === 'ignore') {
                $remark = $payload['remark'] ?? '';
                $details = "Ignored exception. Remark: $remark";
            }
            $exception->resolution_details = $details;
            $exception->save();

            return [
                'success' => true,
                'exception' => [
                    'id' => 'EXC-' . $exception->id,
                    'empid' => $exception->accountDetail ? $exception->accountDetail->empid : 'EMP-000',
                    'fullname' => $exception->accountDetail ? $exception->accountDetail->fullname : 'Unknown',
                    'position' => $exception->accountDetail ? $exception->accountDetail->position : 'Employee',
                    'unit' => $exception->accountDetail ? $exception->accountDetail->unit : 'Operations',
                    'issue_type' => $exception->issue_type,
                    'date' => $exception->date ? $exception->date->format('Y-m-d') : null,
                    'description' => $exception->description,
                    'severity' => $exception->severity,
                    'status' => $exception->status,
                    'resolved_by' => $exception->resolved_by,
                    'resolved_at' => $exception->resolved_at ? $exception->resolved_at->format('Y-m-d H:i:s') : null,
                    'resolution_details' => $exception->resolution_details,
                    'created_at' => $exception->created_at->format('Y-m-d H:i:s'),
                ]
            ];
        });
    }
}
