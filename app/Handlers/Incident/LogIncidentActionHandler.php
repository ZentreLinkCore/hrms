<?php

namespace App\Handlers\Incident;

use App\Handlers\Handler;
use App\Models\IncidentReport;
use App\Models\IncidentReportAction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Exception;

class LogIncidentActionHandler extends Handler
{
    public static function execute($params = [])
    {
        return DB::transaction(function () use ($params) {
            $id = $params['id'] ?? null;
            $incident = IncidentReport::find($id);

            if (!$incident) {
                throw new Exception('Incident report not found.', 404);
            }

            if (empty($params['action'])) {
                throw new Exception('Action title is required.', 422);
            }

            $action = IncidentReportAction::create([
                'id_incident' => $incident->id,
                'action'      => $params['action'],
                'notes'       => $params['notes'] ?? null,
                'acted_by'    => Auth::id(),
                'acted_at'    => now(),
            ]);

            return $action;
        });
    }
}
