<?php

namespace Tests\Feature\Messages;

use App\Models\Conversation;
use App\Queries\Messages\GetMessagesQuery;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use PHPUnit\Framework\Attributes\Test;

/**
 * Before the threads work, a reply (`reply_to_id` set) was an inline message of the room. The main
 * list now hides a reply unless `is_thread_broadcast` is true, and the column is created with
 * `false`: without a back-fill every reply already in the database (and in direct messages)
 * vanishes from its conversation the moment the migration runs.
 *
 * The back-fill must run only when the migration NEWLY creates the column. A later run (the column
 * already there) must not flip the thread-only replies written since.
 */
class ThreadBroadcastBackfillMigrationTest extends MessagesFeatureTestCase
{
    private const MIGRATION = 'database/migrations/alters/messages/2026_09_16_000001_add_is_thread_broadcast_to_messages_table.php';

    /**
     * The test drops and recreates a column. DDL commits implicitly in MySQL, so the per-test
     * transaction cannot wrap it; the test removes everything it created instead.
     */
    public function beginDatabaseTransaction()
    {
    }

    private function insertMessage(int $conversationId, int $senderId, string $text, ?int $replyTo = null, array $extra = []): int
    {
        return (int) DB::table('messages')->insertGetId([
            'conversation_id' => $conversationId,
            'sender_id'       => $senderId,
            'text'            => $text,
            'reply_to_id'     => $replyTo,
            'created_at'      => now(),
            'updated_at'      => now(),
        ] + $extra);
    }

    /** @return array<int, int> the ids of the messages the viewer's room list returns for the conversation */
    private function roomList(Conversation $conversation): array
    {
        $result = GetMessagesQuery::execute(['conversation_id' => $conversation->id, 'limit' => 100]);

        return array_map(fn (array $message) => (int) $message['id'], $result['messages']);
    }

    #[Test]
    public function existing_replies_stay_in_the_room_and_a_later_thread_only_reply_does_not(): void
    {
        $migration = require base_path(self::MIGRATION);

        $sender = $this->makeAccount();
        $viewer = $this->makeAccount();
        $partner = $this->makeAccount();
        $channel = $this->makeConversation(['type' => 'channel', 'is_private' => false], [$sender->id, $viewer->id]);
        $dm = $this->makeConversation(['type' => 'dm', 'name' => 'dm'], [$viewer->id, $partner->id]);
        $messageIds = [];

        try {
            // The database as master left it: the column does not exist yet.
            $migration->down();
            $this->assertFalse(Schema::hasColumn('messages', 'is_thread_broadcast'));

            $channelParent = $this->insertMessage($channel->id, $sender->id, 'channel parent');
            $channelReply = $this->insertMessage($channel->id, $sender->id, 'channel reply', $channelParent);
            $dmParent = $this->insertMessage($dm->id, $partner->id, 'dm parent');
            $dmReply = $this->insertMessage($dm->id, $viewer->id, 'dm reply', $dmParent);
            $messageIds = [$channelParent, $channelReply, $dmParent, $dmReply];

            $migration->up();

            $this->assertTrue(Schema::hasColumn('messages', 'is_thread_broadcast'));

            $flags = DB::table('messages')->whereIn('id', $messageIds)->pluck('is_thread_broadcast', 'id')->map(fn ($v) => (int) $v)->all();
            $this->assertSame(1, $flags[$channelReply], 'A legacy channel reply is flagged as shown in the room.');
            $this->assertSame(1, $flags[$dmReply], 'A legacy direct-message reply is flagged as shown in the room.');
            $this->assertSame(0, $flags[$channelParent], 'A message that is not a reply is not flagged.');
            $this->assertSame(0, $flags[$dmParent], 'A message that is not a reply is not flagged.');

            $this->actingAs($viewer, 'sanctum');
            $this->assertSame([$channelParent, $channelReply], $this->roomList($channel), 'The channel list keeps the legacy reply.');
            $this->assertSame([$dmParent, $dmReply], $this->roomList($dm), 'The direct-message list keeps the legacy reply.');

            // A reply written after the migration, as a thread-only reply (flag false).
            $threadOnly = $this->insertMessage($channel->id, $sender->id, 'thread only', $channelParent, ['is_thread_broadcast' => false]);
            $messageIds[] = $threadOnly;
            $this->assertSame([$channelParent, $channelReply], $this->roomList($channel), 'A thread-only reply stays out of the room list.');

            // Running the migration again (the column exists) must not flip it. Its index step is not
            // repeatable, so take the index away first, as a database where it was never created.
            Schema::table('messages', fn ($table) => $table->dropIndex('messages_thread_listing_index'));
            $migration->up();
            $this->assertSame(0, (int) DB::table('messages')->where('id', $threadOnly)->value('is_thread_broadcast'));
            $this->assertSame([$channelParent, $channelReply], $this->roomList($channel), 'A second run does not widen the room list.');
            $this->assertSame(1, (int) DB::table('messages')->where('id', $channelReply)->value('is_thread_broadcast'));
        } finally {
            DB::table('messages')->whereIn('id', $messageIds)->whereNotNull('reply_to_id')->delete();
            DB::table('messages')->whereIn('id', $messageIds)->delete();
            DB::table('conversation_members')->whereIn('conversation_id', [$channel->id, $dm->id])->delete();
            DB::table('conversations')->whereIn('id', [$channel->id, $dm->id])->delete();
            DB::table('accounts')->whereIn('id', [$sender->id, $viewer->id, $partner->id])->delete();

            // Leave the schema as the other tests expect it, whatever happened above.
            if (!Schema::hasColumn('messages', 'is_thread_broadcast')) {
                $migration->up();
            }
        }
    }

    #[Test]
    public function the_thread_listing_index_and_column_exist_after_the_migrations(): void
    {
        $this->assertTrue(Schema::hasColumn('messages', 'is_thread_broadcast'));

        $indexes = collect(Schema::getIndexes('messages'))->keyBy('name');
        $this->assertTrue($indexes->has('messages_thread_listing_index'));
        $this->assertSame(
            ['conversation_id', 'reply_to_id', 'is_thread_broadcast'],
            $indexes['messages_thread_listing_index']['columns']
        );
    }
}
