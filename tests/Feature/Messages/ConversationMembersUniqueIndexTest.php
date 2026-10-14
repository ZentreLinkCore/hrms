<?php

namespace Tests\Feature\Messages;

use App\Actions\Messages\UpsertConversationMemberAction;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Database\QueryException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Schema;
use PHPUnit\Framework\Attributes\Test;

/**
 * conversation_members is unique on (conversation_id, account_id): two reads at once (a second device,
 * a reconnect) can no longer leave two rows for the same account. The migration never deletes existing
 * duplicates: it stops and says how many pairs need a decision, so no read position is lost silently.
 */
class ConversationMembersUniqueIndexTest extends MessagesFeatureTestCase
{
    private const MIGRATION = 'database/migrations/alters/messages/2026_10_13_000001_add_unique_member_index_to_conversation_members_table.php';
    private const INDEX = 'uq_conversation_members_conv_account';

    /**
     * One test drops and recreates the index. DDL commits implicitly in MySQL, so the usual per-test
     * transaction cannot wrap it; every test removes the rows it created instead.
     */
    public function beginDatabaseTransaction()
    {
    }

    private function index(): ?array
    {
        foreach (Schema::getIndexes('conversation_members') as $index) {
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

    /** @return array{0: int, 1: int} [account id, conversation id], with no member row yet */
    private function seedConversation(): array
    {
        $account = $this->makeAccount();
        $conversation = $this->makeConversation(['type' => 'channel', 'is_private' => false]);

        return [$account->id, $conversation->id];
    }

    private function memberRow(int $conversationId, int $accountId): array
    {
        return [
            'conversation_id' => $conversationId,
            'account_id'      => $accountId,
            'created_at'      => now(),
            'updated_at'      => now(),
        ];
    }

    private function rowCount(int $conversationId, int $accountId): int
    {
        return DB::table('conversation_members')
            ->where('conversation_id', $conversationId)
            ->where('account_id', $accountId)
            ->count();
    }

    private function cleanUp(array $accountIds, int $conversationId): void
    {
        DB::table('conversation_members')->where('conversation_id', $conversationId)->delete();
        DB::table('messages')->where('conversation_id', $conversationId)->delete();
        DB::table('conversations')->where('id', $conversationId)->delete();
        DB::table('accounts')->whereIn('id', $accountIds)->delete();

        // Leave the schema as the other tests expect it, whatever happened above.
        if ($this->index() === null) {
            $this->migration()->up();
        }
    }

    #[Test]
    public function a_migrated_database_has_the_unique_member_index(): void
    {
        $index = $this->index();

        $this->assertNotNull($index, 'the unique index exists after the migrations ran');
        $this->assertTrue($index['unique']);
        $this->assertSame(['conversation_id', 'account_id'], $index['columns']);
    }

    #[Test]
    public function a_raw_second_member_row_is_rejected_by_the_database(): void
    {
        [$accountId, $conversationId] = $this->seedConversation();

        try {
            DB::table('conversation_members')->insert($this->memberRow($conversationId, $accountId));

            try {
                DB::table('conversation_members')->insert($this->memberRow($conversationId, $accountId));
                $this->fail('a duplicate (conversation, account) row was accepted');
            } catch (UniqueConstraintViolationException $e) {
                $this->assertSame(1062, (int) $e->errorInfo[1]);
                $this->assertTrue(UpsertConversationMemberAction::isDuplicateKey($e));
            }

            $this->assertSame(1, $this->rowCount($conversationId, $accountId));
        } finally {
            $this->cleanUp([$accountId], $conversationId);
        }
    }

    #[Test]
    public function the_migration_stops_and_counts_when_duplicates_exist_then_creates_the_index_once_they_are_resolved(): void
    {
        [$accountId, $conversationId] = $this->seedConversation();
        $other = $this->makeAccount();
        $third = $this->makeAccount();
        $migration = $this->migration();

        try {
            $migration->down();
            $this->assertNull($this->index(), 'down() drops the index');

            // Two pairs hold duplicates (two rows, three rows); the third pair is fine.
            foreach ([$accountId, $accountId, $other->id, $other->id, $other->id, $third->id] as $member) {
                DB::table('conversation_members')->insert($this->memberRow($conversationId, $member));
            }

            try {
                $migration->up();
                $this->fail('the migration ran over duplicate member rows');
            } catch (\RuntimeException $e) {
                $this->assertStringContainsString('2 duplicate', $e->getMessage());
                $this->assertStringContainsString('conversation_members', $e->getMessage());
            }
            $this->assertNull($this->index(), 'no index was created');
            $this->assertSame(6, DB::table('conversation_members')->where('conversation_id', $conversationId)->count(), 'no row was deleted');

            // Once the duplicates are resolved by hand, the same migration goes through.
            foreach ([$accountId, $other->id] as $member) {
                $keep = DB::table('conversation_members')->where('conversation_id', $conversationId)->where('account_id', $member)->min('id');
                DB::table('conversation_members')
                    ->where('conversation_id', $conversationId)->where('account_id', $member)->where('id', '!=', $keep)->delete();
            }
            $migration->up();

            $index = $this->index();
            $this->assertNotNull($index);
            $this->assertTrue($index['unique']);
            $this->assertSame(['conversation_id', 'account_id'], $index['columns']);

            // Running it again with the index in place does nothing.
            $migration->up();
            $this->assertNotNull($this->index());
        } finally {
            $this->cleanUp([$accountId, $other->id, $third->id], $conversationId);
        }
    }

    #[Test]
    public function adding_a_member_who_is_already_one_is_a_no_op_even_inside_a_transaction(): void
    {
        [$accountId, $conversationId] = $this->seedConversation();

        try {
            DB::transaction(function () use ($accountId, $conversationId) {
                UpsertConversationMemberAction::insertRow($this->memberRow($conversationId, $accountId));
                UpsertConversationMemberAction::insertRow($this->memberRow($conversationId, $accountId));
            });

            $this->assertSame(1, $this->rowCount($conversationId, $accountId));
        } finally {
            $this->cleanUp([$accountId], $conversationId);
        }
    }

    #[Test]
    public function inserting_a_member_row_rethrows_every_database_error_but_a_duplicate_key(): void
    {
        [$accountId, $conversationId] = $this->seedConversation();

        try {
            $this->expectException(QueryException::class);

            UpsertConversationMemberAction::insertRow($this->memberRow($conversationId, $accountId) + ['no_such_column' => 1]);
        } finally {
            $this->cleanUp([$accountId], $conversationId);
        }
    }

    #[Test]
    public function a_first_read_that_loses_the_race_keeps_one_row_and_moves_its_position(): void
    {
        [$accountId, $conversationId] = $this->seedConversation();
        $sender = $this->makeAccount();

        try {
            $conversation = \App\Models\Conversation::findOrFail($conversationId);
            $first = $this->makeMessage($conversation, $sender, 'first')->id;
            $second = $this->makeMessage($conversation, $sender, 'second')->id;

            // The other request wins the race: its row appears right after this one found none.
            $raced = false;
            Event::listen(QueryExecuted::class, function ($query) use (&$raced, $accountId, $conversationId, $first) {
                if ($raced || !str_starts_with(strtolower($query->sql), 'select exists')) {
                    return;
                }
                $raced = true;
                DB::table('conversation_members')->insert($this->memberRow($conversationId, $accountId) + ['last_read_message_id' => $first]);
            });

            UpsertConversationMemberAction::readPosition($conversationId, $accountId, $second);

            $this->assertTrue($raced, 'the competing insert ran between the check and the insert');
            $this->assertSame(1, $this->rowCount($conversationId, $accountId));
            $this->assertSame(
                $second,
                (int) DB::table('conversation_members')->where('conversation_id', $conversationId)->where('account_id', $accountId)->value('last_read_message_id')
            );
        } finally {
            $this->cleanUp([$accountId, $sender->id], $conversationId);
        }
    }
}
