<?php

namespace App\Handlers\Notifications;

use App\Handlers\Handler;
use App\Models\NotificationPreference;
use App\Queries\Notifications\GetNotificationSettingsQuery;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

class UpdateNotificationPreferencesHandler extends Handler
{
    /**
     * Update per-category channel delivery preferences.
     *
     * @param array $params [
     *   'idacct' => int,
     *   'category' => string,
     *   'channel_in_app' => bool|null,
     *   'channel_push' => bool|null,
     *   'channel_email' => bool|null,
     * ]
     * @return array
     * @throws Exception|ValidationException
     */
    public static function execute($params = []): array
    {
        $idacct = (int) ($params['idacct'] ?? 0);
        $category = (string) ($params['category'] ?? '');

        if (!$idacct || empty($category)) {
            throw new Exception("Account ID and Category are required.");
        }

        // Check category validity
        $standardCategories = GetNotificationSettingsQuery::STANDARD_CATEGORIES;
        if (!array_key_exists($category, $standardCategories)) {
            throw new Exception("Invalid notification category: {$category}");
        }

        $categoryDefaults = $standardCategories[$category];
        $isMandatory = (bool) $categoryDefaults['is_mandatory'];

        // Guard: Mandatory categories cannot disable in-app channel
        if ($isMandatory && array_key_exists('channel_in_app', $params)) {
            $inAppVal = filter_var($params['channel_in_app'], FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
            if ($inAppVal === false || $params['channel_in_app'] === 0 || $params['channel_in_app'] === '0') {
                throw new Exception("This notification category is mandatory for compliance and cannot be disabled.", 422);
            }
        }

        if (!Schema::hasTable('notification_preferences')) {
            return [
                'success' => true,
                'category' => $category,
                'channel_in_app' => $isMandatory ? true : (bool) ($params['channel_in_app'] ?? $categoryDefaults['channel_in_app']),
                'channel_push' => (bool) ($params['channel_push'] ?? $categoryDefaults['channel_push']),
                'channel_email' => (bool) ($params['channel_email'] ?? $categoryDefaults['channel_email']),
                'is_mandatory' => $isMandatory,
            ];
        }

        return DB::transaction(function () use ($idacct, $category, $params, $categoryDefaults, $isMandatory) {
            $existing = NotificationPreference::where('idacct', $idacct)
                ->where('category', $category)
                ->first();

            $inApp = array_key_exists('channel_in_app', $params)
                ? (bool) $params['channel_in_app']
                : ($existing ? (bool) $existing->channel_in_app : $categoryDefaults['channel_in_app']);

            if ($isMandatory) {
                $inApp = true;
            }

            $push = array_key_exists('channel_push', $params)
                ? (bool) $params['channel_push']
                : ($existing ? (bool) $existing->channel_push : $categoryDefaults['channel_push']);

            $email = array_key_exists('channel_email', $params)
                ? (bool) $params['channel_email']
                : ($existing ? (bool) $existing->channel_email : $categoryDefaults['channel_email']);

            $preference = NotificationPreference::updateOrCreate(
                [
                    'idacct' => $idacct,
                    'category' => $category,
                ],
                [
                    'channel_in_app' => $inApp,
                    'channel_push' => $push,
                    'channel_email' => $email,
                    'is_mandatory' => $isMandatory,
                    'status' => 1,
                ]
            );

            return [
                'success' => true,
                'category' => $category,
                'channel_in_app' => (bool) $preference->channel_in_app,
                'channel_push' => (bool) $preference->channel_push,
                'channel_email' => (bool) $preference->channel_email,
                'is_mandatory' => (bool) $preference->is_mandatory,
            ];
        });
    }
}
