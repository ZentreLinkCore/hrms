<?php

namespace Tests\Feature\Messages;

use App\Models\Account;
use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

/**
 * Who may join, add, remove and promote in a channel, and what a refusal leaves behind.
 *
 *  - a manager-only channel (role = 'manager') cannot be joined by anyone outside role_access 1, 2, 7;
 *  - only the creator or a co-admin adds, removes or promotes; a plain member is refused (403);
 *  - a co-admin cannot remove the Lead Admin, and the Lead Admin leaving hands over with its own event;
 *  - add-members validates its ids and answers 422 before writing anything.
 *
 * Every test goes through the real HTTP endpoints on a disposable database.
 */
class ChannelMembershipRefusalTest extends MessagesFeatureTestCase
{
    private const BASE = '/api/employee/messages/conversations';

    private Account $lead;     // creator = Lead Admin
    private Account $coAdmin;
    private Account $member;   // plain member
    private Account $outsider; // not in the channel
    private Conversation $channel;

    protected function setUp(): void
    {
        parent::setUp();

        $this->lead = $this->makeAccount();
        $this->coAdmin = $this->makeAccount();
        $this->member = $this->makeAccount();
        $this->outsider = $this->makeAccount();

        $this->channel = $this->makeConversation(
            ['name' => 'ops', 'type' => 'channel', 'is_private' => false, 'created_by' => $this->lead->id],
            [$this->lead->id, $this->coAdmin->id, $this->member->id]
        );
        DB::table('conversation_members')
            ->where('conversation_id', $this->channel->id)
            ->where('account_id', $this->coAdmin->id)
            ->update(['is_admin' => 1]);
    }

    private function memberCount(): int
    {
        return DB::table('conversation_members')->where('conversation_id', $this->channel->id)->count();
    }

    private function systemEvents(string $type)
    {
        return Message::where('conversation_id', $this->channel->id)
            ->whereNotNull('system_event')
            ->get()
            ->filter(fn (Message $m) => ($m->system_event['event_type'] ?? null) === $type)
            ->values();
    }

    // ─────────────────────────── joining a channel ───────────────────────────

    #[Test]
    public function an_employee_cannot_join_a_manager_only_channel_and_no_member_row_is_created(): void
    {
        $managerOnly = $this->makeConversation(
            ['name' => 'leadership', 'type' => 'channel', 'is_private' => false, 'role' => 'manager', 'created_by' => $this->lead->id],
            [$this->lead->id]
        );

        $response = $this->actingAs($this->outsider, 'sanctum')->postJson(self::BASE . "/{$managerOnly->id}/join");

        $response->assertStatus(404)->assertExactJson(['success' => false, 'message' => 'Channel not found']);
        $this->assertSame(0, $this->memberRowCount($managerOnly, $this->outsider));
        $this->assertSame(0, DB::table('channel_join_requests')->where('conversation_id', $managerOnly->id)->count());
        $this->assertSame(0, Message::where('conversation_id', $managerOnly->id)->count(), 'no "joined" event is recorded');
    }

    #[Test]
    public function an_employee_asking_to_join_a_manager_only_approval_channel_gets_no_request_row(): void
    {
        $managerOnly = $this->makeConversation(
            ['name' => 'leadership', 'type' => 'channel', 'is_private' => false, 'role' => 'manager', 'requires_approval' => true, 'created_by' => $this->lead->id],
            [$this->lead->id]
        );

        $this->actingAs($this->outsider, 'sanctum')->postJson(self::BASE . "/{$managerOnly->id}/join")->assertStatus(404);

        $this->assertSame(0, DB::table('channel_join_requests')->where('conversation_id', $managerOnly->id)->count());
    }

    public static function managerRoleAccess(): array
    {
        return ['role_access 1' => [1], 'role_access 2' => [2], 'role_access 7' => [7]];
    }

    #[Test]
    #[DataProvider('managerRoleAccess')]
    public function a_manager_hr_or_admin_can_still_join_a_manager_only_channel(int $roleAccess): void
    {
        $managerOnly = $this->makeConversation(
            ['name' => 'leadership', 'type' => 'channel', 'is_private' => false, 'role' => 'manager', 'created_by' => $this->lead->id],
            [$this->lead->id]
        );
        $joiner = $this->makeAccount(['role_access' => $roleAccess]);

        $this->actingAs($joiner, 'sanctum')
            ->postJson(self::BASE . "/{$managerOnly->id}/join")
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->assertSame(1, $this->memberRowCount($managerOnly, $joiner));
    }

    #[Test]
    public function a_private_channel_still_answers_403_and_an_ordinary_public_channel_is_joinable(): void
    {
        $private = $this->makeConversation(
            ['name' => 'secret', 'type' => 'channel', 'is_private' => true, 'created_by' => $this->lead->id],
            [$this->lead->id]
        );

        $this->actingAs($this->outsider, 'sanctum')
            ->postJson(self::BASE . "/{$private->id}/join")
            ->assertStatus(403)
            ->assertExactJson(['success' => false, 'message' => 'This is a private channel. You must be added by a channel administrator.']);
        $this->assertSame(0, $this->memberRowCount($private, $this->outsider));

        $this->actingAs($this->outsider, 'sanctum')
            ->postJson(self::BASE . "/{$this->channel->id}/join")
            ->assertOk()
            ->assertJson(['success' => true]);
        $this->assertSame(1, $this->memberRowCount($this->channel, $this->outsider));
    }

    // ───────────────────────── adding / removing / roles ─────────────────────────

    #[Test]
    public function a_plain_member_cannot_add_members(): void
    {
        $this->actingAs($this->member, 'sanctum')
            ->postJson(self::BASE . "/{$this->channel->id}/members", ['member_ids' => [$this->outsider->id]])
            ->assertStatus(403)
            ->assertExactJson(['success' => false, 'message' => 'Permission denied. Only channel creator or co-admins can add members.']);

        $this->assertSame(0, $this->memberRowCount($this->channel, $this->outsider));
    }

    #[Test]
    public function the_creator_and_a_co_admin_can_add_members(): void
    {
        $this->actingAs($this->lead, 'sanctum')
            ->postJson(self::BASE . "/{$this->channel->id}/members", ['member_ids' => [$this->outsider->id]])
            ->assertOk()
            ->assertExactJson(['success' => true, 'message' => 'Members added successfully.']);
        $this->assertSame(1, $this->memberRowCount($this->channel, $this->outsider));

        $another = $this->makeAccount();
        $this->actingAs($this->coAdmin, 'sanctum')
            ->postJson(self::BASE . "/{$this->channel->id}/members", ['member_ids' => [$another->id]])
            ->assertOk();
        $this->assertSame(1, $this->memberRowCount($this->channel, $another));
    }

    #[Test]
    public function a_plain_member_cannot_remove_someone_else_but_can_leave(): void
    {
        $this->actingAs($this->member, 'sanctum')
            ->deleteJson(self::BASE . "/{$this->channel->id}/members/{$this->coAdmin->id}")
            ->assertStatus(403)
            ->assertExactJson(['success' => false, 'message' => 'Permission denied. Only channel creator or co-admins can remove members.']);
        $this->assertSame(1, $this->memberRowCount($this->channel, $this->coAdmin));

        $this->actingAs($this->member, 'sanctum')
            ->deleteJson(self::BASE . "/{$this->channel->id}/members/{$this->member->id}")
            ->assertOk()
            ->assertJson(['success' => true, 'removedMemberId' => $this->member->id]);
        $this->assertSame(0, $this->memberRowCount($this->channel, $this->member));
    }

    #[Test]
    public function a_plain_member_cannot_change_a_role(): void
    {
        foreach ([true, false] as $isAdmin) {
            $this->actingAs($this->member, 'sanctum')
                ->putJson(self::BASE . "/{$this->channel->id}/members/{$this->coAdmin->id}/role", ['is_admin' => $isAdmin])
                ->assertStatus(403)
                ->assertExactJson(['success' => false, 'message' => 'Permission denied. Only channel admins can assign co-admins.']);
        }
        $this->assertSame(1, (int) DB::table('conversation_members')
            ->where('conversation_id', $this->channel->id)->where('account_id', $this->coAdmin->id)->value('is_admin'));
        $this->assertSame(0, (int) DB::table('conversation_members')
            ->where('conversation_id', $this->channel->id)->where('account_id', $this->member->id)->value('is_admin'));
    }

    #[Test]
    public function a_co_admin_cannot_remove_the_lead_admin(): void
    {
        $response = $this->actingAs($this->coAdmin, 'sanctum')
            ->deleteJson(self::BASE . "/{$this->channel->id}/members/{$this->lead->id}");

        $response->assertStatus(403)->assertJson(['success' => false]);
        $this->assertSame(1, $this->memberRowCount($this->channel, $this->lead), 'the Lead Admin is still a member');
        $this->assertSame((int) $this->lead->id, (int) $this->channel->fresh()->created_by);
        $this->assertCount(0, $this->systemEvents('member_removed'));
    }

    #[Test]
    public function the_creator_can_still_remove_a_co_admin_and_a_member(): void
    {
        $this->actingAs($this->lead, 'sanctum')
            ->deleteJson(self::BASE . "/{$this->channel->id}/members/{$this->coAdmin->id}")
            ->assertOk()
            ->assertJson(['success' => true, 'message' => 'Member removed successfully.', 'removedMemberId' => $this->coAdmin->id]);
        $this->assertSame(0, $this->memberRowCount($this->channel, $this->coAdmin));

        $this->actingAs($this->lead, 'sanctum')
            ->deleteJson(self::BASE . "/{$this->channel->id}/members/{$this->member->id}")
            ->assertOk();
        $this->assertSame(0, $this->memberRowCount($this->channel, $this->member));
        $this->assertCount(2, $this->systemEvents('member_removed'));
    }

    #[Test]
    public function the_lead_admin_leaving_hands_over_with_a_lead_admin_changed_event(): void
    {
        $this->actingAs($this->lead, 'sanctum')
            ->deleteJson(self::BASE . "/{$this->channel->id}/members/{$this->lead->id}")
            ->assertOk()
            ->assertJson(['success' => true, 'message' => 'You have left the group.']);

        $this->assertSame((int) $this->coAdmin->id, (int) $this->channel->fresh()->created_by, 'the co-admin took over');
        $this->assertSame(0, $this->memberRowCount($this->channel, $this->lead));

        $handover = $this->systemEvents('lead_admin_changed');
        $this->assertCount(1, $handover, 'one lead_admin_changed system event is recorded');
        $event = $handover->first()->system_event;
        $this->assertSame((int) $this->lead->id, (int) $event['actor_id']);
        $this->assertSame([(int) $this->coAdmin->id], $event['target_user_ids']);
        $this->assertStringContainsString($this->coAdmin->fname . ' ' . $this->coAdmin->lname, $handover->first()->text);
        $this->assertStringContainsString('Lead Admin', $handover->first()->text);

        // The old ad-hoc "👑 ... left the channel" row is not written any more: only system events remain.
        $plain = Message::where('conversation_id', $this->channel->id)->whereNull('system_event')->count();
        $this->assertSame(0, $plain, 'no plain handover message');
        $this->assertCount(1, $this->systemEvents('member_left'));
    }

    #[Test]
    public function the_lead_admin_cannot_leave_without_a_co_admin_to_take_over(): void
    {
        DB::table('conversation_members')->where('conversation_id', $this->channel->id)->where('account_id', $this->coAdmin->id)->delete();

        $this->actingAs($this->lead, 'sanctum')
            ->deleteJson(self::BASE . "/{$this->channel->id}/members/{$this->lead->id}")
            ->assertStatus(400);

        $this->assertSame(1, $this->memberRowCount($this->channel, $this->lead));
        $this->assertSame((int) $this->lead->id, (int) $this->channel->fresh()->created_by);
    }

    // ───────────────────────── add-members validation ─────────────────────────

    public static function invalidMemberIds(): array
    {
        return [
            'an unknown account'      => [[99999]],
            'zero'                    => [[0]],
            'a negative id'           => [[-4]],
            'text'                    => [['abc']],
            'a scalar instead of a list' => [7],
            'a nested list'           => [[[1, 2]]],
            'a valid id mixed with an unknown one' => ['mixed'],
        ];
    }

    #[Test]
    #[DataProvider('invalidMemberIds')]
    public function adding_members_with_invalid_ids_answers_422_and_writes_nothing(mixed $memberIds): void
    {
        if ($memberIds === 'mixed') {
            $memberIds = [$this->outsider->id, 99999];
        }
        $before = $this->memberCount();

        $response = $this->actingAs($this->lead, 'sanctum')
            ->postJson(self::BASE . "/{$this->channel->id}/members", ['member_ids' => $memberIds]);

        $response->assertStatus(422)->assertJson(['success' => false]);
        $this->assertStringNotContainsString('SQLSTATE', $response->getContent());
        $this->assertSame($before, $this->memberCount(), 'no member row was written');
        $this->assertSame(0, $this->memberRowCount($this->channel, $this->outsider), 'a valid id in a bad batch is not added either');
        $this->assertCount(0, $this->systemEvents('member_added'));
    }

    #[Test]
    public function adding_more_than_five_hundred_members_at_once_answers_422(): void
    {
        $ids = range(1, 501);

        $this->actingAs($this->lead, 'sanctum')
            ->postJson(self::BASE . "/{$this->channel->id}/members", ['member_ids' => $ids])
            ->assertStatus(422);
        $this->assertSame(3, $this->memberCount());
    }

    #[Test]
    public function a_valid_batch_is_added_and_people_already_in_the_channel_are_skipped_silently(): void
    {
        $newcomer = $this->makeAccount();

        $this->actingAs($this->lead, 'sanctum')
            ->postJson(self::BASE . "/{$this->channel->id}/members", [
                'member_ids' => [$newcomer->id, $this->member->id, $this->member->id, (string) $this->outsider->id],
            ])
            ->assertOk()
            ->assertExactJson(['success' => true, 'message' => 'Members added successfully.']);

        $this->assertSame(1, $this->memberRowCount($this->channel, $newcomer));
        $this->assertSame(1, $this->memberRowCount($this->channel, $this->outsider));
        $this->assertSame(1, $this->memberRowCount($this->channel, $this->member), 'an existing member is not duplicated');
        $this->assertSame(5, $this->memberCount());

        $event = $this->systemEvents('member_added');
        $this->assertCount(1, $event);
        $this->assertEqualsCanonicalizing(
            [(int) $newcomer->id, (int) $this->outsider->id],
            array_map('intval', $event->first()->system_event['target_user_ids'])
        );
    }

    #[Test]
    public function adding_only_people_who_are_already_members_is_a_quiet_success(): void
    {
        $this->actingAs($this->lead, 'sanctum')
            ->postJson(self::BASE . "/{$this->channel->id}/members", ['member_ids' => [$this->member->id]])
            ->assertOk();

        $this->assertSame(3, $this->memberCount());
        $this->assertCount(0, $this->systemEvents('member_added'));
    }
}
