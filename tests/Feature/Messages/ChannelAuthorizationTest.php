<?php

namespace Tests\Feature\Messages;

use App\Models\Account;
use App\Models\Conversation;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\Test;

/**
 * Code review finding #6: the realtime channel rule (routes/channels.php) only asked
 * Conversation::isVisibleTo, while the REST endpoints also refuse an inactive account on a system channel
 * (GeneralAccessAction). A deactivated employee holding a token could subscribe to
 * `private-conversation.{General}` and receive every message live.
 */
class ChannelAuthorizationTest extends MessagesFeatureTestCase
{
    private const SOCKET_ID = '1234.5678';

    /** Ask the real broadcasting auth endpoint (the one the clients call) to authorize a subscription. */
    private function subscribe(Account $user, Conversation $conversation)
    {
        return $this->actingAs($user, 'sanctum')->postJson('/api/broadcasting/auth/pusher', [
            'socket_id'    => self::SOCKET_ID,
            'channel_name' => "private-conversation.{$conversation->id}",
        ]);
    }

    /** The registered `conversation.{conversationId}` rule, called directly. */
    private function channelRule(): callable
    {
        $rules = Broadcast::connection('pusher')->getChannels();
        $this->assertTrue($rules->has('conversation.{conversationId}'), 'the conversation channel rule is registered');

        return $rules->get('conversation.{conversationId}');
    }

    private function generalChannel(): Conversation
    {
        return $this->makeConversation(['name' => 'General', 'type' => 'channel', 'is_system' => true]);
    }

    #[Test]
    public function test_finding_6_an_inactive_account_is_denied_the_general_channel_feed(): void
    {
        $general = $this->generalChannel();
        $sender = $this->makeAccount();
        $this->makeMessage($general, $sender);

        foreach ([2, 3, 0] as $inactiveStatus) {
            $inactive = $this->makeAccount(['status' => $inactiveStatus]);

            // REST already refuses this account...
            $this->actingAs($inactive, 'sanctum')
                ->getJson("/api/employee/messages/conversations/{$general->id}/messages")
                ->assertStatus(403)
                ->assertJson(['code' => 'ACCOUNT_INACTIVE']);

            // ...so the live feed must too (it used to answer 200 with a signed `auth` token).
            $response = $this->subscribe($inactive, $general);
            $response->assertStatus(403);
            $this->assertArrayNotHasKey('auth', (array) $response->json(), "status {$inactiveStatus} must not receive a channel signature");
        }
    }

    #[Test]
    public function test_finding_6_an_active_account_is_allowed_the_general_channel_feed(): void
    {
        $general = $this->generalChannel();
        $active = $this->makeAccount(['status' => 1]);

        $response = $this->subscribe($active, $general);

        $response->assertOk();
        $this->assertArrayHasKey('auth', $response->json());
        // Signed with the credentials the base class pins, whatever the environment holds.
        $this->assertMatchesRegularExpression('/^test-key:[0-9a-f]{64}$/', $response->json('auth'));
    }

    #[Test]
    public function test_finding_6_the_channel_rule_itself_refuses_inactive_and_returns_the_member_payload_for_active(): void
    {
        $general = $this->generalChannel();
        $rule = $this->channelRule();

        $active = $this->makeAccount(['status' => 1]);
        $inactive = $this->makeAccount(['status' => 2]);

        // Both pass Conversation::isVisibleTo (General is a public channel) - only the inactive guard tells them apart.
        $this->assertTrue(Conversation::isVisibleTo($general->id, $inactive));
        $this->assertTrue(Conversation::isVisibleTo($general->id, $active));

        $this->assertFalse($rule($inactive, $general->id));
        $this->assertSame(
            ['id' => $active->id, 'name' => $active->fname . ' ' . $active->lname],
            $rule($active, $general->id)
        );
    }

    #[Test]
    public function test_finding_6_a_member_row_from_before_the_deactivation_does_not_reopen_general(): void
    {
        $general = $this->makeConversation(['name' => 'General', 'type' => 'channel', 'is_system' => true]);
        $leaver = $this->makeAccount(['status' => 1]);
        DB::table('conversation_members')->insert([
            'conversation_id' => $general->id,
            'account_id'      => $leaver->id,
            'created_at'      => now(),
            'updated_at'      => now(),
        ]);
        $this->subscribe($leaver, $general)->assertOk();

        $leaver->forceFill(['status' => 3])->save();

        $this->subscribe($leaver->fresh(), $general)->assertStatus(403);
    }

    #[Test]
    public function test_finding_6_a_non_system_channel_still_follows_the_visibility_rule_only(): void
    {
        $member = $this->makeAccount();
        $outsider = $this->makeAccount();
        $private = $this->makeConversation(['name' => 'Execs', 'type' => 'channel', 'is_private' => true], [$member->id]);
        $public = $this->makeConversation(['name' => 'Town Square', 'type' => 'channel', 'is_private' => false]);

        $this->subscribe($member, $private)->assertOk();
        $this->subscribe($outsider, $private)->assertStatus(403);
        $this->subscribe($outsider, $public)->assertOk();
    }
}
