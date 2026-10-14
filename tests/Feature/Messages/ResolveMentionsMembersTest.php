<?php

namespace Tests\Feature\Messages;

use App\Actions\Messages\ResolveMentionsAction;
use App\Models\Account;
use App\Models\Conversation;
use App\Models\CustomMention;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\Test;

/**
 * ResolveMentionsAction: what a mention resolves to, and what it costs.
 *
 * Findings covered: the position / department / custom audience is narrowed to the members of a conversation only
 * readable by its members (a DM or a private channel; the old check compared against the types `group` and
 * `direct`, which the `conversations.type` enum never holds), the conversation's members are no longer hydrated
 * (all of them, all columns) to do it, and the employee lookups no longer `select *` the wide
 * `vw_accounts_details` view (salary, TIN, SSS ...).
 */
class ResolveMentionsMembersTest extends MessagesFeatureTestCase
{
    use CountsQueries;

    private Account $sender;
    private Account $u1;
    private Account $u2;
    private Account $u3;
    private int $positionId;
    private int $unitId;

    protected function setUp(): void
    {
        parent::setUp();

        $this->sender = $this->makeAccount(['fname' => 'Sam', 'lname' => 'Sender']);
        [$this->u1, $this->u2, $this->u3] = [
            $this->makeAccount(['fname' => 'Una', 'lname' => 'One']),
            $this->makeAccount(['fname' => 'Dos', 'lname' => 'Two']),
            $this->makeAccount(['fname' => 'Tre', 'lname' => 'Three']),
        ];

        $this->unitId = (int) DB::table('units')->insertGetId(['name' => 'Finance Unit', 'idhead' => 0, 'scheduler' => 0, 'site' => 0, 'idunder' => 0, 'unittype' => 0, 'status' => 1]);
        $this->positionId = (int) DB::table('positions')->insertGetId(['unitid' => $this->unitId, 'name' => 'Analyst', 'status' => 1]);
        foreach ([$this->u1, $this->u2, $this->u3] as $account) {
            DB::table('accountjob')->insert(['idacct' => $account->id, 'posid' => $this->positionId, 'unitid' => $this->unitId]);
        }
    }

    private function resolve(array $items, Conversation $room, array $extra = []): array
    {
        $this->actingAs($this->sender, 'sanctum');

        return ResolveMentionsAction::execute(['mentions' => $items, 'conversation_id' => $room->id] + $extra);
    }

    private function ids(array $mentions): array
    {
        $ids = $mentions[0]['user_ids'];
        sort($ids);

        return $ids;
    }

    private function sorted(array $accounts): array
    {
        $ids = array_map(fn ($a) => (int) $a->id, $accounts);
        sort($ids);

        return $ids;
    }

    private function room(string $type, bool $private, array $members, array $extra = []): Conversation
    {
        return $this->makeConversation(['type' => $type, 'is_private' => $private] + $extra, array_map(fn ($a) => $a->id, $members));
    }

    // ───────────── narrowing to the members of a closed conversation ─────────────

    #[Test]
    public function a_position_mention_in_a_private_channel_reaches_only_its_members(): void
    {
        $room = $this->room('channel', true, [$this->u1, $this->u2]);

        $mentions = $this->resolve([['type' => 'position', 'target_id' => $this->positionId, 'display_name' => 'Analyst']], $room);

        $this->assertSame('position', $mentions[0]['type']);
        $this->assertSame($this->sorted([$this->u1, $this->u2]), $this->ids($mentions), 'user_ids held every analyst, members or not');
    }

    #[Test]
    public function a_department_mention_in_a_dm_reaches_only_its_members(): void
    {
        $room = $this->room('dm', true, [$this->u2, $this->u3]);

        $mentions = $this->resolve([['type' => 'department', 'target_id' => $this->unitId, 'display_name' => 'Finance Unit']], $room);

        $this->assertSame('department', $mentions[0]['type']);
        $this->assertSame($this->sorted([$this->u2, $this->u3]), $this->ids($mentions));
    }

    #[Test]
    public function a_position_mention_in_a_public_channel_or_an_announcement_is_not_narrowed(): void
    {
        $public = $this->room('channel', false, [$this->u1]);
        $announcement = $this->room('announcement', false, [$this->u1]);
        $everyone = $this->sorted([$this->u1, $this->u2, $this->u3]);

        $item = [['type' => 'position', 'target_id' => $this->positionId, 'display_name' => 'Analyst']];

        $this->assertSame($everyone, $this->ids($this->resolve($item, $public)), 'everyone can read a public channel');
        $this->assertSame($everyone, $this->ids($this->resolve($item, $announcement)));
    }

    #[Test]
    public function a_custom_group_in_a_private_channel_keeps_only_its_members(): void
    {
        $room = $this->room('channel', true, [$this->u1, $this->u2]);
        $group = CustomMention::create(['conversation_id' => null, 'name' => 'oncall', 'display_name' => 'oncall', 'user_ids' => [$this->u1->id, $this->u3->id], 'status' => 1]);

        $mentions = $this->resolve([['type' => 'custom', 'target_id' => $group->id]], $room);

        $this->assertSame('custom', $mentions[0]['type']);
        $this->assertSame([(int) $this->u1->id], $this->ids($mentions), 'a non-member of the private channel was kept in user_ids');
    }

    #[Test]
    public function a_custom_group_named_in_a_public_channel_keeps_its_whole_audience(): void
    {
        $room = $this->room('channel', false, [$this->u1]);
        CustomMention::create(['conversation_id' => null, 'name' => 'oncall', 'display_name' => 'oncall', 'user_ids' => [$this->u1->id, $this->u3->id], 'status' => 1]);

        $mentions = $this->resolve([['type' => 'custom', 'display_name' => 'oncall']], $room);

        $this->assertSame($this->sorted([$this->u1, $this->u3]), $this->ids($mentions));
        $this->assertSame('oncall', $mentions[0]['display_name']);
    }

    #[Test]
    public function narrowing_never_hydrates_the_members_of_the_conversation(): void
    {
        $room = $this->room('channel', true, [$this->u1, $this->u2, $this->u3]);
        $this->actingAs($this->sender, 'sanctum');
        $conversation = Conversation::find($room->id);

        $queries = $this->captureQueries(function () use ($conversation) {
            ResolveMentionsAction::execute([
                'mentions' => [['type' => 'position', 'target_id' => $this->positionId, 'display_name' => 'Analyst']],
                'conversation_id' => $conversation,
            ]);
        });

        foreach ($queries as $sql) {
            $this->assertStringNotContainsString('pivot_', $sql, "the members were loaded through the relation: {$sql}");
        }
        $this->assertLessThanOrEqual(2, count($this->queriesOn($queries, 'conversation_members')));
    }

    #[Test]
    public function a_broadcast_mention_costs_no_query_when_the_conversation_is_handed_over(): void
    {
        $room = $this->room('channel', true, [$this->u1, $this->u2, $this->u3]);
        $this->actingAs($this->sender, 'sanctum');
        $conversation = Conversation::find($room->id);

        $queries = $this->captureQueries(function () use ($conversation) {
            ResolveMentionsAction::execute(['mentions' => [['type' => 'all']], 'conversation_id' => $conversation]);
        });

        $this->assertSame([], $queries, 'resolving @all loaded the conversation members: ' . implode(' | ', $queries));
    }

    // ───────────── what each kind of mention resolves to ─────────────

    #[Test]
    public function at_all_and_at_here_are_stored_as_audiences_not_lists_and_target_every_reader(): void
    {
        $room = $this->room('channel', false, [$this->u1]);

        foreach (['all', 'here'] as $kind) {
            $stored = $this->resolve([['type' => $kind]], $room);

            $this->assertSame([[
                'type' => $kind, 'display_name' => $kind, 'mention_text' => "@{$kind}", 'target_id' => $kind, 'user_ids' => [],
            ]], $stored);

            // A reader with no membership row, a member, and the live-broadcast viewer 0 are all addressed.
            foreach ([(int) $this->u1->id, (int) $this->u3->id, 0] as $viewerId) {
                $shown = ResolveMentionsAction::formatForViewer($stored, $viewerId);
                $this->assertTrue($shown[0]['is_targeted'], "@{$kind} did not target viewer {$viewerId}");
                $this->assertSame([], $shown[0]['user_ids']);
            }
        }
    }

    #[Test]
    public function the_text_form_of_at_all_and_at_here_resolves_without_structured_mentions(): void
    {
        $room = $this->room('channel', false, [$this->u1]);

        $this->assertSame(['all'], array_column($this->resolve([], $room, ['text' => 'hello @all']), 'type'));
        $this->assertSame(['here'], array_column($this->resolve([], $room, ['text' => 'hello @here!']), 'type'));
    }

    #[Test]
    public function a_user_mention_targets_only_that_user(): void
    {
        $room = $this->room('channel', false, [$this->u1, $this->u2]);

        $stored = $this->resolve([['type' => 'user', 'target_id' => $this->u2->id, 'display_name' => 'Dos Two']], $room);

        $this->assertSame('user', $stored[0]['type']);
        $this->assertSame([(int) $this->u2->id], $stored[0]['user_ids']);
        $this->assertSame('@Dos Two', $stored[0]['mention_text']);
        $this->assertTrue(ResolveMentionsAction::formatForViewer($stored, (int) $this->u2->id)[0]['is_targeted']);
        $this->assertFalse(ResolveMentionsAction::formatForViewer($stored, (int) $this->u1->id)[0]['is_targeted']);
    }

    #[Test]
    public function a_user_mention_by_name_alone_resolves_to_that_account(): void
    {
        $room = $this->room('channel', false, [$this->u1]);

        $stored = $this->resolve([['type' => 'user', 'display_name' => '@Tre Three']], $room);

        $this->assertSame([(int) $this->u3->id], $stored[0]['user_ids']);
        $this->assertSame('Tre Three', $stored[0]['display_name']);
    }

    #[Test]
    public function a_position_mention_given_by_name_resolves_the_position(): void
    {
        $room = $this->room('channel', false, [$this->u1]);

        $stored = $this->resolve([['type' => 'position', 'display_name' => '@Analyst']], $room);

        $this->assertSame($this->positionId, (int) $stored[0]['target_id']);
        $this->assertSame($this->sorted([$this->u1, $this->u2, $this->u3]), $this->ids($stored));
    }

    // ───────────── column selectivity ─────────────

    #[Test]
    public function the_employee_lookups_do_not_select_every_column_of_the_wide_view(): void
    {
        $room = $this->room('channel', false, [$this->u1]);

        $queries = $this->captureQueries(function () use ($room) {
            $this->resolve([['type' => 'user', 'display_name' => '@Tre Three']], $room);
            $this->resolve([['type' => 'position', 'target_id' => $this->positionId]], $room);
            $this->resolve([], $room, ['text' => 'ping @Una']);
        });

        $viewReads = $this->queriesOn($queries, 'vw_accounts_details');
        $this->assertNotEmpty($viewReads);
        foreach ($viewReads as $sql) {
            $this->assertDoesNotMatchRegularExpression('/^select\s+\*\s+from/i', $sql, "the view was read with select *: {$sql}");
        }
    }

    #[Test]
    public function a_message_link_reads_only_the_author_columns_it_shows(): void
    {
        $room = $this->room('channel', false, [$this->u1]);
        $author = $this->makeAccount(['fname' => 'Amy', 'lname' => 'Author', 'pic' => 'amy.png']);
        $linked = $this->makeMessage($room, $author, 'linked words');
        $stored = [['type' => 'message_link', 'message_id' => $linked->id, 'conversation_id' => $room->id]];
        $this->actingAs($this->u1, 'sanctum');

        $shown = null;
        $queries = $this->captureQueries(function () use ($stored, &$shown) {
            $shown = ResolveMentionsAction::formatForViewer($stored, (int) $this->u1->id);
        });

        $this->assertSame('Amy Author', $shown[0]['author_name']);
        $this->assertSame('linked words', $shown[0]['message_text']);
        $this->assertStringEndsWith('amy.png', (string) $shown[0]['author_avatar']);
        $this->assertSame([], $this->queriesOn($queries, 'vw_accounts_details'));
        foreach ($this->queriesOn($queries, 'accounts') as $sql) {
            $this->assertDoesNotMatchRegularExpression('/^select\s+\*\s+from\s+`accounts`/i', $sql, "the author was read with select *: {$sql}");
        }
    }
}
