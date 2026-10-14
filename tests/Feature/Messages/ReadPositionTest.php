<?php

namespace Tests\Feature\Messages;

use App\Actions\Messages\AdvanceThreadReadAction;
use PHPUnit\Framework\Attributes\Test;

class ReadPositionTest extends MessagesFeatureTestCase
{
    private function read($user, $conversation, ?int $messageId = null)
    {
        return $this->actingAs($user, 'sanctum')->postJson(
            "/api/employee/messages/conversations/{$conversation->id}/read",
            $messageId === null ? [] : ['message_id' => $messageId]
        );
    }

    #[Test]
    public function a_conversation_read_position_never_moves_backwards(): void
    {
        $sender = $this->makeAccount();
        $reader = $this->makeAccount();
        $channel = $this->makeConversation(['type' => 'channel', 'is_private' => false], [$sender->id, $reader->id]);
        $m1 = $this->makeMessage($channel, $sender, 'one');
        $m2 = $this->makeMessage($channel, $sender, 'two');
        $m3 = $this->makeMessage($channel, $sender, 'three');

        $this->assertNull($this->lastReadOf($channel, $reader));

        // Reading up to the second message.
        $this->read($reader, $channel, $m2->id)
            ->assertOk()
            ->assertJson(['last_read_id' => $m2->id, 'remaining_unread' => 1]);
        $this->assertSame($m2->id, $this->lastReadOf($channel, $reader));

        // A late request for an older message (reconnect, second device) leaves the position alone.
        $this->read($reader, $channel, $m1->id)
            ->assertOk()
            ->assertJson(['last_read_id' => $m2->id, 'remaining_unread' => 1]);
        $this->assertSame($m2->id, $this->lastReadOf($channel, $reader));

        // Repeating the same position is a no-op.
        $this->read($reader, $channel, $m2->id)->assertOk()->assertJson(['last_read_id' => $m2->id]);
        $this->assertSame($m2->id, $this->lastReadOf($channel, $reader));

        // Moving forward still works.
        $this->read($reader, $channel, $m3->id)
            ->assertOk()
            ->assertJson(['last_read_id' => $m3->id, 'remaining_unread' => 0]);
        $this->assertSame($m3->id, $this->lastReadOf($channel, $reader));

        // Without a message id the latest message is the target, which is where the reader already is.
        $this->read($reader, $channel)->assertOk()->assertJson(['last_read_id' => $m3->id]);
        $this->assertSame($m3->id, $this->lastReadOf($channel, $reader));
    }

    #[Test]
    public function reading_never_makes_a_non_member_a_member_of_a_public_channel(): void
    {
        $sender = $this->makeAccount();
        $outsider = $this->makeAccount();
        $channel = $this->makeConversation(['type' => 'channel', 'is_private' => false], [$sender->id]);
        $this->makeMessage($channel, $sender);

        $this->read($outsider, $channel)
            ->assertOk()
            ->assertJson(['read_id' => 0, 'last_read_id' => 0, 'remaining_unread' => 0]);

        $this->assertSame(0, $this->memberRowCount($channel, $outsider));
    }

    #[Test]
    public function a_non_member_cannot_mark_a_private_channel_read(): void
    {
        $sender = $this->makeAccount();
        $outsider = $this->makeAccount(['role_access' => 3]);
        $private = $this->makeConversation(['type' => 'channel', 'is_private' => true], [$sender->id]);
        $this->makeMessage($private, $sender);

        $this->read($outsider, $private)->assertStatus(404)->assertJson(['success' => false, 'message' => 'Conversation not found']);

        $this->assertSame(0, $this->memberRowCount($private, $outsider));
    }

    #[Test]
    public function a_thread_read_position_only_advances(): void
    {
        $params = ['thread_root_id' => 40, 'account_id' => 7];

        $this->assertSame(['advanced' => true, 'last_read_id' => 10], AdvanceThreadReadAction::execute($params + ['message_id' => 10]));
        $this->assertSame(['advanced' => false, 'last_read_id' => 10], AdvanceThreadReadAction::execute($params + ['message_id' => 7]));
        $this->assertSame(['advanced' => false, 'last_read_id' => 10], AdvanceThreadReadAction::execute($params + ['message_id' => 10]));
        $this->assertSame(['advanced' => true, 'last_read_id' => 12], AdvanceThreadReadAction::execute($params + ['message_id' => 12]));
    }

    #[Test]
    public function thread_read_positions_are_kept_per_reader_and_ignore_bad_input(): void
    {
        AdvanceThreadReadAction::execute(['thread_root_id' => 40, 'account_id' => 7, 'message_id' => 12]);

        $this->assertSame(
            ['advanced' => true, 'last_read_id' => 5],
            AdvanceThreadReadAction::execute(['thread_root_id' => 40, 'account_id' => 8, 'message_id' => 5])
        );
        $this->assertSame(
            ['advanced' => false, 'last_read_id' => 0],
            AdvanceThreadReadAction::execute(['thread_root_id' => 40, 'account_id' => 7, 'message_id' => 0])
        );
    }
}
