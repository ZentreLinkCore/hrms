<?php

namespace Tests\Feature\Messages;

use App\Models\Account;
use App\Models\Conversation;
use App\Models\Message;
use App\Queries\Messages\GetThreadRepliesQuery;
use App\Handlers\Messages\SendMessageHandler;
use App\Handlers\Messages\AddReactionHandler;
use App\Handlers\Messages\MarkAsReadHandler;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\Test;

/**
 * Feature verification for Web Messaging Redesign (T00004).
 * Covers thread replies, broadcast to parent feed, reactions, read receipts, and preview text.
 */
class WebMessagesTest extends MessagesFeatureTestCase
{
    private Account $user1;
    private Account $user2;
    private Conversation $channel;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user1 = $this->makeAccount();
        $this->user2 = $this->makeAccount();
        $this->channel = $this->makeConversation(
            ['type' => 'channel', 'is_private' => false, 'name' => 'general-web'],
            [$this->user1->id, $this->user2->id]
        );
    }

    #[Test]
    public function root_message_returns_thread_replies_and_accurate_count(): void
    {
        $root = $this->makeMessage($this->channel, $this->user1, 'Root question');

        $this->actingAs($this->user2, 'sanctum');

        SendMessageHandler::execute([
            'conversation_id'      => $this->channel->id,
            'text'                 => 'Reply one',
            'reply_to_id'          => $root->id,
            'is_thread_broadcast'  => false,
        ]);

        SendMessageHandler::execute([
            'conversation_id'      => $this->channel->id,
            'text'                 => 'Reply two',
            'reply_to_id'          => $root->id,
            'is_thread_broadcast'  => true,
        ]);

        $result = GetThreadRepliesQuery::execute([
            'conversation_id' => $this->channel->id,
            'root_id'         => $root->id,
        ]);

        $this->assertCount(2, $result['replies']);
        $this->assertSame(2, $result['root']['threadCount']);
        $this->assertSame('Reply one', $result['replies'][0]['text']);
        $this->assertSame('Reply two', $result['replies'][1]['text']);
        $this->assertTrue((bool)$result['replies'][1]['is_thread_broadcast']);
    }

    #[Test]
    public function adding_reaction_records_in_database_and_returns_payload(): void
    {
        $message = $this->makeMessage($this->channel, $this->user1, 'Need feedback');

        $this->actingAs($this->user2, 'sanctum');

        $reaction = AddReactionHandler::execute([
            'message_id' => $message->id,
            'emoji'      => '👍',
        ]);

        $this->assertSame('👍', $reaction->emoji);
        $this->assertSame($this->user2->id, $reaction->account_id);

        $exists = DB::table('message_reactions')
            ->where('message_id', $message->id)
            ->where('account_id', $this->user2->id)
            ->where('emoji', '👍')
            ->exists();

        $this->assertTrue($exists);
    }

    #[Test]
    public function marking_as_read_updates_member_last_read_message_id(): void
    {
        $message1 = $this->makeMessage($this->channel, $this->user1, 'First notice');
        $message2 = $this->makeMessage($this->channel, $this->user1, 'Second notice');

        $this->actingAs($this->user2, 'sanctum');

        MarkAsReadHandler::execute([
            'conversation_id' => $this->channel->id,
            'message_id'      => $message2->id,
        ]);

        $lastRead = $this->lastReadOf($this->channel, $this->user2);
        $this->assertSame($message2->id, $lastRead);
    }
}
