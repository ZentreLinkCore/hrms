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

        // 2. Persist or Update notification record safely with concurrency protection
        if (!\Illuminate\Support\Facades\Schema::hasTable('notifications')) {
            return null;
        }

        $dedupKey = $options['dedup_key'] ?? null;
        $updateExisting = !empty($options['update_existing']);

        // Check for legacy dedup key if format is thread_{recipient}_{root}_message.reply
        $legacyKey = null;
        if (!empty($dedupKey) && preg_match('/^thread_(\d+)_(\d+)_message\.reply$/', $dedupKey, $matches)) {
            $recip = $matches[1];
            $thId = $matches[2];
            $legacyKey = "msg_thread_{$thId}_{$recip}";
        }

        $notification = DB::transaction(function () use (
            $idacct,
            $type,
            $category,
            $title,
            $body,
            $options,
            $dedupKey,
            $legacyKey,
            $updateExisting
        ) {
            $existing = null;
            if (!empty($dedupKey)) {
                $existing = Notification::where('idacct', $idacct)
                    ->where('status', 1)
                    ->where(function ($q) use ($dedupKey, $legacyKey) {
                        $q->where('dedup_key', $dedupKey);
                        if ($legacyKey) {
                            $q->orWhere('dedup_key', $legacyKey);
                        }
                    })
                    ->lockForUpdate()
                    ->first();
            }

            if ($existing) {
                if ($updateExisting) {
                    $wasUnread = is_null($existing->read_at);
                    $existingData = is_array($existing->data) ? $existing->data : [];
                    $incomingData = is_array($options['data'] ?? null) ? $options['data'] : [];

                    // Calculate unread reply count for this thread
                    if ($wasUnread) {
                        $prevUnread = (int) ($existingData['unread_replies_count'] ?? 1);
                        $unreadRepliesCount = $prevUnread + 1;
                    } else {
                        // Previous replies were read, new reply restarts unread count at 1
                        $unreadRepliesCount = 1;
                    }

                    $prevTotal = (int) ($existingData['total_replies_count'] ?? 1);
                    $totalRepliesCount = $prevTotal + 1;

                    $mergedData = array_merge($existingData, $incomingData, [
                        'unread_replies_count' => $unreadRepliesCount,
                        'total_replies_count' => $totalRepliesCount,
                        'latest_reply_at' => now()->toIso8601String(),
                    ]);

                    $existing->title = $title;
                    $existing->body = $body;
                    $existing->dedup_key = $dedupKey; // normalize to canonical format
                    if (isset($options['priority'])) {
                        $existing->priority = $options['priority'];
                    }
                    if (array_key_exists('actor_idacct', $options)) {
                        $existing->actor_idacct = $options['actor_idacct'];
                    }
                    if (array_key_exists('is_actionable', $options)) {
                        $existing->is_actionable = (bool) $options['is_actionable'];
                    }
                    $existing->data = $mergedData;
                    // Re-mark as unread
                    $existing->read_at = null;
                    // Bump timestamps so it sorts to the top of newest lists based on latest activity
                    $existing->created_at = now();
                    $existing->updated_at = now();
                    $existing->save();

                    return $existing;
                }

                // If not updating existing, deduplication drops duplicate
                return null;
            }

            // Create new notification record
            $priority = $options['priority'] ?? 'normal';
            $actorId = $options['actor_idacct'] ?? null;
            $resourceType = $options['resource_type'] ?? null;
            $resourceId = $options['resource_id'] ?? null;
            $incomingData = is_array($options['data'] ?? null) ? $options['data'] : [];

            if ($updateExisting) {
                // Initialize thread reply tracking
                $incomingData['unread_replies_count'] = (int) ($incomingData['unread_replies_count'] ?? 1);
                $incomingData['total_replies_count'] = (int) ($incomingData['total_replies_count'] ?? 1);
                $incomingData['latest_reply_at'] = now()->toIso8601String();
            }

            $isActionable = (bool) ($options['is_actionable'] ?? false);
            $actionState = $options['action_state'] ?? ($isActionable ? 'pending' : null);

            return Notification::create([
                'idacct' => $idacct,
                'type' => $type,
                'category' => $category,
                'title' => $title,
                'body' => $body,
                'priority' => $priority,
                'actor_idacct' => $actorId,
                'resource_type' => $resourceType,
                'resource_id' => $resourceId,
                'data' => !empty($incomingData) ? $incomingData : null,
                'dedup_key' => $dedupKey,
                'is_actionable' => $isActionable,
                'action_state' => $actionState,
                'status' => 1,
            ]);
        });

        if (!$notification) {
            return null;
        }

        // Broadcast after commit
        $shouldBroadcast = $options['broadcast'] ?? true;
        if ($shouldBroadcast) {
            $actorData = $options['actor_data'] ?? null;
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
