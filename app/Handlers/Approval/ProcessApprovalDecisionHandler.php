<?php

namespace App\Handlers\Approval;

use App\Actions\Shift\SyncTimesheetShiftAction;
use App\Handlers\Handler;
use App\Models\AppAdjustment;
use App\Models\AppChangeShift;
use App\Models\AppLeave;
use App\Models\AppOfficialBusinessTrip;
use App\Models\AppOvertime;
use App\Models\PayPeriod;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

/**
 * Approve or decline one HR application, the way the manager portal does: inside a transaction, on a
 * row locked while it is still pending, refusing a locked pay period or roster, acting only on the
 * lowest approval tier that has not been decided and only for that tier's approvers, and finalising
 * the application only when no tier is left.
 *
 * Used by the manager portal (ApprovalRequestController::store) and by the chat card
 * (MessagesController::updateTicketStatus), so a chat card can never be a way around those rules.
 * Failures are thrown as HttpResponseException with the portal's status codes and messages.
 */
class ProcessApprovalDecisionHandler extends Handler
{
    /** The portal's alias for each application model. */
    public const ALIASES = [
        'cs'    => AppChangeShift::class,
        'ot'    => AppOvertime::class,
        'leave' => AppLeave::class,
        'obt'   => AppOfficialBusinessTrip::class,
        'aa'    => AppAdjustment::class,
    ];

    /** The application a chat card links to, matched by its exact document number. */
    public static function findByDocnumber(?string $docnumber): ?Model
    {
        if (empty($docnumber)) {
            return null;
        }

        return AppOvertime::where('docnumber', $docnumber)->first()
            ?: AppLeave::where('app_leave.docnumber', $docnumber)->first()
            ?: AppOfficialBusinessTrip::where('docnumber', $docnumber)->first()
            ?: AppChangeShift::where('app_shift.docnumber', $docnumber)->first()
            ?: AppAdjustment::where('docnumber', $docnumber)->first();
    }

    public static function aliasFor(Model $application): ?string
    {
        $alias = array_search(get_class($application), self::ALIASES, true);

        return $alias === false ? null : $alias;
    }

    /**
     * @param  array  $params  {model_class, alias, id, user_id, status (1 approve, 2 decline), cancel_reason}
     * @return array {id, alias, status: 'success', message}
     */
    public static function execute($params = [])
    {
        $modelClass = $params['model_class'];
        $alias = $params['alias'];
        $id = $params['id'];
        $userId = $params['user_id'];
        $itemStatus = $params['status'];
        $itemCancelReason = $params['cancel_reason'] ?? '';

        return DB::transaction(function () use ($modelClass, $id, $alias, $userId, $itemStatus, $itemCancelReason) {
            // 1. Check if record exists at all (AC-23)
            $anyRecord = $modelClass::find($id);
            if (!$anyRecord) {
                throw new \Illuminate\Http\Exceptions\HttpResponseException(
                    response()->json(['message' => ucfirst($alias) . ' request not found'], 422)
                );
            }

            // 2. Concurrency / double-submit guard: must be status = 0 (AC-17)
            $record = $modelClass::where('id', $id)->where('status', 0)->lockForUpdate()->first();
            if (!$record) {
                throw new \Illuminate\Http\Exceptions\HttpResponseException(
                    response()->json(['message' => 'This request has already been processed.'], 409)
                );
            }

            // 3. Period / Roster lock check (AC-5, AC-16)
            $recordDate = $record->date ?? ($record->sdate ?? null);
            if (!empty($recordDate)) {
                if ($alias === 'cs' && !empty($record->idacct)) {
                    \App\Actions\Shift\AssertRosterUnlockedAction::execute((int) $record->idacct, (string) $recordDate);
                } else {
                    $isLocked = PayPeriod::where('period_start', '<=', $recordDate)
                        ->where('period_end', '>=', $recordDate)
                        ->where('tk_process_status', 1)
                        ->exists();

                    if ($isLocked) {
                        throw new \Illuminate\Http\Exceptions\HttpResponseException(
                            response()->json(['message' => 'Cannot submit roster changes for a locked pay period.'], 422)
                        );
                    }
                }
            }

            // 4. Decode approvers JSON array
            $approvers = $record->approvers;
            if (is_string($approvers)) {
                $approvers = json_decode($approvers, true) ?? [];
            } elseif ($approvers instanceof \Illuminate\Support\Collection) {
                $approvers = $approvers->toArray();
            } elseif (!is_array($approvers)) {
                $approvers = [];
            }

            // 5. Find lowest order where status === 0
            $firstPendingOrder = null;
            foreach ($approvers as $appr) {
                $apprStatus = is_array($appr) ? ($appr['status'] ?? 0) : ($appr->status ?? 0);
                $apprOrder = is_array($appr) ? ($appr['order'] ?? 1) : ($appr->order ?? 1);
                if ($apprStatus === 0) {
                    if ($firstPendingOrder === null || $apprOrder < $firstPendingOrder) {
                        $firstPendingOrder = $apprOrder;
                    }
                }
            }

            // 6. Ownership / authorization check (AC-10, AC-11)
            $isAuthorized = false;
            if ($firstPendingOrder !== null) {
                foreach ($approvers as $appr) {
                    $apprOrder = is_array($appr) ? ($appr['order'] ?? 1) : ($appr->order ?? 1);
                    $apprStatus = is_array($appr) ? ($appr['status'] ?? 0) : ($appr->status ?? 0);
                    if ($apprOrder === $firstPendingOrder && $apprStatus === 0) {
                        $mainApprover = is_array($appr) ? ($appr['approver'] ?? null) : ($appr->approver ?? null);
                        if ($mainApprover == $userId) {
                            $isAuthorized = true;
                            break;
                        }
                        $subApprovers = is_array($appr) ? ($appr['sub_approver'] ?? []) : ($appr->sub_approver ?? []);
                        if ($subApprovers instanceof \Illuminate\Support\Collection) {
                            $subApprovers = $subApprovers->toArray();
                        }
                        if (is_array($subApprovers) && in_array($userId, $subApprovers)) {
                            $isAuthorized = true;
                            break;
                        }
                    }
                }
            } else {
                // Fallback if approvers list is empty
                $isAuthorized = true;
            }

            if (!$isAuthorized) {
                throw new \Illuminate\Http\Exceptions\HttpResponseException(
                    response()->json(['message' => 'You are not authorized to act on this request.'], 403)
                );
            }

            // 7. Process Decision
            if ($itemStatus == 2) {
                // Decline / Disapprove at any tier (AC-12)
                $record->status = 2;
                $record->cancelby = $userId;
                $record->cancel_at = now();
                $record->cancel_reason = $itemCancelReason;
                $record->save();

                // Notify applicant of rejection (FR-06, AC-10)
                \App\Actions\Notifications\CreateNotificationAction::execute(
                    (int) $record->idacct,
                    "{$alias}.rejected",
                    'applications_approvals',
                    strtoupper($alias) . ' Request Declined',
                    "Your " . strtoupper($alias) . " application was declined. Reason: " . ($itemCancelReason ?: 'None provided'),
                    [
                        'actor_idacct' => $userId,
                        'resource_type' => $alias,
                        'resource_id' => $id,
                        'priority' => 'high',
                        'data' => [
                            'alias' => $alias,
                            'id' => $id,
                            'reason' => $itemCancelReason,
                        ],
                    ]
                );
            } else {
                // Approve current order level (AC-7, AC-9)
                if ($firstPendingOrder !== null) {
                    foreach ($approvers as &$appr) {
                        $apprOrder = is_array($appr) ? ($appr['order'] ?? 1) : ($appr->order ?? 1);
                        $apprStatus = is_array($appr) ? ($appr['status'] ?? 0) : ($appr->status ?? 0);
                        if ($apprOrder === $firstPendingOrder && $apprStatus === 0) {
                            if (is_array($appr)) {
                                $appr['status'] = 1;
                            } else {
                                $appr->status = 1;
                            }
                        }
                    }
                    unset($appr);
                }

                // Check if any pending orders remain
                $hasRemainingPending = false;
                foreach ($approvers as $appr) {
                    $apprStatus = is_array($appr) ? ($appr['status'] ?? 0) : ($appr->status ?? 0);
                    if ($apprStatus === 0) {
                        $hasRemainingPending = true;
                        break;
                    }
                }

                if ($hasRemainingPending) {
                    $record->status = 0; // Still pending next tier (AC-7)
                    // Notify next approver tier (FR-06)
                    $nextApproverIds = \App\Actions\Notifications\ResolveNotificationRecipientsAction::execute([
                        'scope' => 'approver_tier',
                        'application' => $record,
                    ]);
                    foreach ($nextApproverIds as $nextApproverId) {
                        \App\Actions\Notifications\CreateNotificationAction::execute(
                            (int) $nextApproverId,
                            'approval.pending',
                            'applications_approvals',
                            'Pending Approval Request',
                            "A pending " . strtoupper($alias) . " application requires your review.",
                            [
                                'actor_idacct' => $record->idacct,
                                'resource_type' => $alias,
                                'resource_id' => $id,
                                'priority' => 'high',
                                'is_actionable' => true,
                            ]
                        );
                    }
                } else {
                    $record->status = 1; // Fully approved (AC-9)
                    $record->date_approve = now();

                    // Sync Timesheet if change shift alias (AC-9)
                    if ($alias === 'cs') {
                        SyncTimesheetShiftAction::execute($record->idacct, $record->date, $record->newshiftid);
                    }

                    // Notify applicant of full approval (FR-06, AC-09)
                    \App\Actions\Notifications\CreateNotificationAction::execute(
                        (int) $record->idacct,
                        "{$alias}.approved",
                        'applications_approvals',
                        strtoupper($alias) . ' Request Approved',
                        "Your " . strtoupper($alias) . " application has been approved.",
                        [
                            'actor_idacct' => $userId,
                            'resource_type' => $alias,
                            'resource_id' => $id,
                            'priority' => 'normal',
                            'data' => [
                                'alias' => $alias,
                                'id' => $id,
                            ],
                        ]
                    );
                }

                $record->approvers = json_encode($approvers);
                $record->save();
            }

            return [
                'id' => $id,
                'alias' => $alias,
                'status' => 'success',
                'message' => ucfirst($alias) . ' request updated successfully'
            ];
        });
    }
}
