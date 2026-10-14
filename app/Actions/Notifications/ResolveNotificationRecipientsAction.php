<?php

namespace App\Actions\Notifications;

use App\Actions\Action;
use App\Models\Account;
use App\Models\AccountJob;

class ResolveNotificationRecipientsAction extends Action
{
    /**
     * Resolve target account IDs based on active employment status and scoping criteria.
     *
     * @param array $criteria [
     *   'scope' => 'all'|'unit'|'accounts'|'approver_tier',
     *   'unit_id' => int,
     *   'account_ids' => array,
     *   'application' => Model,
     *   'exclude_ids' => array,
     * ]
     * @return array<int>
     */
    public static function execute(array $criteria = []): array
    {
        $scope = $criteria['scope'] ?? 'all';
        $excludeIds = array_map('intval', (array) ($criteria['exclude_ids'] ?? []));

        $recipients = [];

        switch ($scope) {
            case 'all':
                $recipients = Account::where('status', 1)
                    ->pluck('id')
                    ->map(fn($id) => (int)$id)
                    ->toArray();
                break;

            case 'unit':
                $unitId = (int) ($criteria['unit_id'] ?? 0);
                if ($unitId > 0) {
                    $accountIds = AccountJob::where('unitid', $unitId)
                        ->pluck('idacct')
                        ->map(fn($id) => (int)$id)
                        ->toArray();

                    $recipients = Account::whereIn('id', $accountIds)
                        ->where('status', 1)
                        ->pluck('id')
                        ->map(fn($id) => (int)$id)
                        ->toArray();
                }
                break;

            case 'accounts':
                $requestedIds = array_map('intval', (array) ($criteria['account_ids'] ?? []));
                if (!empty($requestedIds)) {
                    $recipients = Account::whereIn('id', $requestedIds)
                        ->where('status', 1)
                        ->pluck('id')
                        ->map(fn($id) => (int)$id)
                        ->toArray();
                }
                break;

            case 'approver_tier':
                $application = $criteria['application'] ?? null;
                if ($application) {
                    $tiers = $application->approvers;
                    if (is_string($tiers)) {
                        $tiers = json_decode($tiers, true) ?? [];
                    } elseif ($tiers instanceof \Illuminate\Support\Collection) {
                        $tiers = $tiers->toArray();
                    } elseif (!is_array($tiers)) {
                        $tiers = [];
                    }

                    $pendingTiers = [];
                    foreach ($tiers as $tier) {
                        $tier = (array) $tier;
                        if ((int) ($tier['status'] ?? 0) === 0) {
                            $pendingTiers[] = $tier;
                        }
                    }

                    if (!empty($pendingTiers)) {
                        // Find lowest order tier
                        $lowestOrder = min(array_map(fn($t) => (int)($t['order'] ?? 1), $pendingTiers));
                        $targetIds = [];

                        foreach ($pendingTiers as $tier) {
                            if ((int)($tier['order'] ?? 1) === $lowestOrder) {
                                if (!empty($tier['approver'])) {
                                    $targetIds[] = (int) $tier['approver'];
                                }
                                if (!empty($tier['sub_approver']) && is_array($tier['sub_approver'])) {
                                    foreach ($tier['sub_approver'] as $subId) {
                                        $targetIds[] = (int) $subId;
                                    }
                                }
                            }
                        }

                        if (!empty($targetIds)) {
                            $recipients = Account::whereIn('id', array_unique($targetIds))
                                ->where('status', 1)
                                ->pluck('id')
                                ->map(fn($id) => (int)$id)
                                ->toArray();
                        }
                    }
                }
                break;
        }

        if (!empty($excludeIds)) {
            $recipients = array_diff($recipients, $excludeIds);
        }

        return array_values(array_unique(array_filter($recipients)));
    }
}
