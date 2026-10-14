<?php

namespace Tests\Feature\Notification;

use App\Models\Account;
use Tests\TestCase;

class NotificationsControllerTest extends TestCase
{
    /**
     * Helper to create a dummy account for auth.
     */
    protected function getTestUser(): Account
    {
        $user = Account::where('status', 1)->first();
        if (!$user) {
            $user = new Account([
                'id' => 1,
                'empid' => 'EMP-TEST',
                'fname' => 'Test',
                'lname' => 'User',
                'status' => 1,
            ]);
        }
        return $user;
    }

    /**
     * Test unauthenticated access returns 401.
     */
    public function test_unauthenticated_request_is_rejected(): void
    {
        $response = $this->getJson('/api/notifications');
        $response->assertStatus(401);
    }

    /**
     * Test list pagination endpoint.
     */
    public function test_list_pagination(): void
    {
        $user = $this->getTestUser();
        $response = $this->actingAs($user, 'sanctum')->getJson('/api/notifications?page=1&per_page=10');

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'data',
            'current_page',
            'last_page',
            'per_page',
            'total',
        ]);
    }

    /**
     * Test notification count endpoint.
     */
    public function test_notification_count(): void
    {
        $user = $this->getTestUser();
        $response = $this->actingAs($user, 'sanctum')->getJson('/api/notifications/count');

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'total_unread',
            'by_category',
        ]);
    }

    /**
     * Test get notification settings.
     */
    public function test_get_settings(): void
    {
        $user = $this->getTestUser();
        $response = $this->actingAs($user, 'sanctum')->getJson('/api/notifications/settings');

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'settings',
            'preferences',
        ]);
    }

    /**
     * Test mandatory category rejection (AC-08).
     */
    public function test_mandatory_category_cannot_be_disabled(): void
    {
        $user = $this->getTestUser();
        $response = $this->actingAs($user, 'sanctum')->putJson('/api/notifications/preferences/hr_lifecycle', [
            'channel_in_app' => false,
        ]);

        $response->assertStatus(422);
        $response->assertJson([
            'message' => 'This notification category is mandatory for compliance and cannot be disabled.',
        ]);
    }

    /**
     * Test valid preference update.
     */
    public function test_update_valid_preference(): void
    {
        $user = $this->getTestUser();
        $response = $this->actingAs($user, 'sanctum')->putJson('/api/notifications/preferences/attendance', [
            'channel_in_app' => false,
            'channel_push' => false,
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'category' => 'attendance',
            'channel_in_app' => false,
        ]);
    }

    /**
     * Test update global settings.
     */
    public function test_update_dnd_settings(): void
    {
        $user = $this->getTestUser();
        $response = $this->actingAs($user, 'sanctum')->putJson('/api/notifications/settings', [
            'dnd_enabled' => true,
            'dnd_start_time' => '22:00:00',
            'dnd_end_time' => '07:00:00',
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'settings',
            'preferences',
        ]);
    }

    /**
     * Test mark all notifications as read.
     */
    public function test_mark_all_read(): void
    {
        $user = $this->getTestUser();
        $response = $this->actingAs($user, 'sanctum')->postJson('/api/notifications/read-all', [
            'category' => 'attendance',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
        ]);
    }
}
