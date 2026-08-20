<?php

namespace App\Handlers\Incident;

use App\Handlers\Handler;
use App\Models\IncidentReport;
use App\Models\IncidentReportAction;
use App\Models\Account;
use App\Models\AccountDetailVW;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Exception;

class AssignIncidentReportHandler extends Handler
{
    public static function execute($params = [])
    {
        return DB::transaction(function () use ($params) {
            $id = $params['id'] ?? null;
            $incident = IncidentReport::find($id);

            if (!$incident) {
                throw new Exception('Incident report not found.');
            }

            $assigneeId = self::resolveAccountId($params['idacct'] ?? null);

            if (!$assigneeId) {
                throw new Exception('Employee not found.');
            }

            // Idempotency check (AC-22): if already assigned to this account, no duplicate action row
            if ($incident->idacct_assignee === $assigneeId) {
                return $incident;
            }

            $detail = AccountDetailVW::where('id', $assigneeId)->first();
            $assigneeName = $detail ? $detail->fullname : 'Assigned Officer';

            $incident->update([
                'idacct_assignee' => $assigneeId,
            ]);

            // Append action trail (AC-21)
            IncidentReportAction::create([
                'id_incident' => $incident->id,
                'action'      => "Assigned to {$assigneeName}",
                'notes'       => $params['notes'] ?? 'Assigned for investigation',
                'acted_by'    => Auth::id(),
                'acted_at'    => now(),
            ]);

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
