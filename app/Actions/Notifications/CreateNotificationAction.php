<?php

namespace App\Actions\Notifications;

use App\Actions\Action;
use App\Models\Notification;
use App\Models\NotificationPreference;
use Illuminate\Support\Facades\DB;

class CreateNotificationAction extends Action
{
    /**
     * Create and safely broadcast a single notification record.
     *
     * @param int $idacct Recipient account id
     * @param string $type Stable event type (e.g. payroll.payslip_released)
     * @param string $category Functional category
     * @param string $title Headline
     * @param string $body Preview text
     * @param array $options Optional metadata, actor, resource, dedup_key, etc.
     * @return Notification|null
     */
    public static function execute(
        int $idacct,
        string $type,
        string $category,
        string $title,
        string $body,
        array $options = []
    ): ?Notification {
        // 1. Check user delivery preferences for in-app channel
        $isMandatory = ($options['is_mandatory'] ?? false) || self::isCategoryMandatory($category, $type);
        if (!$isMandatory && \Illuminate\Support\Facades\Schema::hasTable('notification_preferences')) {
            $pref = NotificationPreference::where('idacct', $idacct)
                ->where('category', $category)
                ->where('status', 1)
                ->first();

            if ($pref && !$pref->channel_in_app && !$pref->is_mandatory) {
                // In-app channel muted by user
                return null;
            }
        }

        // 2. Check deduplication key within active records
        $dedupKey = $options['dedup_key'] ?? null;
        if (!empty($dedupKey) && \Illuminate\Support\Facades\Schema::hasTable('notifications')) {
            $existing = Notification::where('dedup_key', $dedupKey)
                ->where('status', 1)
                ->first();

            if ($existing) {
                return null;
            }
        }

        // 3. Persist notification record
        if (!\Illuminate\Support\Facades\Schema::hasTable('notifications')) {
            return null;
        }
        $priority = $options['priority'] ?? 'normal';
        $actorId = $options['actor_idacct'] ?? null;
        $resourceType = $options['resource_type'] ?? null;
        $resourceId = $options['resource_id'] ?? null;
        $data = $options['data'] ?? null;
        $isActionable = (bool) ($options['is_actionable'] ?? false);
        $actionState = $options['action_state'] ?? ($isActionable ? 'pending' : null);

        $notification = Notification::create([
            'idacct' => $idacct,
            'type' => $type,
            'category' => $category,
            'title' => $title,
            'body' => $body,
            'priority' => $priority,
            'actor_idacct' => $actorId,
            'resource_type' => $resourceType,
            'resource_id' => $resourceId,
            'data' => $data,
            'dedup_key' => $dedupKey,
            'is_actionable' => $isActionable,
            'action_state' => $actionState,
            'status' => 1,
        ]);

        // 4. Persist-before-broadcast: broadcast after transaction commits
        $shouldBroadcast = $options['broadcast'] ?? true;
        if ($shouldBroadcast) {
            $actorData = $options['actor_data'] ?? null;

            // Use DB::afterCommit to guarantee MySQL has committed before socket message arrives
            DB::afterCommit(function () use ($notification, $idacct, $actorData) {
                $unreadCount = Notification::where('idacct', $idacct)
                    ->active()
                    ->unread()
                    ->count();

                BroadcastNotificationAction::execute($notification, $unreadCount, $actorData);
            });
        }

        return $notification;
    }

    /**
     * Determine if a category or event type is statutory/mandatory for compliance.
     */
    protected static function isCategoryMandatory(string $category, string $type): bool
    {
        if ($category === 'hr_lifecycle' && str_contains($type, 'disciplinary')) {
            return true;
        }

        if (str_contains($type, 'nte') || str_contains($type, 'incident_report')) {
            return true;
        }

        if ($category === 'system_alerts' && str_contains($type, 'security')) {
            return true;
        }

        return false;
    }
}
