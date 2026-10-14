<?php

namespace Tests\Feature\Messages;

use App\Models\Account;
use App\Models\Conversation;
use App\Queries\Messages\GetMessagesQuery;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\Test;

/**
 * Paging through GetMessagesQuery: `before_id` (scroll up), `since_id` (poll) and `around_id` (jump to a message)
 * return contiguous runs of the conversation's messages with no gap and no duplicate, and `has_more` is true
 * exactly when older messages remain.
 */
class MessageListPagingTest extends MessagesFeatureTestCase
{
    private Account $viewer;
    private Conversation $room;
    /** @var array<int, int> all ids of the room, oldest first */
    private array $ids = [];

    protected function setUp(): void
    {
        parent::setUp();

        $this->viewer = $this->makeAccount();
        $this->room = $this->makeConversation(['type' => 'channel', 'is_private' => false, 'name' => 'paged-room'], [$this->viewer->id]);
        $rows = [];
        for ($i = 1; $i <= 60; $i++) {
            $rows[] = ['conversation_id' => $this->room->id, 'sender_id' => $this->viewer->id, 'text' => "m{$i}", 'created_at' => now(), 'updated_at' => now()];
        }
        DB::table('messages')->insert($rows);
        $this->ids = DB::table('messages')->where('conversation_id', $this->room->id)->orderBy('id')->pluck('id')->map(fn ($id) => (int) $id)->all();
    }

    private function page(array $params): array
    {
        $this->actingAs($this->viewer, 'sanctum');

        return GetMessagesQuery::execute(['conversation_id' => $this->room->id] + $params);
    }

    private function idsOf(array $page): array
    {
        return array_column($page['messages'], 'id');
    }

    #[Test]
    public function scrolling_up_with_before_id_walks_the_whole_history_without_gap_or_duplicate(): void
    {
        $first = $this->page(['limit' => 25]);
        $this->assertSame(array_slice($this->ids, 35), $this->idsOf($first));
        $this->assertTrue($first['has_more']);

        $second = $this->page(['limit' => 25, 'before_id' => $this->idsOf($first)[0]]);
        $this->assertSame(array_slice($this->ids, 10, 25), $this->idsOf($second));
        $this->assertTrue($second['has_more']);

        $third = $this->page(['limit' => 25, 'before_id' => $this->idsOf($second)[0]]);
        $this->assertSame(array_slice($this->ids, 0, 10), $this->idsOf($third));
        $this->assertFalse($third['has_more']);

        $all = array_merge($this->idsOf($third), $this->idsOf($second), $this->idsOf($first));
        $this->assertSame($this->ids, $all);
        $this->assertSame(array_unique($all), $all);
    }

    #[Test]
    public function a_page_ending_exactly_at_the_oldest_message_has_nothing_more(): void
    {
        $page = $this->page(['limit' => 10, 'before_id' => $this->ids[10]]);

        $this->assertSame(array_slice($this->ids, 0, 10), $this->idsOf($page));
        $this->assertFalse($page['has_more']);
    }

    #[Test]
    public function since_id_returns_only_newer_messages_oldest_first_and_no_older_ones(): void
    {
        $poll = $this->page(['since_id' => $this->ids[54]]);

        $this->assertSame(array_slice($this->ids, 55), $this->idsOf($poll));
        $this->assertFalse($poll['has_more']);

        $quiet = $this->page(['since_id' => $this->ids[59]]);
        $this->assertSame([], $this->idsOf($quiet));
        $this->assertFalse($quiet['has_more']);
    }

    #[Test]
    public function around_id_returns_one_contiguous_run_that_contains_the_anchor(): void
    {
        $page = $this->page(['around_id' => $this->ids[29], 'limit' => 10]);
        $returned = $this->idsOf($page);

        $this->assertContains($this->ids[29], $returned);
        $this->assertSame(array_unique($returned), $returned, 'a duplicate id');
        $start = array_search($returned[0], $this->ids, true);
        $this->assertSame(array_slice($this->ids, $start, count($returned)), $returned, 'a gap in the run');
        $this->assertTrue($page['has_more'], 'older messages remain before the window');
        $this->assertGreaterThanOrEqual(10, count($returned));
        $this->assertLessThanOrEqual(12, count($returned));
    }

    #[Test]
    public function around_id_before_the_first_message_starts_from_the_beginning(): void
    {
        $page = $this->page(['around_id' => 1, 'limit' => 10]);
        $returned = $this->idsOf($page);

        $this->assertSame($this->ids[0], $returned[0]);
        $this->assertSame(array_slice($this->ids, 0, count($returned)), $returned);
        $this->assertFalse($page['has_more']);
    }

    #[Test]
    public function around_id_at_the_newest_message_ends_with_it(): void
    {
        $page = $this->page(['around_id' => $this->ids[59], 'limit' => 10]);
        $returned = $this->idsOf($page);

        $this->assertSame($this->ids[59], end($returned));
        $this->assertSame(array_slice($this->ids, 60 - count($returned)), $returned);
        $this->assertTrue($page['has_more']);
    }

    #[Test]
    public function a_conversation_the_viewer_cannot_see_pages_to_nothing(): void
    {
        $secret = $this->makeConversation(['type' => 'channel', 'is_private' => true, 'name' => 'closed-room'], []);
        $this->makeMessage($secret, $this->viewer, 'hidden');
        $this->actingAs($this->viewer, 'sanctum');

        foreach ([[], ['before_id' => 999999], ['since_id' => 0], ['around_id' => 1]] as $params) {
            $page = GetMessagesQuery::execute(['conversation_id' => $secret->id] + $params);
            $this->assertSame([], $page['messages']);
            $this->assertFalse($page['has_more']);
        }
    }
}
