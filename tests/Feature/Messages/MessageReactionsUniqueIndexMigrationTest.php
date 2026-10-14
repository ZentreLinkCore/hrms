<?php

namespace Tests\Feature\Messages;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use PHPUnit\Framework\Attributes\Test;

/**
 * message_reactions is unique on (message_id, account_id, emoji): two concurrent identical toggles can no
 * longer leave two rows. The migration never deletes existing duplicates: it stops and says how many
 * groups need a decision, so no reaction is lost silently.
 */
class MessageReactionsUniqueIndexMigrationTest extends MessagesFeatureTestCase
{
    private const MIGRATION = 'database/migrations/alters/messages/2026_10_14_000001_add_unique_reaction_index_to_message_reactions_table.php';
    private const INDEX = 'uq_message_reactions_message_account_emoji';

    /**
     * These tests drop and recreate an index. DDL commits implicitly in MySQL, so the usual per-test
     * transaction cannot wrap them; each test removes the rows it created instead.
     */
    public function beginDatabaseTransaction()
    {
    }

    private function index(): ?array
    {
        foreach (Schema::getIndexes('message_reactions') as $index) {
            if ($index['name'] === self::INDEX) {
                return $index;
            }
        }

        return null;
    }

    private function migration(): object
    {
        return require base_path(self::MIGRATION);
    }

    /** One message to react on; returns [account id, message id]. */
    private function seedMessage(): array
    {
        $account = $this->makeAccount();
        $conversation = $this->makeConversation(['type' => 'channel', 'is_private' => false], [$account->id]);
        $message = $this->makeMessage($conversation, $account, 'react to me');

        return [$account->id, $message->id, $conversation->id];
    }

    private function react(int $messageId, int $accountId, string $emoji): void
    {
        DB::table('message_reactions')->insert([
            'message_id' => $messageId, 'account_id' => $accountId, 'emoji' => $emoji, 'created_at' => now(), 'updated_at' => now(),
        ]);
    }

    private function cleanUp(int $accountId, int $conversationId): void
    {
        DB::table('message_reactions')->where('account_id', $accountId)->delete();
        DB::table('messages')->where('conversation_id', $conversationId)->delete();
        DB::table('conversation_members')->where('conversation_id', $conversationId)->delete();
        DB::table('conversations')->where('id', $conversationId)->delete();
        DB::table('accounts')->where('id', $accountId)->delete();

        // Leave the schema as the other tests expect it, whatever happened above.
        if ($this->index() === null) {
            $this->migration()->up();
        }
    }

    #[Test]
    public function a_migrated_database_has_the_unique_reaction_index(): void
    {
        $index = $this->index();

        $this->assertNotNull($index, 'the unique index exists after the migrations ran');
        $this->assertTrue($index['unique']);
        $this->assertSame(['message_id', 'account_id', 'emoji'], $index['columns']);
    }

    #[Test]
    public function a_second_identical_reaction_row_is_rejected_by_the_database(): void
    {
        [$accountId, $messageId, $conversationId] = $this->seedMessage();

        try {
            $this->react($messageId, $accountId, '👍');
            $this->react($messageId, $accountId, '❤️'); // another emoji is fine

            try {
                $this->react($messageId, $accountId, '👍');
                $this->fail('a duplicate (message, account, emoji) row was accepted');
            } catch (\Illuminate\Database\QueryException $e) {
                $this->assertSame(1062, (int) $e->errorInfo[1]);
            }

            $this->assertSame(2, DB::table('message_reactions')->where('message_id', $messageId)->count());
        } finally {
            $this->cleanUp($accountId, $conversationId);
        }
    }

    #[Test]
    public function the_migration_stops_and_counts_when_duplicates_exist_then_creates_the_index_once_they_are_resolved(): void
    {
        [$accountId, $messageId, $conversationId] = $this->seedMessage();
        $migration = $this->migration();

        try {
            $migration->down();
            $this->assertNull($this->index(), 'down() drops the index');

            $this->react($messageId, $accountId, '👍');
            $this->react($messageId, $accountId, '👍');
            $this->react($messageId, $accountId, '🎉');
            $this->react($messageId, $accountId, '🎉');
            $this->react($messageId, $accountId, '🙏');

            try {
                $migration->up();
                $this->fail('the migration ran over duplicate reactions');
            } catch (\RuntimeException $e) {
                $this->assertStringContainsString('2 duplicate', $e->getMessage());
                $this->assertStringContainsString('message_reactions', $e->getMessage());
            }
            $this->assertNull($this->index(), 'no index was created');
            $this->assertSame(5, DB::table('message_reactions')->where('message_id', $messageId)->count(), 'no row was deleted');

            // Once the duplicates are resolved by hand, the same migration goes through.
            foreach (['👍', '🎉'] as $emoji) {
                $newest = DB::table('message_reactions')->where('message_id', $messageId)->where('emoji', $emoji)->max('id');
                DB::table('message_reactions')->where('id', $newest)->delete();
            }
            $migration->up();

            $index = $this->index();
            $this->assertNotNull($index);
            $this->assertTrue($index['unique']);

            // Running it again is a no-op, and down() can be repeated.
            $migration->up();
            $migration->down();
            $migration->down();
            $this->assertNull($this->index());
            $migration->up();
            $this->assertNotNull($this->index());
        } finally {
            $this->cleanUp($accountId, $conversationId);
        }
    }
}
