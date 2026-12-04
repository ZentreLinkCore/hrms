<?php

namespace App\Actions\Notifications;

use App\Actions\Action;
use App\Models\Notification;
use App\Models\NotificationPreference;
use Illuminate\Support\Facades\DB;

class CreateBatchNotificationsAction extends Action
{
    /**
     * Batch insert notifications in chunks of 100 for high-volume broadcasts.
     *
     * @param array<int> $recipients Array of account ids
     * @param string $type
     * @param string $category
     * @param string $title
     * @param string $body
     * @param array $options
     * @return int Total notifications inserted
     */
    public static function execute(
        array $recipients,
        string $type,
        string $category,
        string $title,
        string $body,
        array $options = []
    ): int {
        if (empty($recipients)) {
            return 0;
        }

        // Deduplicate recipient IDs and remove invalid non-positive IDs
        $recipients = array_values(array_unique(array_filter(array_map('intval', $recipients), fn($id) => $id > 0)));
        if (empty($recipients)) {
            return 0;
        }

        // Filter out users who have explicitly disabled in-app for this category (unless mandatory)
        $isMandatory = ($options['is_mandatory'] ?? false) || ($category === 'hr_lifecycle');
        if (!$isMandatory && \Illuminate\Support\Facades\Schema::hasTable('notification_preferences')) {
            $mutedIds = NotificationPreference::whereIn('idacct', $recipients)
                ->where('category', $category)
                ->where('channel_in_app', false)
                ->where('is_mandatory', false)
                ->where('status', 1)
                ->pluck('idacct')
                ->toArray();

            if (!empty($mutedIds)) {
                $recipients = array_values(array_diff($recipients, $mutedIds));
            }
        }

        if (empty($recipients)) {
            return 0;
        }

        if (!\Illuminate\Support\Facades\Schema::hasTable('notifications')) {
            return count($recipients);
        }

        $priority = $options['priority'] ?? 'normal';
        $actorId = $options['actor_idacct'] ?? null;
        $resourceType = $options['resource_type'] ?? null;
        $resourceId = $options['resource_id'] ?? null;
        $jsonData = !empty($options['data']) ? json_encode($options['data']) : null;
        $isActionable = (bool) ($options['is_actionable'] ?? false);
        $actionState = $options['action_state'] ?? ($isActionable ? 'pending' : null);
        $dedupPrefix = $options['dedup_prefix'] ?? null;

        $totalInserted = 0;
        $chunks = array_chunk($recipients, 100);
        $now = now();

        foreach ($chunks as $chunk) {
            $insertRows = [];
            foreach ($chunk as $idacct) {
                $dedupKey = $dedupPrefix ? "{$dedupPrefix}_{$idacct}" : null;
                $insertRows[] = [
                    'idacct' => $idacct,
                    'type' => $type,
                    'category' => $category,
                    'title' => $title,
                    'body' => $body,
                    'priority' => $priority,
                    'actor_idacct' => $actorId,
                    'resource_type' => $resourceType,
                    'resource_id' => $resourceId,
                    'data' => $jsonData,
                    'dedup_key' => $dedupKey,
                    'is_actionable' => $isActionable,
                    'action_state' => $actionState,
                    'status' => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            if (!empty($insertRows)) {
                Notification::insert($insertRows);
                $totalInserted += count($insertRows);
            }
        }

        return $totalInserted;
    }
}
