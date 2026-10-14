<?php

namespace Tests\Feature\Messages;

use PHPUnit\Framework\Attributes\Test;

/**
 * The two endpoints that cost a PHP worker the most (a link preview fetches remote pages, an upload
 * stores a file) allow 30 requests a minute per user.
 */
class RouteThrottleTest extends MessagesFeatureTestCase
{
    private const BASE = '/api/employee/messages';

    #[Test]
    public function the_link_preview_endpoint_answers_429_on_the_31st_request_in_a_minute(): void
    {
        $user = $this->makeAccount();

        // 'not-a-url' is refused by the query before any remote request, so the loop costs nothing.
        for ($i = 1; $i <= 30; $i++) {
            $this->actingAs($user, 'sanctum')->getJson(self::BASE . '/link-preview?url=not-a-url')
                ->assertOk()
                ->assertJson(['success' => false, 'message' => 'Invalid URL provided']);
        }

        $this->actingAs($user, 'sanctum')->getJson(self::BASE . '/link-preview?url=not-a-url')->assertStatus(429);

        // The limit is per user: someone else is not locked out by this user's requests.
        $other = $this->makeAccount();
        $this->actingAs($other, 'sanctum')->getJson(self::BASE . '/link-preview?url=not-a-url')->assertOk();
    }

    #[Test]
    public function the_upload_endpoint_answers_429_on_the_31st_request_in_a_minute(): void
    {
        $user = $this->makeAccount();

        // No file attached: the request is refused by validation, which still counts against the limit.
        for ($i = 1; $i <= 30; $i++) {
            $this->actingAs($user, 'sanctum')->postJson(self::BASE . '/upload', [])->assertStatus(422);
        }

        $this->actingAs($user, 'sanctum')->postJson(self::BASE . '/upload', [])->assertStatus(429);
    }

    #[Test]
    public function the_other_messaging_endpoints_are_not_throttled_by_the_two_limits(): void
    {
        $user = $this->makeAccount();

        for ($i = 1; $i <= 35; $i++) {
            $this->actingAs($user, 'sanctum')->getJson(self::BASE . '/unread-count')->assertOk();
        }
    }
}
