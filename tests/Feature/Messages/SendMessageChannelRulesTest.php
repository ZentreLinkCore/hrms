<?php

namespace Tests\Feature\Messages;

use App\Models\Message;
use PHPUnit\Framework\Attributes\Test;

/**
 * Who may post where is decided by the conversation's own flags (`is_system`, `type`), never by its
 * name: any employee can create a channel called "General" or "Company Announcements".
 */
class SendMessageChannelRulesTest extends MessagesFeatureTestCase
{
    private function sendText($sender, $conversation, string $text = 'hello')
    {
        return $this->actingAs($sender, 'sanctum')->postJson(
            "/api/employee/messages/conversations/{$conversation->id}/messages",
            ['text' => $text]
        );
    }

    #[Test]
    public function a_user_made_channel_named_general_still_requires_joining_before_posting(): void
    {
        $owner = $this->makeAccount();
        $outsider = $this->makeAccount();
        $channel = $this->makeConversation(
            ['type' => 'channel', 'is_private' => false, 'is_system' => false, 'requires_approval' => true, 'name' => 'General'],
            [$owner->id]
        );

        $this->sendText($outsider, $channel)
            ->assertStatus(403)
            ->assertJson(['success' => false, 'message' => 'You must join this channel before sending messages.']);

        $this->assertSame(0, $this->memberRowCount($channel, $outsider), 'posting must not turn a non-member into a member');
        $this->assertSame(0, Message::where('conversation_id', $channel->id)->count());
    }

    #[Test]
    public function the_system_general_channel_still_accepts_posts_from_an_active_non_member(): void
    {
        $someone = $this->makeAccount();
        $general = $this->makeConversation(['type' => 'channel', 'is_private' => false, 'is_system' => true, 'name' => 'General']);

        $this->sendText($someone, $general, 'hi everyone')->assertOk()->assertJson(['success' => true]);

        $this->assertSame(1, Message::where('conversation_id', $general->id)->count());
    }

    #[Test]
    public function a_regular_channel_named_company_announcements_is_not_broadcast_only(): void
    {
        $member = $this->makeAccount(['role_access' => 3]);
        $channel = $this->makeConversation(
            ['type' => 'channel', 'is_private' => false, 'is_system' => false, 'name' => 'Company Announcements'],
            [$member->id]
        );

        $this->sendText($member, $channel, 'a normal chat')->assertOk()->assertJson(['success' => true]);
    }

    #[Test]
    public function a_real_announcement_channel_is_still_broadcast_only_for_non_admins(): void
    {
        $creator = $this->makeAccount(['role_access' => 3]);
        $employee = $this->makeAccount(['role_access' => 3]);
        $admin = $this->makeAccount(['role_access' => 1]);
        $announcements = $this->makeConversation(
            ['type' => 'announcement', 'name' => 'Company Announcements', 'created_by' => $creator->id],
            [$creator->id, $employee->id]
        );

        $this->sendText($employee, $announcements)->assertStatus(403);
        $this->sendText($admin, $announcements, 'policy update')->assertOk();
        $this->sendText($creator, $announcements, 'from its creator')->assertOk();
    }
}
