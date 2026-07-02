<?php

namespace App\Domain\Handlers\tk;

use App\Domain\Handlers\Handler;
use App\Models\AttendanceDispute;
use Illuminate\Support\Facades\DB;

class ProcessDisputeHandler extends Handler
{
    public static function execute($params = [])
    {
        $id = $params['id'];
        $status = $params['status'];
        $details = $params['details'] ?? [];

        // Clean DIS- prefix if present
        $cleanId = str_replace('DIS-', '', $id);
        $dispute = AttendanceDispute::with('accountDetail')->findOrFail($cleanId);

        return DB::transaction(function () use ($dispute, $status, $details) {
            if ($status) {
                $dispute->status = $status;
            }

            $nowStr = now()->format('Y-m-d H:i:s');
            $timeline = $dispute->timeline ?? [];

            if (!empty($details['message'])) {
                $timeline[] = [
                    'sender' => 'Timekeeper Admin',
                    'role' => 'Timekeeper',
                    'message' => $details['message'],
                    'timestamp' => $nowStr
                ];
            } else if ($status === 'Approved') {
                $timeline[] = [
                    'sender' => 'Timekeeper Admin',
                    'role' => 'Timekeeper',
                    'message' => 'Dispute approved. Recalculated hours successfully synced to timesheet records.',
                    'timestamp' => $nowStr
                ];
            } else if ($status === 'Rejected') {
                $remark = $details['remark'] ?? 'Insufficient justification.';
                $timeline[] = [
                    'sender' => 'Timekeeper Admin',
                    'role' => 'Timekeeper',
                    'message' => "Dispute rejected. Remarks: $remark",
                    'timestamp' => $nowStr
                ];
            } else if ($status === 'Info Requested') {
                $remark = $details['remark'] ?? '';
                $timeline[] = [
                    'sender' => 'Timekeeper Admin',
                    'role' => 'Timekeeper',
                    'message' => "Information requested. Remark: $remark",
                    'timestamp' => $nowStr
                ];
            }

            $dispute->timeline = $timeline;
            $dispute->save();

            return [
                'success' => true,
                'dispute' => [
                    'id' => 'DIS-' . $dispute->id,
                    'empid' => $dispute->accountDetail ? $dispute->accountDetail->empid : 'EMP-000',
                    'fullname' => $dispute->accountDetail ? $dispute->accountDetail->fullname : 'Unknown',
                    'position' => $dispute->accountDetail ? $dispute->accountDetail->position : 'Employee',
                    'unit' => $dispute->accountDetail ? $dispute->accountDetail->unit : 'Operations',
                    'issue_type' => $dispute->issue_type,
                    'date' => $dispute->date ? $dispute->date->format('Y-m-d') : null,
                    'description' => $dispute->description,
                    'status' => $dispute->status,
                    'submitted_at' => $dispute->created_at->format('Y-m-d H:i:s'),
                    'attachments' => $dispute->attachments ?? [],
                    'timeline' => $dispute->timeline ?? [],
                ]
            ];
        });
    }
}
