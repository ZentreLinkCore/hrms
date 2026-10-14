<?php

namespace Tests\Feature\Messages;

use App\Models\Account;
use App\Models\Conversation;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\Test;

/**
 * Join requests that race: a double tap on "request to join" must answer "requested" (not 500), and a
 * request can be resolved once - a second admin, or the same one twice, gets 409 and nothing changes.
 *
 * channel_join_requests is unique on (conversation_id, account_id, status).
 */
class JoinRequestRaceTest extends MessagesFeatureTestCase
{
    private const BASE = '/api/employee/messages/conversations';

    private Account $admin;
    private Account $otherAdmin;
    private Account $requester;
    private Conversation $channel;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = $this->makeAccount();
        $this->otherAdmin = $this->makeAccount();
        $this->requester = $this->makeAccount();
        $this->channel = $this->makeConversation(
            ['name' => 'Gatekept', 'type' => 'channel', 'is_private' => false, 'requires_approval' => true, 'created_by' => $this->admin->id],
            [$this->admin->id, $this->otherAdmin->id]
        );
        DB::table('conversation_members')->where('conversation_id', $this->channel->id)->where('account_id', $this->otherAdmin->id)->update(['is_admin' => 1]);
    }

    private function join(Account $as)
    {
        return $this->actingAs($as, 'sanctum')->postJson(self::BASE . "/{$this->channel->id}/join");
    }

    private function resolve(Account $as, int $requestId, string $action)
    {
        return $this->actingAs($as, 'sanctum')->postJson(self::BASE . "/{$this->channel->id}/join-requests/{$requestId}/{$action}");
    }

    private function pendingRequestId(): int
    {
        $this->join($this->requester)->assertOk();

        return (int) DB::table('channel_join_requests')
            ->where('conversation_id', $this->channel->id)
            ->where('account_id', $this->requester->id)
            ->where('status', 'pending')
            ->value('id');
    }

    private function requestStatus(int $requestId): string
    {
        return (string) DB::table('channel_join_requests')->where('id', $requestId)->value('status');
    }

    private function pendingCount(): int
    {
        return DB::table('channel_join_requests')
            ->where('conversation_id', $this->channel->id)
            ->where('account_id', $this->requester->id)
            ->where('status', 'pending')
            ->count();
    }

    /** Run $race once, just before the first statement that matches $sqlStart is executed. */
    private function beforeFirst(string $sqlStart, \Closure $race): void
    {
        $fired = false;
        DB::beforeExecuting(function ($query) use (&$fired, $sqlStart, $race) {
            if ($fired || !str_starts_with(strtolower($query), strtolower($sqlStart))) {
                return;
            }
            $fired = true;
            $race();
        });
    }

    // ───────────────────────────── asking to join ─────────────────────────────

    #[Test]
    public function asking_twice_answers_requested_both_times_and_keeps_one_pending_row(): void
    {
        $this->join($this->requester)->assertOk()->assertJson(['success' => true, 'requires_approval' => true, 'has_pending_join_request' => true]);
        $this->join($this->requester)->assertOk()->assertJson(['success' => true, 'requires_approval' => true, 'has_pending_join_request' => true]);

        $this->assertSame(1, $this->pendingCount());
        $this->assertSame(0, $this->memberRowCount($this->channel, $this->requester));
    }

    #[Test]
    public function the_loser_of_a_simultaneous_first_request_still_gets_requested_not_500(): void
    {
        // The other tap inserts its pending row between this request's check and its insert.
        $this->beforeFirst('insert into `channel_join_requests`', function () {
            DB::table('channel_join_requests')->insert([
                'conversation_id' => $this->channel->id,
                'account_id'      => $this->requester->id,
                'status'          => 'pending',
                'created_at'      => now(),
                'updated_at'      => now(),
            ]);
        });

        $response = $this->join($this->requester);

        $response->assertOk()->assertJson(['success' => true, 'requires_approval' => true, 'has_pending_join_request' => true]);
        $this->assertStringNotContainsString('SQLSTATE', $response->getContent());
        $this->assertSame(1, $this->pendingCount(), 'one pending row, the winner\'s');
    }

    // ───────────────────────────── resolving a request ─────────────────────────────

    #[Test]
    public function a_pending_request_is_approved_once_and_a_second_approve_answers_409(): void
    {
        $requestId = $this->pendingRequestId();

        $this->resolve($this->admin, $requestId, 'approve')->assertOk()->assertExactJson(['success' => true, 'message' => 'Join request approved.']);
        $this->assertSame('approved', $this->requestStatus($requestId));
        $this->assertSame(1, $this->memberRowCount($this->channel, $this->requester));
        $events = DB::table('messages')->where('conversation_id', $this->channel->id)->whereNotNull('system_event')->count();

        $this->resolve($this->otherAdmin, $requestId, 'approve')->assertStatus(409)->assertJson(['success' => false]);

        $this->assertSame('approved', $this->requestStatus($requestId));
        $this->assertSame((int) $this->admin->id, (int) DB::table('channel_join_requests')->where('id', $requestId)->value('reviewed_by'), 'the first reviewer stays on record');
        $this->assertSame(1, $this->memberRowCount($this->channel, $this->requester));
        $this->assertSame($events, DB::table('messages')->where('conversation_id', $this->channel->id)->whereNotNull('system_event')->count(), 'no second "joined" event');
    }

    #[Test]
    public function approving_a_declined_request_answers_409_and_adds_nobody(): void
    {
        $requestId = $this->pendingRequestId();
        $this->resolve($this->admin, $requestId, 'decline')->assertOk();

        $this->resolve($this->otherAdmin, $requestId, 'approve')->assertStatus(409)->assertJson(['success' => false]);

        $this->assertSame('declined', $this->requestStatus($requestId));
        $this->assertSame(0, $this->memberRowCount($this->channel, $this->requester));
    }

    #[Test]
    public function declining_an_approved_request_answers_409_and_keeps_the_member_and_the_status(): void
    {
        $requestId = $this->pendingRequestId();
        $this->resolve($this->admin, $requestId, 'approve')->assertOk();

        $this->resolve($this->otherAdmin, $requestId, 'decline')->assertStatus(409)->assertJson(['success' => false]);

        $this->assertSame('approved', $this->requestStatus($requestId));
        $this->assertSame(1, $this->memberRowCount($this->channel, $this->requester));
    }

    #[Test]
    public function declining_twice_answers_409_the_second_time(): void
    {
        $requestId = $this->pendingRequestId();

        $this->resolve($this->admin, $requestId, 'decline')->assertOk();
        $this->resolve($this->admin, $requestId, 'decline')->assertStatus(409);

        $this->assertSame('declined', $this->requestStatus($requestId));
    }

    #[Test]
    public function two_admins_resolving_at_once_leave_one_outcome_and_the_loser_adds_nobody(): void
    {
        $requestId = $this->pendingRequestId();

        // The other admin declines between this approve's checks and its status write.
        $this->beforeFirst('update `channel_join_requests` set `status` = ?', function () use ($requestId) {
            DB::table('channel_join_requests')->where('id', $requestId)->update(['status' => 'declined', 'reviewed_by' => $this->otherAdmin->id]);
        });

        $this->resolve($this->admin, $requestId, 'approve')->assertStatus(409)->assertJson(['success' => false]);

        // The simulated competitor shares this test's connection, so its write rolls back with the loser's
        // transaction; what matters is that the losing approve wrote nothing.
        $this->assertNotSame('approved', $this->requestStatus($requestId), 'the losing approve did not mark the request approved');
        $this->assertNotSame((int) $this->admin->id, (int) DB::table('channel_join_requests')->where('id', $requestId)->value('reviewed_by'));
        $this->assertSame(0, $this->memberRowCount($this->channel, $this->requester), 'the losing approve rolled its member row back');
    }

    #[Test]
    public function an_unknown_request_still_answers_404_and_a_non_admin_403(): void
    {
        $requestId = $this->pendingRequestId();

        $this->resolve($this->admin, 987654, 'approve')->assertStatus(404);
        $this->resolve($this->requester, $requestId, 'approve')->assertStatus(403);
        $this->resolve($this->requester, $requestId, 'decline')->assertStatus(403);

        $this->assertSame('pending', $this->requestStatus($requestId));
    }
}
