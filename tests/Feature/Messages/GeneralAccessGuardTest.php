<?php

namespace Tests\Feature\Messages;

use App\Actions\Messages\GeneralAccessAction;
use PHPUnit\Framework\Attributes\Test;

class GeneralAccessGuardTest extends MessagesFeatureTestCase
{
    private function readUrl($conversation): string
    {
        return "/api/employee/messages/conversations/{$conversation->id}/read";
    }

    #[Test]
    public function only_an_active_account_passes_the_system_channel_check(): void
    {
        $general = $this->makeConversation(['name' => 'General', 'is_system' => true]);

        $this->assertTrue(GeneralAccessAction::check($general, $this->makeAccount(['status' => 1])));
        $this->assertFalse(GeneralAccessAction::check($general, $this->makeAccount(['status' => 2])));
        $this->assertFalse(GeneralAccessAction::check($general, $this->makeAccount(['status' => 3])));
        $this->assertFalse(GeneralAccessAction::check($general, $this->makeAccount(['status' => 0])));
    }

    #[Test]
    public function a_non_system_channel_never_blocks_on_account_status(): void
    {
        $channel = $this->makeConversation(['name' => 'Ops', 'is_system' => false]);

        $this->assertTrue(GeneralAccessAction::check($channel, $this->makeAccount(['status' => 2])));
        $this->assertNull(GeneralAccessAction::guard($channel, $this->makeAccount(['status' => 3])));
    }

    #[Test]
    public function guard_answers_403_with_the_account_inactive_code_for_an_inactive_account(): void
    {
        $general = $this->makeConversation(['name' => 'General', 'is_system' => true]);

        $this->assertNull(GeneralAccessAction::guard($general, $this->makeAccount(['status' => 1])));

        $denied = GeneralAccessAction::guard($general, $this->makeAccount(['status' => 2]));

        $this->assertSame(403, $denied->getStatusCode());
        $this->assertSame([
            'success' => false,
            'message' => 'Your account is inactive. Please contact HR to restore access.',
            'code'    => 'ACCOUNT_INACTIVE',
        ], $denied->getData(true));
    }

    #[Test]
    public function an_inactive_account_is_refused_on_general_and_no_member_row_is_created(): void
    {
        $general = $this->makeConversation(['name' => 'General', 'is_system' => true]);
        $sender = $this->makeAccount();
        $this->makeMessage($general, $sender);
        $inactive = $this->makeAccount(['status' => 2]);

        $response = $this->actingAs($inactive, 'sanctum')->postJson($this->readUrl($general));

        $response->assertStatus(403)->assertJson([
            'success' => false,
            'code'    => 'ACCOUNT_INACTIVE',
        ]);
        $this->assertSame(0, $this->memberRowCount($general, $inactive));

        $this->actingAs($inactive, 'sanctum')->getJson("/api/employee/messages/conversations/{$general->id}/messages")
            ->assertStatus(403)
            ->assertJson(['code' => 'ACCOUNT_INACTIVE']);
    }

    #[Test]
    public function an_active_account_reading_general_gets_a_member_row_at_the_read_message(): void
    {
        $general = $this->makeConversation(['name' => 'General', 'is_system' => true]);
        $sender = $this->makeAccount();
        $message = $this->makeMessage($general, $sender);
        $active = $this->makeAccount(['status' => 1]);

        $response = $this->actingAs($active, 'sanctum')->postJson($this->readUrl($general), ['message_id' => $message->id]);

        $response->assertOk()->assertJson(['success' => true, 'last_read_id' => $message->id]);
        $this->assertSame(1, $this->memberRowCount($general, $active));
        $this->assertSame($message->id, $this->lastReadOf($general, $active));
    }
}
