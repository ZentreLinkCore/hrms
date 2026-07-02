<?php

namespace App\Domain\Handlers\tk;

use App\Domain\Handlers\Handler;
use App\Models\AttendanceException;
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
            $exception->resolved_by = 'Timekeeper Admin';
            $exception->resolved_at = now();

            $details = '';
            if ($payload['strategy'] === 'autofill') {
                $details = 'Auto-filled standard shift logs.';
            } else if ($payload['strategy'] === 'custom') {
                $punchIn = $payload['punchIn'] ?? '--:--';
                $punchOut = $payload['punchOut'] ?? '--:--';
                $details = "Custom logs added: In $punchIn, Out $punchOut.";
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
