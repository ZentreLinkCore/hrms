<?php

namespace App\Handlers\Incident;

use App\Handlers\Handler;
use App\Models\IncidentReport;
use App\Models\IncidentReportParty;
use App\Models\Account;
use App\Models\Unit;
use Illuminate\Support\Facades\DB;
use Exception;

class UpdateIncidentReportHandler extends Handler
{
    public static function execute($params = [])
    {
        return DB::transaction(function () use ($params) {
            $id = $params['id'] ?? null;
            $incident = IncidentReport::find($id);

            if (!$incident) {
                throw new Exception('Incident report not found.');
            }

            $updateData = [];

            if (isset($params['title'])) {
                $updateData['title'] = $params['title'];
            }
            if (isset($params['category'])) {
                $updateData['category'] = $params['category'];
            }
            if (isset($params['severity'])) {
                $updateData['severity'] = strtolower($params['severity']);
            }
            if (isset($params['location'])) {
                $updateData['location'] = $params['location'];
            }
            if (isset($params['occurred_at'])) {
                $updateData['occurred_at'] = $params['occurred_at'];
            }
            if (isset($params['description'])) {
                $updateData['description'] = $params['description'];
            }
            if (isset($params['unit_id'])) {
                $updateData['unit_id'] = $params['unit_id'];
                $unit = Unit::find($params['unit_id']);
                if ($unit) {
                    $updateData['department'] = $unit->name;
                }
            }

            $incident->update($updateData);

            // Sync witnesses if array provided
            if (isset($params['witnesses']) && is_array($params['witnesses'])) {
                IncidentReportParty::where('id_incident', $incident->id)
                    ->where('role', 'Witness')
                    ->delete();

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

            return $incident;
        });
    }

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
