<?php

namespace Tests\Feature\Messages;

use App\Models\Account;
use App\Models\Conversation;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\Test;

/**
 * Code review finding #5: channel_join_requests is unique on (conversation_id, account_id, status), so a
 * user who had been approved (or declined) once could never be processed again - the second approve /
 * decline answered 500 with the raw SQL error - and the status was written before the member row,
 * outside a transaction.
 */
class JoinRequestResolutionTest extends MessagesFeatureTestCase
{
    private const BASE = '/api/employee/messages/conversations';

    private function approvalChannel(Account $admin): Conversation
    {
        return $this->makeConversation([
            'name'              => 'Gatekept',
            'type'              => 'channel',
            'is_private'        => false,
            'requires_approval' => true,
            'created_by'        => $admin->id,
        ], [$admin->id]);
    }

    /** The requester asks to join: the answer says it is waiting, and a pending request is stored. */
    private function askToJoin(Account $requester, Conversation $channel): int
    {
        $this->actingAs($requester, 'sanctum')
            ->postJson(self::BASE . "/{$channel->id}/join")
            ->assertOk()
            ->assertJson(['success' => true, 'requires_approval' => true, 'has_pending_join_request' => true]);

        $pending = DB::table('channel_join_requests')
            ->where('conversation_id', $channel->id)
            ->where('account_id', $requester->id)
            ->where('status', 'pending')
            ->get();
        $this->assertCount(1, $pending);

        return (int) $pending->first()->id;
    }

    private function leave(Account $member, Conversation $channel): void
    {
        $this->actingAs($member, 'sanctum')
            ->deleteJson(self::BASE . "/{$channel->id}/members/{$member->id}")
            ->assertOk()
            ->assertJson(['success' => true, 'message' => 'You have left the group.', 'removedMemberId' => $member->id]);
        $this->assertSame(0, $this->memberRowCount($channel, $member));
    }

    private function requestRows(Conversation $channel, Account $account, string $status): int
    {
        return DB::table('channel_join_requests')
            ->where('conversation_id', $channel->id)
            ->where('account_id', $account->id)
            ->where('status', $status)
            ->count();
    }

    #[Test]
    public function test_finding_5_a_user_approved_once_can_ask_again_and_be_approved_again(): void
    {
        $admin = $this->makeAccount();
        $requester = $this->makeAccount();
        $channel = $this->approvalChannel($admin);

        // First round: ask -> approve.
        $firstRequestId = $this->askToJoin($requester, $channel);
        $this->actingAs($admin, 'sanctum')
            ->postJson(self::BASE . "/{$channel->id}/join-requests/{$firstRequestId}/approve")
            ->assertOk()
            ->assertExactJson(['success' => true, 'message' => 'Join request approved.']);
        $this->assertSame(1, $this->memberRowCount($channel, $requester));
        $this->assertSame(1, $this->requestRows($channel, $requester, 'approved'));

        // The user leaves and asks again.
        $this->leave($requester, $channel);
        $secondRequestId = $this->askToJoin($requester, $channel);
        $this->assertNotSame($firstRequestId, $secondRequestId);

        // Second approve: used to answer 500 "SQLSTATE[23000] ... Duplicate entry '<channel>-<account>-approved'".
        $response = $this->actingAs($admin, 'sanctum')
            ->postJson(self::BASE . "/{$channel->id}/join-requests/{$secondRequestId}/approve");

        $response->assertOk()->assertExactJson(['success' => true, 'message' => 'Join request approved.']);
        $this->assertStringNotContainsString('SQLSTATE', $response->getContent());
        $this->assertStringNotContainsString('Duplicate entry', $response->getContent());

        $this->assertSame(1, $this->memberRowCount($channel, $requester), 'the user is a member again');
        $this->assertSame(1, $this->requestRows($channel, $requester, 'approved'), 'one approved row remains, the current one');
        $this->assertSame(0, $this->requestRows($channel, $requester, 'pending'));
        $this->assertSame('approved', DB::table('channel_join_requests')->where('id', $secondRequestId)->value('status'));
        $this->assertSame((int) $admin->id, (int) DB::table('channel_join_requests')->where('id', $secondRequestId)->value('reviewed_by'));
    }

    #[Test]
    public function test_finding_5_a_user_declined_once_can_ask_again_and_be_declined_again(): void
    {
        $admin = $this->makeAccount();
        $requester = $this->makeAccount();
        $channel = $this->approvalChannel($admin);

        $firstRequestId = $this->askToJoin($requester, $channel);
        $this->actingAs($admin, 'sanctum')
            ->postJson(self::BASE . "/{$channel->id}/join-requests/{$firstRequestId}/decline")
            ->assertOk()
            ->assertExactJson(['success' => true, 'message' => 'Join request declined.']);
        $this->assertSame(1, $this->requestRows($channel, $requester, 'declined'));
        $this->assertSame(0, $this->memberRowCount($channel, $requester));

        $secondRequestId = $this->askToJoin($requester, $channel);

        // Second decline: used to answer 500 with the raw "Duplicate entry '...-declined'" error.
        $response = $this->actingAs($admin, 'sanctum')
            ->postJson(self::BASE . "/{$channel->id}/join-requests/{$secondRequestId}/decline");

        $response->assertOk()->assertExactJson(['success' => true, 'message' => 'Join request declined.']);
        $this->assertStringNotContainsString('SQLSTATE', $response->getContent());

        $this->assertSame(1, $this->requestRows($channel, $requester, 'declined'));
        $this->assertSame(0, $this->requestRows($channel, $requester, 'pending'));
        $this->assertSame('declined', DB::table('channel_join_requests')->where('id', $secondRequestId)->value('status'));
        $this->assertSame(0, $this->memberRowCount($channel, $requester), 'a declined user never becomes a member');
    }

    #[Test]
    public function test_finding_5_approve_after_a_decline_and_decline_after_an_approve_both_work(): void
    {
        $admin = $this->makeAccount();
        $requester = $this->makeAccount();
        $channel = $this->approvalChannel($admin);

        // Declined first, then approved.
        $declinedId = $this->askToJoin($requester, $channel);
        $this->actingAs($admin, 'sanctum')->postJson(self::BASE . "/{$channel->id}/join-requests/{$declinedId}/decline")->assertOk();

        $approvedId = $this->askToJoin($requester, $channel);
        $this->actingAs($admin, 'sanctum')
            ->postJson(self::BASE . "/{$channel->id}/join-requests/{$approvedId}/approve")
            ->assertOk()
            ->assertJson(['success' => true]);
        $this->assertSame(1, $this->memberRowCount($channel, $requester));

        // Approved, left, asked again, declined this time.
        $this->leave($requester, $channel);
        $laterId = $this->askToJoin($requester, $channel);
        $this->actingAs($admin, 'sanctum')
            ->postJson(self::BASE . "/{$channel->id}/join-requests/{$laterId}/decline")
            ->assertOk()
            ->assertJson(['success' => true, 'message' => 'Join request declined.']);

        $this->assertSame(0, $this->memberRowCount($channel, $requester));
        $this->assertSame(1, $this->requestRows($channel, $requester, 'approved'));
        $this->assertSame(1, $this->requestRows($channel, $requester, 'declined'));
    }

    /**
     * A request whose approve cannot succeed: the member insert hits the foreign key from
     * conversation_members.account_id to accounts, because the requester's account is gone.
     */
    private function approveWithUnwritableMember(): array
    {
        $admin = $this->makeAccount();
        $requester = $this->makeAccount();
        $channel = $this->approvalChannel($admin);

        $requestId = $this->askToJoin($requester, $channel);
        DB::table('accounts')->where('id', $requester->id)->delete();

        $response = $this->actingAs($admin, 'sanctum')
            ->postJson(self::BASE . "/{$channel->id}/join-requests/{$requestId}/approve");

        return [$response, $channel, $requester, $requestId];
    }

    #[Test]
    public function test_finding_5_a_failed_approve_leaves_the_request_pending_without_a_half_written_status(): void
    {
        [$response, $channel, $requester, $requestId] = $this->approveWithUnwritableMember();

        $response->assertStatus(500);
        $this->assertSame(
            'pending',
            DB::table('channel_join_requests')->where('id', $requestId)->value('status'),
            'the status must not be written without the member row'
        );
        $this->assertNull(DB::table('channel_join_requests')->where('id', $requestId)->value('reviewed_by'));
        $this->assertSame(0, DB::table('conversation_members')
            ->where('conversation_id', $channel->id)->where('account_id', $requester->id)->count());
    }

    #[Test]
    public function test_finding_5_a_failed_approve_answers_a_fixed_message_and_shows_no_sql(): void
    {
        [$response] = $this->approveWithUnwritableMember();

        $response->assertStatus(500)->assertExactJson([
            'success' => false,
            'message' => 'Something went wrong. Please try again.',
        ]);
        foreach (['SQLSTATE', 'Integrity constraint', 'conversation_members', 'foreign key'] as $leak) {
            $this->assertStringNotContainsStringIgnoringCase($leak, $response->getContent());
        }
    }

    #[Test]
    public function test_finding_5_only_a_channel_admin_can_resolve_a_request(): void
    {
        $admin = $this->makeAccount();
        $requester = $this->makeAccount();
        $bystander = $this->makeAccount();
        $channel = $this->approvalChannel($admin);

        $requestId = $this->askToJoin($requester, $channel);

        $this->actingAs($bystander, 'sanctum')
            ->postJson(self::BASE . "/{$channel->id}/join-requests/{$requestId}/approve")
            ->assertStatus(403)
            ->assertExactJson(['success' => false, 'message' => 'Permission denied.']);
        $this->actingAs($bystander, 'sanctum')
            ->postJson(self::BASE . "/{$channel->id}/join-requests/{$requestId}/decline")
            ->assertStatus(403);

        $this->assertSame('pending', DB::table('channel_join_requests')->where('id', $requestId)->value('status'));
        $this->assertSame(0, $this->memberRowCount($channel, $requester));
    }
}
