<?php

namespace App\Handlers\Incident;

use App\Handlers\Handler;
use App\Models\IncidentReport;
use App\Models\IncidentReportAction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Exception;

class TransitionIncidentStatusHandler extends Handler
{
    /** Single source of truth for allowed status transitions per Spec Section 4c */
    public const TRANSITIONS = [
        'open'          => ['investigating', 'cancelled'],
        'investigating' => ['resolved', 'cancelled'],
        'resolved'      => ['closed', 'investigating'],
        'closed'        => [],
        'cancelled'     => [],
    ];

    public static function execute($params = [])
    {
        return DB::transaction(function () use ($params) {
            $id = $params['id'] ?? null;
            $toStatus = strtolower($params['status'] ?? '');
            $incident = IncidentReport::find($id);

            if (!$incident) {
                throw new Exception('Incident report not found.', 404);
            }

            $currentStatus = strtolower($incident->status);

            // Validate against transition map (AC-18)
            $allowed = self::TRANSITIONS[$currentStatus] ?? [];
            if (!in_array($toStatus, $allowed, true)) {
                throw new Exception("Cannot change status from {$currentStatus} to {$toStatus}.", 422);
            }

            // Check closure narrative / resolution (AC-20)
            $resolution = $params['resolution'] ?? $incident->resolution;
            if ($toStatus === 'closed' && empty($resolution)) {
                throw new Exception('A resolution is required before closing an incident.', 422);
            }
            if ($toStatus === 'resolved' && empty($resolution)) {
                throw new Exception('A resolution is required before resolving an incident.', 422);
            }

            $updateData = [
                'status'     => $toStatus,
                'updated_at' => now(),
            ];

            if ($resolution) {
                $updateData['resolution'] = $resolution;
            }

            if ($toStatus === 'resolved') {
                $updateData['resolved_at'] = now();
            } elseif ($toStatus === 'investigating' && $currentStatus === 'resolved') {
                $updateData['resolved_at'] = null;
            }

            if ($toStatus === 'closed') {
                $updateData['closed_by'] = Auth::id();
            }

            // Concurrency guard: conditional update on current status (AC-19)
            $affected = IncidentReport::where('id', $incident->id)
                ->where('status', $currentStatus)
                ->update($updateData);

            if ($affected === 0) {
                throw new Exception('Incident status has already changed. Please refresh.', 409);
            }

            // Append status action row (AC-17)
            IncidentReportAction::create([
                'id_incident' => $incident->id,
                'action'      => "Status changed to {$toStatus}",
                'notes'       => !empty($resolution) ? "Resolution: {$resolution}" : null,
                'acted_by'    => Auth::id(),
                'acted_at'    => now(),
            ]);

            return IncidentReport::find($incident->id);
        });
    }
}
