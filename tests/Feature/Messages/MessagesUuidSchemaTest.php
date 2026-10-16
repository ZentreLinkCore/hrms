<?php

namespace Tests\Feature\Messages;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use PHPUnit\Framework\Attributes\Test;

/**
 * `messages.uuid` (2026_10_16_000001_add_uuid_to_messages_table): the column, its unique index, and the backfill
 * that gives every existing row a random v4 UUID.
 */
class MessagesUuidSchemaTest extends MessagesFeatureTestCase
{
    private const V4 = '/^[0-9a-f]{8}-[0-9a-f]{4}-4[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/';
    private const MIGRATION = 'database/migrations/alters/messages/2026_10_16_000001_add_uuid_to_messages_table.php';

    #[Test]
    public function the_messages_table_has_a_unique_uuid_column(): void
    {
        $this->assertTrue(Schema::hasColumn('messages', 'uuid'));

        $index = collect(Schema::getIndexes('messages'))->firstWhere('name', 'messages_uuid_unique');
        $this->assertNotNull($index);
        $this->assertTrue($index['unique']);
        $this->assertSame(['uuid'], $index['columns']);
    }

    #[Test]
    public function the_migration_gives_every_row_without_one_a_distinct_random_uuid_and_keeps_existing_ones(): void
    {
        $sender = $this->makeAccount();
        $room = $this->makeConversation([], [$sender->id]);
        $kept = $this->makeMessage($room, $sender, 'already has one');

        // Rows written outside Eloquent (older rows, raw inserts) have none
        $ids = [];
        for ($i = 0; $i < 3; $i++) {
            $ids[] = (int) DB::table('messages')->insertGetId([
                'conversation_id' => $room->id, 'sender_id' => $sender->id, 'text' => "raw {$i}",
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }
        $this->assertSame(3, DB::table('messages')->whereIn('id', $ids)->whereNull('uuid')->count());

        (require base_path(self::MIGRATION))->up();

        $filled = DB::table('messages')->whereIn('id', $ids)->pluck('uuid')->all();
        $this->assertCount(3, array_unique($filled));
        foreach ($filled as $uuid) {
            $this->assertMatchesRegularExpression(self::V4, $uuid);
        }
        $this->assertSame($kept->uuid, DB::table('messages')->where('id', $kept->id)->value('uuid'));
    }

    #[Test]
    public function two_messages_can_never_share_a_uuid(): void
    {
        $sender = $this->makeAccount();
        $room = $this->makeConversation([], [$sender->id]);
        $first = $this->makeMessage($room, $sender);

        $this->expectException(\Illuminate\Database\QueryException::class);
        DB::table('messages')->insert([
            'conversation_id' => $room->id, 'sender_id' => $sender->id, 'text' => 'copy',
            'uuid' => $first->uuid, 'created_at' => now(), 'updated_at' => now(),
        ]);
    }
}
