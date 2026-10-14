<?php

namespace App\Actions\Messages;

use App\Actions\Action;

/**
 * Whether an account may approve or decline an HR application right now.
 *
 * The same rule the manager portal applies in ApprovalRequestController::store (steps 4-6): the
 * application must still be pending (status 0), and the account must be the approver, or one of
 * the sub-approvers, of the lowest approval tier that has not been decided yet. A chat card must
 * never be a way around that rule.
 */
class IsCurrentApproverAction extends Action
{
    /**
     * @param array $params [
     *   'application' => Model  an AppLeave / AppOvertime / AppOfficialBusinessTrip / AppChangeShift / AppAdjustment,
     *   'account_id'  => int,
     * ]
     * @return bool
     */
    public static function execute($params = [])
    {
        $application = $params['application'] ?? null;
        $accountId = (int) ($params['account_id'] ?? 0);

        if (!$application || $accountId <= 0 || (int) $application->status !== 0) {
            return false;
        }

        $tiers = $application->approvers;
        if (is_string($tiers)) {
            $tiers = json_decode($tiers, true) ?? [];
        } elseif ($tiers instanceof \Illuminate\Support\Collection) {
            $tiers = $tiers->toArray();
        } elseif (!is_array($tiers)) {
            $tiers = [];
        }

        $pending = [];
        foreach ($tiers as $tier) {
            $tier = (array) $tier;
            if ((int) ($tier['status'] ?? 0) === 0) {
                $pending[] = $tier;
            }
        }

        if (!$pending) {
            return false;
        }

        $lowestOrder = min(array_map(fn ($tier) => (int) ($tier['order'] ?? 1), $pending));

        foreach ($pending as $tier) {
            if ((int) ($tier['order'] ?? 1) !== $lowestOrder) {
                continue;
            }

            if ((int) ($tier['approver'] ?? 0) === $accountId) {
                return true;
            }

            $subApprovers = $tier['sub_approver'] ?? [];
            if ($subApprovers instanceof \Illuminate\Support\Collection) {
                $subApprovers = $subApprovers->toArray();
            }
            if (is_array($subApprovers) && in_array($accountId, array_map('intval', $subApprovers), true)) {
                return true;
            }
        }

        return false;
    }
}
