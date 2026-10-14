<?php

namespace Tests\Feature\Messages;

use App\Models\Account;
use App\Models\Conversation;
use App\Queries\Messages\GetMessagesQuery;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\Test;

/**
 * A message page costs a fixed number of queries whatever the messages contain.
 *
 * Measured before the fix (GetMessagesQuery::execute, one 25-message page): plain messages 9 queries;
 * 10 leave cards 39; 10 attendance-adjustment cards 69; 12 link messages plus 13 messages holding an
 * unresolved `@` (an email address) 218. The HR card lookup, the channel / message link lookups and the
 * mention re-resolution all ran once per message, and the author was read from the wide
 * `vw_accounts_details` view.
 *
 * Every ceiling below is a few queries above the plain page, never a multiple of the message count.
 */
class MessagePageBatchingTest extends MessagesFeatureTestCase
{
    use CountsQueries;

    private const PAGE = 25;

    private Account $viewer;
    private Account $author;
    private Conversation $room;

    protected function setUp(): void
    {
        parent::setUp();

        $this->viewer = $this->makeAccount();
        $this->author = $this->makeAccount(['fname' => 'Amy', 'lname' => 'Author']);
        $this->room = $this->makeConversation(
            ['type' => 'channel', 'is_private' => false, 'name' => 'batch-room'],
            [$this->viewer->id, $this->author->id]
        );
    }

    /** Insert one message row straight into the table; `$mentions` is stored as the column would hold it. */
    private function insertMessage(Conversation $room, Account $sender, string $text, array $extra = [], ?array $mentions = []): int
    {
        return (int) DB::table('messages')->insertGetId($extra + [
            'conversation_id' => $room->id,
            'sender_id'       => $sender->id,
            'text'            => $text,
            'mentions'        => $mentions === null ? null : json_encode($mentions),
            'created_at'      => now(),
            'updated_at'      => now(),
        ]);
    }

    private function plainPage(int $count = self::PAGE): void
    {
        for ($i = 1; $i <= $count; $i++) {
            $this->insertMessage($this->room, $this->author, "Plain message {$i}");
        }
    }

    /** @return array{messages: array<int, array>} */
    private function load(): array
    {
        return GetMessagesQuery::execute(['conversation_id' => $this->room->id]);
    }

    /** The query count of the page, with the viewer signed in. */
    private function queriesOfPage(?array &$result = null): array
    {
        $this->actingAs($this->viewer, 'sanctum');

        return $this->captureQueries(function () use (&$result) {
            $result = $this->load();
        });
    }

    private function baselineQueryCount(): int
    {
        $baseRoom = $this->makeConversation(
            ['type' => 'channel', 'is_private' => false, 'name' => 'baseline-room'],
            [$this->viewer->id, $this->author->id]
        );
        for ($i = 1; $i <= self::PAGE; $i++) {
            $this->insertMessage($baseRoom, $this->author, "Plain baseline {$i}");
        }
        $this->actingAs($this->viewer, 'sanctum');
        $queries = $this->captureQueries(function () use ($baseRoom) {
            $result = GetMessagesQuery::execute(['conversation_id' => $baseRoom->id]);
            $this->assertCount(self::PAGE, $result['messages']);
        });

        return count($queries);
    }

    /** A pending application of one table, filed by $owner with $this->viewer as the tier-1 approver. */
    private function application(string $table, string $docnumber, Account $owner, array $extra = []): int
    {
        return (int) DB::table($table)->insertGetId($extra + [
            'docnumber'  => $docnumber,
            'idacct'     => $owner->id,
            'date'       => '2026-10-05',
            'remarks'    => "remarks of {$docnumber}",
            'approvers'  => json_encode([['order' => 1, 'approver' => $this->viewer->id, 'status' => 0, 'sub_approver' => []]]),
            'status'     => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function card(string $docnumber, string $type, string $title): int
    {
        return $this->insertMessage($this->room, $this->author, "Please approve {$docnumber}", [
            'linked_ticket_id'           => $docnumber,
            'linked_ticket_type'         => $type,
            'linked_ticket_title'        => $title,
            'linked_ticket_status'       => 'Pending',
            'linked_ticket_status_color' => 'warning',
        ]);
    }

    #[Test]
    public function test_ten_leave_cards_on_a_page_cost_a_fixed_number_of_extra_queries(): void
    {
        $baseline = $this->baselineQueryCount();

        $leaveTypeId = (int) DB::table('leaves')->insertGetId(['type' => 'Vacation', 'alias' => 'VL', 'created_at' => now(), 'updated_at' => now()]);
        for ($i = 1; $i <= 10; $i++) {
            $docnumber = sprintf('LV-2026-%04d', $i);
            $this->application('app_leave', $docnumber, $this->author, ['idleave' => $leaveTypeId, 'hrs' => '8']);
            $this->card($docnumber, 'leave', 'Leave request');
        }
        $this->plainPage(self::PAGE - 10);

        $result = null;
        $queries = $this->queriesOfPage($result);

        $this->assertCount(self::PAGE, $result['messages']);
        $this->assertLessThanOrEqual(
            $baseline + 6,
            count($queries),
            sprintf('A page of 10 leave cards ran %d queries against %d for plain messages (measured before the fix: 39 vs 9).', count($queries), $baseline)
        );
        $applicationReads = array_merge(
            $this->queriesOn($queries, 'app_overtime'), $this->queriesOn($queries, 'app_leave'), $this->queriesOn($queries, 'app_obt'),
            $this->queriesOn($queries, 'app_shift'), $this->queriesOn($queries, 'app_adjustment')
        );
        $this->assertLessThanOrEqual(5, count($applicationReads), 'The application tables are read once each for the whole page: ' . implode(' | ', $applicationReads));

        // The batched lookup shows what the per-card lookup showed.
        $cards = array_values(array_filter($result['messages'], fn ($m) => !empty($m['linkedTicket'])));
        $this->assertCount(10, $cards);
        $this->assertSame('LV-2026-0001', $cards[0]['linkedTicket']['id']);
        $this->assertSame('Vacation (VL)', $cards[0]['linkedTicket']['leaveType']);
        $this->assertSame('remarks of LV-2026-0001', $cards[0]['linkedTicket']['remarks']);
        $this->assertTrue($cards[0]['linkedTicket']['can_approve'], 'the tier-1 approver may decide the card');
        $this->assertTrue($cards[0]['linkedTicket']['canApprove']);
    }

    #[Test]
    public function test_ten_attendance_adjustment_cards_cost_a_fixed_number_of_extra_queries(): void
    {
        $baseline = $this->baselineQueryCount();

        for ($i = 1; $i <= 10; $i++) {
            $docnumber = sprintf('AA-2026-%04d', $i);
            $this->application('app_adjustment', $docnumber, $this->author, ['idshift' => 0, 'stime' => '08:00:00', 'etime' => '17:00:00']);
            $this->card($docnumber, 'attendance', 'Attendance Adjustment');
        }
        $this->plainPage(self::PAGE - 10);

        $result = null;
        $queries = $this->queriesOfPage($result);

        $this->assertCount(self::PAGE, $result['messages']);
        $this->assertLessThanOrEqual(
            $baseline + 8,
            count($queries),
            sprintf('A page of 10 attendance-adjustment cards ran %d queries against %d for plain messages (measured before the fix: 69 vs 9).', count($queries), $baseline)
        );

        $cards = array_values(array_filter($result['messages'], fn ($m) => !empty($m['linkedTicket'])));
        $this->assertCount(10, $cards);
        $this->assertSame('08:00 AM', $cards[0]['linkedTicket']['timeIn']);
        $this->assertSame('05:00 PM', $cards[0]['linkedTicket']['timeOut']);
        $this->assertTrue($cards[0]['linkedTicket']['can_approve']);
    }

    #[Test]
    public function test_a_card_of_someone_elses_application_still_shows_only_its_own_fields_and_cannot_be_decided(): void
    {
        $stranger = $this->makeAccount();
        $docnumber = 'LV-2026-0900';
        // Filed by $stranger, but the card was posted by $this->author: the details must stay hidden.
        $this->application('app_leave', $docnumber, $stranger);
        $this->card($docnumber, 'leave', 'Leave request');

        $result = null;
        $this->queriesOfPage($result);

        $card = collect($result['messages'])->firstWhere('linkedTicket.id', $docnumber)['linkedTicket'];
        $this->assertArrayNotHasKey('remarks', $card);
        $this->assertSame('Leave request', $card['title']);
    }

    #[Test]
    public function test_twelve_link_messages_and_thirteen_unresolved_at_signs_cost_a_fixed_number_of_extra_queries(): void
    {
        $baseline = $this->baselineQueryCount();

        $otherPublic = $this->makeConversation(['type' => 'channel', 'is_private' => false, 'name' => 'open-board'], [$this->author->id]);
        $secret = $this->makeConversation(['type' => 'channel', 'is_private' => true, 'name' => 'hidden-board'], [$this->author->id]);
        $openMessage = $this->insertMessage($otherPublic, $this->author, 'OPEN-TEXT');
        $secretMessage = $this->insertMessage($secret, $this->author, 'SECRET-TEXT');

        $linkSets = [
            [['type' => 'channel_link', 'target_id' => $otherPublic->id, 'channel_id' => $otherPublic->id, 'display_name' => 'open-board', 'user_ids' => []],
             ['type' => 'message_link', 'target_id' => $openMessage, 'message_id' => $openMessage, 'conversation_id' => $otherPublic->id, 'user_ids' => []]],
            [['type' => 'channel_link', 'target_id' => $secret->id, 'channel_id' => $secret->id, 'display_name' => 'hidden-board', 'user_ids' => []],
             ['type' => 'message_link', 'target_id' => $secretMessage, 'message_id' => $secretMessage, 'conversation_id' => $secret->id, 'user_ids' => []]],
        ];
        for ($i = 0; $i < 12; $i++) {
            $this->insertMessage($this->room, $this->author, "see #open-board and app://message/{$openMessage} number {$i}", [], $linkSets[$i % 2]);
        }
        for ($i = 0; $i < 13; $i++) {
            // Resolved once at send time: nothing in it is a mention, so the row stores `[]`.
            $this->insertMessage($this->room, $this->author, "write to person{$i}@example.test", [], []);
        }

        $result = null;
        $queries = $this->queriesOfPage($result);

        $this->assertCount(self::PAGE, $result['messages']);
        $this->assertLessThanOrEqual(
            $baseline + 8,
            count($queries),
            sprintf('A page of 12 link messages and 13 `@` messages ran %d queries against %d for plain messages (measured before the fix: 218 vs 9).', count($queries), $baseline)
        );
        foreach (['vw_accounts_details', 'positions', 'units', 'custom_mentions'] as $table) {
            $this->assertSame([], $this->queriesOn($queries, $table), "`{$table}` is read for a message whose mentions were already resolved.");
        }

        // The chips are what they were: a visible channel and message show, a hidden one reveals nothing.
        $linkMessages = array_values(array_filter($result['messages'], fn ($m) => str_starts_with($m['text'], 'see #open-board')));
        $this->assertCount(12, $linkMessages);
        $visible = $linkMessages[0]['mentions'];
        $this->assertSame('open-board', collect($visible)->firstWhere('type', 'channel_link')['display_name']);
        $visibleLink = collect($visible)->firstWhere('type', 'message_link');
        $this->assertSame('OPEN-TEXT', $visibleLink['message_text']);
        $this->assertSame('Amy Author', $visibleLink['author_name']);
        $this->assertSame('open-board', $visibleLink['channel_name']);

        $hidden = $linkMessages[1]['mentions'];
        $this->assertSame('channel', collect($hidden)->firstWhere('type', 'channel_link')['display_name']);
        $hiddenLink = collect($hidden)->firstWhere('type', 'message_link');
        $this->assertNull($hiddenLink['message_text']);
        $this->assertNull($hiddenLink['author_name']);
        $this->assertNull($hiddenLink['conversation_id']);
        $this->assertStringNotContainsString('SECRET-TEXT', json_encode($result['messages']));
        $this->assertStringNotContainsString('hidden-board', json_encode($result['messages']));

        $atMessages = array_values(array_filter($result['messages'], fn ($m) => str_contains($m['text'], '@example.test')));
        $this->assertCount(13, $atMessages);
        $this->assertSame([], $atMessages[0]['mentions']);
    }

    #[Test]
    public function test_a_legacy_row_with_null_mentions_is_still_resolved_when_the_page_is_read(): void
    {
        $this->insertMessage($this->room, $this->author, 'ping @all about the move', [], null);
        $this->insertMessage($this->room, $this->author, 'mail zed@example.test', [], null);

        $result = null;
        $this->queriesOfPage($result);

        $messages = collect($result['messages']);
        $broadcast = $messages->firstWhere('text', 'ping @all about the move');
        $this->assertSame(['all'], array_column($broadcast['mentions'], 'type'));
        $this->assertTrue($broadcast['isUserTargeted']);
        $this->assertSame([], $messages->firstWhere('text', 'mail zed@example.test')['mentions']);
    }
}
