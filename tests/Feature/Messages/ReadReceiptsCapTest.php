<?php

namespace Tests\Feature\Messages;

use App\Models\Account;
use App\Models\Conversation;
use App\Queries\Messages\GetMessagesQuery;
use App\Queries\Messages\GetThreadRepliesQuery;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\Test;

/**
 * `read_receipts` listed one entry per active member whose position was above 0 and was sent with every page,
 * including empty `since_id` polls: 1,500 readers cost 301,597 bytes (301,968 for a poll with nothing new).
 *
 * The rule now: a list holds at most MAX_READ_RECEIPTS (50) readers, those furthest along first (highest
 * position, then most recently seen), and an empty `since_id` poll carries none. The response shape is unchanged,
 * and a channel with few readers returns exactly what it returned before (AC-63).
 */
class ReadReceiptsCapTest extends MessagesFeatureTestCase
{
    private const READERS = 1500;
    private const CAP = 50;

    private Account $viewer;
    private Account $author;
    private Conversation $room;
    /** @var array<int, int> message ids, oldest first */
    private array $messageIds = [];

    protected function setUp(): void
    {
        parent::setUp();

        $this->viewer = $this->makeAccount();
        $this->author = $this->makeAccount();
        $this->room = $this->makeConversation(['type' => 'channel', 'is_private' => false, 'name' => 'busy-channel'], [$this->viewer->id, $this->author->id]);

        for ($i = 1; $i <= 60; $i++) {
            $this->messageIds[] = $this->makeMessage($this->room, $this->author, "message {$i}")->id;
        }
    }

    /** Add $count active readers; reader n is positioned on message (n % 60). Returns their account ids. */
    private function addReaders(int $count): array
    {
        $password = bcrypt('secret');
        $base = $this->nextSequence() * 100000;
        $accounts = [];
        for ($i = 0; $i < $count; $i++) {
            $accounts[] = [
                'empid' => sprintf('R%07d', $base + $i), 'fname' => 'Reader', 'lname' => "N{$i}",
                'email' => "reader{$base}_{$i}@example.test", 'password' => $password,
                'status' => 1, 'role_access' => 3, 'created_at' => now(), 'updated_at' => now(),
            ];
        }
        foreach (array_chunk($accounts, 400) as $chunk) {
            DB::table('accounts')->insert($chunk);
        }
        $ids = DB::table('accounts')->where('email', 'like', "reader{$base}_%")->orderBy('id')->pluck('id')->map(fn ($id) => (int) $id)->all();

        $members = [];
        foreach ($ids as $n => $id) {
            $members[] = [
                'conversation_id' => $this->room->id, 'account_id' => $id,
                'last_read_message_id' => $this->messageIds[$n % 60], 'created_at' => now(), 'updated_at' => now(),
            ];
        }
        foreach (array_chunk($members, 400) as $chunk) {
            DB::table('conversation_members')->insert($chunk);
        }

        return $ids;
    }

    private function list(array $params = []): array
    {
        $this->actingAs($this->viewer, 'sanctum');

        return GetMessagesQuery::execute(['conversation_id' => $this->room->id] + $params);
    }

    #[Test]
    public function a_channel_with_1500_readers_returns_a_bounded_receipt_list_furthest_readers_first(): void
    {
        $this->addReaders(self::READERS);

        $receipts = $this->list()['read_receipts'];

        $this->assertCount(self::CAP, $receipts, 'one entry per reader was returned');
        $this->assertLessThan(20000, strlen(json_encode($receipts)), 'the receipt list is not bounded in size');
        // 25 readers sit on each message: the cap keeps the two newest positions and drops the other 1,450 readers.
        $positions = array_column($receipts, 'last_read_message_id');
        $this->assertSame(25, count(array_keys($positions, $this->messageIds[59], true)));
        $this->assertSame(25, count(array_keys($positions, $this->messageIds[58], true)));
        $sorted = $positions;
        rsort($sorted);
        $this->assertSame($sorted, $positions, 'furthest readers first');
        $this->assertSame(['id', 'name', 'avatar', 'last_read_message_id', 'seen_at', 'seen_time'], array_keys($receipts[0]));
    }

    #[Test]
    public function a_since_id_poll_with_nothing_new_carries_no_receipts(): void
    {
        $this->addReaders(self::READERS);

        $poll = $this->list(['since_id' => end($this->messageIds)]);

        $this->assertSame([], $poll['messages']);
        $this->assertArrayHasKey('read_receipts', $poll, 'the key stays so clients that merge it keep working');
        $this->assertSame([], $poll['read_receipts']);
    }

    #[Test]
    public function a_since_id_poll_with_a_new_message_still_carries_the_bounded_receipts(): void
    {
        $this->addReaders(120);
        $before = end($this->messageIds);
        $fresh = $this->makeMessage($this->room, $this->author, 'something new')->id;

        $poll = $this->list(['since_id' => $before]);

        $this->assertSame([$fresh], array_column($poll['messages'], 'id'));
        $this->assertCount(self::CAP, $poll['read_receipts']);
    }

    #[Test]
    public function a_thread_receipt_list_is_bounded_too(): void
    {
        $ids = $this->addReaders(120);
        $root = $this->messageIds[0];
        foreach ($ids as $n => $id) {
            Cache::put(GetMessagesQuery::threadReadCacheKey($root, $id), $this->messageIds[$n % 60], 3600);
        }
        $this->actingAs($this->viewer, 'sanctum');

        $receipts = GetThreadRepliesQuery::execute(['conversation_id' => $this->room->id, 'root_id' => $root])['read_receipts'];

        $this->assertCount(self::CAP, $receipts);
        $this->assertSame(end($this->messageIds), $receipts[0]['last_read_message_id']);
        $this->assertNull($receipts[0]['seen_at'], 'thread positions carry no seen_at');
    }

    #[Test]
    public function a_small_channel_returns_every_reader_with_a_position_and_nobody_else(): void
    {
        $viewer = $this->viewer;
        $reader = $this->makeAccount(['fname' => 'Bea', 'lname' => 'Reader']);
        $unread = $this->makeAccount();
        $inactive = $this->makeAccount(['status' => 0]);
        foreach ([$reader, $unread, $inactive] as $account) {
            DB::table('conversation_members')->insert(['conversation_id' => $this->room->id, 'account_id' => $account->id, 'created_at' => now(), 'updated_at' => now()]);
        }
        $update = fn ($account, $position) => DB::table('conversation_members')
            ->where('conversation_id', $this->room->id)->where('account_id', $account->id)->update(['last_read_message_id' => $position]);
        $update($viewer, $this->messageIds[50]);
        $update($reader, $this->messageIds[20]);
        $update($inactive, $this->messageIds[30]);
        $update($this->author, $this->messageIds[59]);

        $receipts = $this->list()['read_receipts'];

        $byId = collect($receipts)->keyBy('id');
        $this->assertEqualsCanonicalizing([$reader->id, $this->author->id], $byId->keys()->all(), 'the viewer, an unread member and an inactive account are absent (AC-63)');
        $this->assertSame($this->messageIds[20], $byId[$reader->id]['last_read_message_id']);
        $this->assertSame('Bea Reader', $byId[$reader->id]['name']);
        $this->assertNotNull($byId[$reader->id]['seen_at']);
        $this->assertMatchesRegularExpression('/^\d{1,2}:\d{2} (AM|PM)$/', $byId[$reader->id]['seen_time']);
    }

    #[Test]
    public function the_seen_by_list_of_a_message_is_not_cut_by_the_receipt_cap(): void
    {
        $this->addReaders(120);
        $firstMessage = $this->messageIds[0];

        // Every one of the 120 readers has read at least message 1; the long-press list names all of them.
        $seenBy = GetMessagesQuery::seenByFor((int) $this->room->id, (int) $this->viewer->id, $firstMessage, (int) $this->author->id);

        $this->assertCount(120, $seenBy);
    }
}
