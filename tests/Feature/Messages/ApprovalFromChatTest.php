<?php

namespace Tests\Feature\Messages;

use App\Models\Account;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\PayPeriod;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\Test;

/**
 * Code review finding #9: the chat card's approve/decline endpoint wrote every approval tier and the
 * application's status in one call, with no transaction, no row lock and no pay-period check, and wrote any
 * `status` word other than "Approved" (for example "Pending") as a decline. A tier-1 approver could finalise a
 * multi-tier request and skip HR. The manager portal's rules must hold for the chat card too.
 */
class ApprovalFromChatTest extends MessagesFeatureTestCase
{
    private const DOCNUMBER = 'LV-2026-0001';
    private const LEAVE_DATE = '2026-10-05';
    private const WAITING = 'Your approval was recorded. The request is waiting for the next approver.';

    private Account $employee;
    private Account $tierOne;   // approver of tier 1
    private Account $tierTwo;   // approver of tier 2 (HR)
    private Conversation $channel;

    protected function setUp(): void
    {
        parent::setUp();

        $this->employee = $this->makeAccount();
        $this->tierOne = $this->makeAccount(['role_access' => 2]);
        $this->tierTwo = $this->makeAccount(['role_access' => 2]);

        $this->channel = $this->makeConversation(
            ['name' => 'Leave desk', 'type' => 'channel', 'is_private' => false],
            [$this->employee->id, $this->tierOne->id, $this->tierTwo->id]
        );
    }

    /** One approval tier as the application stores it. */
    private function tier(int $order, Account $approver, int $status = 0, array $subApprovers = []): array
    {
        return ['order' => $order, 'approver' => $approver->id, 'status' => $status, 'sub_approver' => $subApprovers];
    }

    /** A pending leave application, returns its id. */
    private function makeLeave(array $tiers, string $date = self::LEAVE_DATE): int
    {
        return (int) DB::table('app_leave')->insertGetId([
            'docnumber'  => self::DOCNUMBER,
            'idacct'     => $this->employee->id,
            'date'       => $date,
            'approvers'  => json_encode($tiers),
            'status'     => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /** The chat card the employee posted for the application. */
    private function makeCard(): Message
    {
        return Message::create([
            'conversation_id'            => $this->channel->id,
            'sender_id'                  => $this->employee->id,
            'text'                       => 'Please approve my leave',
            'linked_ticket_id'           => self::DOCNUMBER,
            'linked_ticket_type'         => 'leave',
            'linked_ticket_title'        => 'Leave request',
            'linked_ticket_status'       => 'Pending',
            'linked_ticket_status_color' => 'warning',
            'linked_ticket_data'         => ['status' => 'Pending', 'statusColor' => 'warning'],
        ]);
    }

    private function decide(Account $approver, Message $card, array $payload = ['status' => 'Approved'])
    {
        return $this->actingAs($approver, 'sanctum')->postJson(
            "/api/employee/messages/conversations/{$this->channel->id}/messages/{$card->id}/ticket-status",
            $payload
        );
    }

    private function leaveRow(int $id): object
    {
        return DB::table('app_leave')->where('id', $id)->first();
    }

    /** tier order => tier status, as stored on the application. */
    private function tierStatuses(int $leaveId): array
    {
        return collect(json_decode($this->leaveRow($leaveId)->approvers, true))->pluck('status', 'order')->all();
    }

    private function cardStatus(Message $card): ?string
    {
        return Message::whereKey($card->id)->value('linked_ticket_status');
    }

    #[Test]
    public function test_finding_9_a_tier_one_approver_only_advances_their_own_tier_of_a_two_tier_request(): void
    {
        $leaveId = $this->makeLeave([$this->tier(1, $this->tierOne), $this->tier(2, $this->tierTwo)]);
        $card = $this->makeCard();

        $response = $this->decide($this->tierOne, $card);

        $response->assertOk()->assertJson([
            'success' => true,
            'message' => self::WAITING,
            'data'    => ['message_id' => $card->id, 'linked_ticket_id' => self::DOCNUMBER, 'linked_ticket_status' => 'Pending'],
        ]);

        // The application is NOT finalised: tier 1 is done, tier 2 (HR) is still to decide.
        $row = $this->leaveRow($leaveId);
        $this->assertSame(0, (int) $row->status, 'a tier-1 approver must not finalise a two-tier request');
        $this->assertNull($row->date_approve);
        $this->assertSame([1 => 1, 2 => 0], $this->tierStatuses($leaveId));

        // The card follows the application: it does not claim "Approved" yet.
        $this->assertSame('Pending', $this->cardStatus($card));
    }

    #[Test]
    public function test_finding_9_two_sequential_approvers_each_advance_only_their_own_tier(): void
    {
        $leaveId = $this->makeLeave([$this->tier(1, $this->tierOne), $this->tier(2, $this->tierTwo)]);
        $card = $this->makeCard();

        // Tier 2 cannot jump the queue.
        $this->decide($this->tierTwo, $card)
            ->assertStatus(403)
            ->assertExactJson(['success' => false, 'message' => 'Only the approver of this application can change its status.']);
        $this->assertSame([1 => 0, 2 => 0], $this->tierStatuses($leaveId));

        // Tier 1 approves.
        $this->decide($this->tierOne, $card)->assertOk()->assertJson(['message' => self::WAITING]);
        $this->assertSame([1 => 1, 2 => 0], $this->tierStatuses($leaveId));
        $this->assertSame(0, (int) $this->leaveRow($leaveId)->status);

        // Tier 1 cannot act again on tier 2's turn.
        $this->decide($this->tierOne, $card)
            ->assertStatus(403)
            ->assertExactJson(['success' => false, 'message' => 'Only the approver of this application can change its status.']);
        $this->assertSame([1 => 1, 2 => 0], $this->tierStatuses($leaveId));

        // Tier 2 approves: now, and only now, the application and the card are Approved.
        $final = $this->decide($this->tierTwo, $card);
        $final->assertOk()->assertJson([
            'success' => true,
            'message' => 'Application request marked as Approved',
            'data'    => ['linked_ticket_status' => 'Approved', 'linked_ticket_status_color' => 'success'],
        ]);

        $row = $this->leaveRow($leaveId);
        $this->assertSame(1, (int) $row->status);
        $this->assertNotNull($row->date_approve);
        $this->assertSame([1 => 1, 2 => 1], $this->tierStatuses($leaveId));
        $this->assertSame('Approved', $this->cardStatus($card));
        $this->assertSame('Approved', Message::find($card->id)->linked_ticket_data['status']);

        // A decided application cannot be decided again.
        $this->decide($this->tierTwo, $card)->assertStatus(403);
        $this->assertSame(1, (int) $this->leaveRow($leaveId)->status);
    }

    #[Test]
    public function test_finding_9_a_single_tier_request_is_finalised_by_its_approver(): void
    {
        $leaveId = $this->makeLeave([$this->tier(1, $this->tierOne)]);
        $card = $this->makeCard();

        $this->decide($this->tierOne, $card)
            ->assertOk()
            ->assertJson(['success' => true, 'message' => 'Application request marked as Approved', 'data' => ['linked_ticket_status' => 'Approved']]);

        $this->assertSame(1, (int) $this->leaveRow($leaveId)->status);
        $this->assertSame([1 => 1], $this->tierStatuses($leaveId));
        $this->assertSame('Approved', $this->cardStatus($card));
    }

    #[Test]
    public function test_finding_9_a_sub_approver_of_the_current_tier_can_act_but_not_an_unrelated_account(): void
    {
        $substitute = $this->makeAccount(['role_access' => 2]);
        $leaveId = $this->makeLeave([$this->tier(1, $this->tierOne, 0, [$substitute->id])]);
        $card = $this->makeCard();

        $this->decide($this->employee, $card)->assertStatus(403);
        $this->assertSame(0, (int) $this->leaveRow($leaveId)->status);

        $this->decide($substitute, $card)->assertOk()->assertJson(['success' => true]);
        $this->assertSame(1, (int) $this->leaveRow($leaveId)->status);
    }

    #[Test]
    public function test_finding_9_a_status_that_is_not_approved_or_declined_is_rejected_and_writes_nothing(): void
    {
        $leaveId = $this->makeLeave([$this->tier(1, $this->tierOne), $this->tier(2, $this->tierTwo)]);
        $card = $this->makeCard();

        foreach (['Pending', 'pending', 'Cancelled', 'maybe'] as $word) {
            // Used to be written to the application as a decline (status = 2).
            $this->decide($this->tierOne, $card, ['status' => $word])
                ->assertStatus(422)
                ->assertExactJson(['success' => false, 'message' => 'Status must be Approved or Declined.']);

            $row = $this->leaveRow($leaveId);
            $this->assertSame(0, (int) $row->status, "'{$word}' must not change the application");
            $this->assertNull($row->cancelby);
            $this->assertNull($row->cancel_at);
            $this->assertSame([1 => 0, 2 => 0], $this->tierStatuses($leaveId));
            $this->assertSame('Pending', $this->cardStatus($card));
        }
    }

    #[Test]
    public function test_finding_9_a_decline_by_the_current_approver_finalises_as_declined_with_the_reason(): void
    {
        $leaveId = $this->makeLeave([$this->tier(1, $this->tierOne), $this->tier(2, $this->tierTwo)]);
        $card = $this->makeCard();

        $this->decide($this->tierOne, $card, ['status' => 'Declined', 'reason' => 'Not enough cover'])
            ->assertOk()
            ->assertJson([
                'success' => true,
                'message' => 'Application request marked as Declined',
                'data'    => ['linked_ticket_status' => 'Declined', 'linked_ticket_status_color' => 'error'],
            ]);

        $row = $this->leaveRow($leaveId);
        $this->assertSame(2, (int) $row->status);
        $this->assertSame((int) $this->tierOne->id, (int) $row->cancelby);
        $this->assertSame('Not enough cover', $row->cancel_reason);
        $this->assertNotNull($row->cancel_at);
        $this->assertSame([1 => 0, 2 => 0], $this->tierStatuses($leaveId), 'a decline does not mark any tier approved');
        $this->assertSame('Declined', $this->cardStatus($card));
    }

    #[Test]
    public function test_finding_9_a_locked_pay_period_refuses_the_approval_and_nothing_changes(): void
    {
        PayPeriod::create([
            'period'            => 202610,
            'period_start'      => '2026-10-01',
            'period_end'        => '2026-10-15',
            'paydate'           => '2026-10-20',
            'month_end'         => '2026-10-31',
            'year_end'          => 2026,
            'tk_process_status' => 1, // timekeeping closed
        ]);
        $leaveId = $this->makeLeave([$this->tier(1, $this->tierOne)], self::LEAVE_DATE);
        $card = $this->makeCard();

        $this->decide($this->tierOne, $card)
            ->assertStatus(422)
            ->assertExactJson(['success' => false, 'message' => 'Cannot submit roster changes for a locked pay period.']);

        $row = $this->leaveRow($leaveId);
        $this->assertSame(0, (int) $row->status, 'a locked pay period must not be approved into');
        $this->assertNull($row->date_approve);
        $this->assertSame([1 => 0], $this->tierStatuses($leaveId));
        $this->assertSame('Pending', $this->cardStatus($card));

        // The same request outside the locked window goes through.
        DB::table('app_leave')->where('id', $leaveId)->update(['date' => '2026-11-03']);
        $this->decide($this->tierOne, $card)->assertOk()->assertJson(['success' => true, 'data' => ['linked_ticket_status' => 'Approved']]);
        $this->assertSame(1, (int) $this->leaveRow($leaveId)->status);
    }

    #[Test]
    public function test_finding_9_an_open_pay_period_does_not_block_the_approval(): void
    {
        PayPeriod::create([
            'period'            => 202610,
            'period_start'      => '2026-10-01',
            'period_end'        => '2026-10-15',
            'paydate'           => '2026-10-20',
            'month_end'         => '2026-10-31',
            'year_end'          => 2026,
            'tk_process_status' => 0, // still open
        ]);
        $leaveId = $this->makeLeave([$this->tier(1, $this->tierOne)]);

        $this->decide($this->tierOne, $this->makeCard())->assertOk()->assertJson(['success' => true]);

        $this->assertSame(1, (int) $this->leaveRow($leaveId)->status);
    }

    #[Test]
    public function test_finding_9_the_card_is_found_by_its_document_number_and_a_missing_application_is_a_404(): void
    {
        $card = $this->makeCard(); // no application with this number exists

        $this->decide($this->tierOne, $card)
            ->assertStatus(404)
            ->assertExactJson(['success' => false, 'message' => 'Application not found.']);
    }
}
