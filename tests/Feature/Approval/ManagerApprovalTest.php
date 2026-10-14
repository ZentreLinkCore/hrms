<?php

namespace Tests\Feature\Approval;

use App\Actions\Shift\AssertRosterUnlockedAction;
use App\Models\Account;
use App\Models\PayPeriod;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\Test;
use Tests\Feature\DisposableDatabaseTestCase;

/**
 * POST /api/manager/approveRequest (ApprovalRequestController::store -> ProcessApprovalDecisionHandler):
 * the payroll-affecting approve / decline of leave, overtime, change-shift, official-business and
 * adjustment applications. One test per rule of the handler, through the real endpoint, on a disposable
 * database: single and batch shapes, the two-tier flow with its 403 / 409 / 422 answers, the locked pay
 * period and the locked roster of a change-shift request.
 */
class ManagerApprovalTest extends DisposableDatabaseTestCase
{
    private const URL = '/api/manager/approveRequest';
    private const DATE = '2026-10-05';

    private Account $employee;
    private Account $tierOne;
    private Account $tierTwo;
    private Account $outsider;

    protected function setUp(): void
    {
        parent::setUp();

        AssertRosterUnlockedAction::clearCache();

        $this->employee = $this->makeAccount();
        $this->tierOne = $this->makeAccount(['role_access' => 2]);
        $this->tierTwo = $this->makeAccount(['role_access' => 2]);
        $this->outsider = $this->makeAccount(['role_access' => 2]);
    }

    protected function tearDown(): void
    {
        AssertRosterUnlockedAction::clearCache();

        parent::tearDown();
    }

    // ──────────────────────────────── fixtures ────────────────────────────────

    private function tier(int $order, Account $approver, int $status = 0, array $subApprovers = []): array
    {
        return ['order' => $order, 'approver' => $approver->id, 'status' => $status, 'sub_approver' => $subApprovers];
    }

    private function makeLeave(array $tiers, string $date = self::DATE): int
    {
        return (int) DB::table('app_leave')->insertGetId([
            'docnumber'  => 'LV-' . $this->nextSequence(),
            'idacct'     => $this->employee->id,
            'date'       => $date,
            'approvers'  => json_encode($tiers),
            'status'     => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function makeShiftRequest(array $tiers, string $date = self::DATE, int $newShiftId = 7): int
    {
        return (int) DB::table('app_shift')->insertGetId([
            'docnumber'  => 'CS-' . $this->nextSequence(),
            'idacct'     => $this->employee->id,
            'oldshiftid' => 3,
            'newshiftid' => $newShiftId,
            'date'       => $date,
            'approvers'  => json_encode($tiers),
            'status'     => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function lockPeriod(int $trackingStatus = 1): PayPeriod
    {
        return PayPeriod::create([
            'period'            => 202610,
            'period_start'      => '2026-10-01',
            'period_end'        => '2026-10-15',
            'paydate'           => '2026-10-20',
            'month_end'         => '2026-10-31',
            'year_end'          => 2026,
            'tk_process_status' => $trackingStatus,
        ]);
    }

    private function approve(Account $as, array $payload)
    {
        return $this->actingAs($as, 'sanctum')->postJson(self::URL, $payload);
    }

    private function row(string $table, int $id): object
    {
        return DB::table($table)->where('id', $id)->first();
    }

    /** tier order => tier status */
    private function tiers(string $table, int $id): array
    {
        return collect(json_decode($this->row($table, $id)->approvers, true))->pluck('status', 'order')->all();
    }

    // ───────────────────────────── single approve / decline ─────────────────────────────

    #[Test]
    public function the_approver_of_a_single_tier_request_approves_it(): void
    {
        $id = $this->makeLeave([$this->tier(1, $this->tierOne)]);

        $this->approve($this->tierOne, ['id' => $id, 'alias' => 'leave'])
            ->assertOk()
            ->assertExactJson(['results' => [
                ['id' => $id, 'alias' => 'leave', 'status' => 'success', 'message' => 'Leave request updated successfully'],
            ]]);

        $row = $this->row('app_leave', $id);
        $this->assertSame(1, (int) $row->status);
        $this->assertNotNull($row->date_approve);
        $this->assertSame([1 => 1], $this->tiers('app_leave', $id));
    }

    #[Test]
    public function the_data_list_shape_with_one_item_behaves_like_the_single_shape(): void
    {
        $id = $this->makeLeave([$this->tier(1, $this->tierOne)]);

        $this->approve($this->tierOne, ['data' => [['id' => $id, 'alias' => 'leave']], 'status' => 1])
            ->assertOk()
            ->assertJsonPath('results.0.status', 'success');

        $this->assertSame(1, (int) $this->row('app_leave', $id)->status);
    }

    #[Test]
    public function a_decline_records_who_when_and_why_and_marks_no_tier_approved(): void
    {
        $id = $this->makeLeave([$this->tier(1, $this->tierOne), $this->tier(2, $this->tierTwo)]);

        $this->approve($this->tierOne, ['id' => $id, 'alias' => 'leave', 'status' => 2, 'cancel_reason' => 'Not enough cover'])
            ->assertOk()
            ->assertJsonPath('results.0.status', 'success');

        $row = $this->row('app_leave', $id);
        $this->assertSame(2, (int) $row->status);
        $this->assertSame((int) $this->tierOne->id, (int) $row->cancelby);
        $this->assertSame('Not enough cover', $row->cancel_reason);
        $this->assertNotNull($row->cancel_at);
        $this->assertNull($row->date_approve);
        $this->assertSame([1 => 0, 2 => 0], $this->tiers('app_leave', $id));
    }

    #[Test]
    public function a_sub_approver_of_the_current_tier_can_decide_for_the_main_approver(): void
    {
        $substitute = $this->makeAccount(['role_access' => 2]);
        $id = $this->makeLeave([$this->tier(1, $this->tierOne, 0, [$substitute->id])]);

        $this->approve($substitute, ['id' => $id, 'alias' => 'leave'])->assertOk()->assertJsonPath('results.0.status', 'success');

        $this->assertSame(1, (int) $this->row('app_leave', $id)->status);
    }

    #[Test]
    public function an_account_that_is_not_the_current_approver_is_refused_with_403(): void
    {
        $id = $this->makeLeave([$this->tier(1, $this->tierOne)]);

        $this->approve($this->outsider, ['id' => $id, 'alias' => 'leave'])
            ->assertStatus(403)
            ->assertExactJson(['message' => 'You are not authorized to act on this request.']);
        $this->approve($this->employee, ['id' => $id, 'alias' => 'leave', 'status' => 2])->assertStatus(403);

        $row = $this->row('app_leave', $id);
        $this->assertSame(0, (int) $row->status);
        $this->assertNull($row->cancelby);
        $this->assertSame([1 => 0], $this->tiers('app_leave', $id));
    }

    // ───────────────────────────── the two-tier flow ─────────────────────────────

    #[Test]
    public function a_two_tier_request_is_finalised_only_after_both_tiers_in_order(): void
    {
        $id = $this->makeLeave([$this->tier(1, $this->tierOne), $this->tier(2, $this->tierTwo)]);

        // Tier 2 cannot jump the queue.
        $this->approve($this->tierTwo, ['id' => $id, 'alias' => 'leave'])
            ->assertStatus(403)
            ->assertExactJson(['message' => 'You are not authorized to act on this request.']);
        $this->assertSame([1 => 0, 2 => 0], $this->tiers('app_leave', $id));

        // Tier 1 approves: the request moves on to tier 2 and is still pending.
        $this->approve($this->tierOne, ['id' => $id, 'alias' => 'leave'])->assertOk()->assertJsonPath('results.0.status', 'success');
        $row = $this->row('app_leave', $id);
        $this->assertSame(0, (int) $row->status, 'a tier-1 approval does not finalise a two-tier request');
        $this->assertNull($row->date_approve);
        $this->assertSame([1 => 1, 2 => 0], $this->tiers('app_leave', $id));

        // Tier 1 cannot act again on tier 2's turn.
        $this->approve($this->tierOne, ['id' => $id, 'alias' => 'leave'])->assertStatus(403);
        $this->assertSame([1 => 1, 2 => 0], $this->tiers('app_leave', $id));

        // Tier 2 approves: now it is final.
        $this->approve($this->tierTwo, ['id' => $id, 'alias' => 'leave'])->assertOk()->assertJsonPath('results.0.status', 'success');
        $row = $this->row('app_leave', $id);
        $this->assertSame(1, (int) $row->status);
        $this->assertNotNull($row->date_approve);
        $this->assertSame([1 => 1, 2 => 1], $this->tiers('app_leave', $id));
    }

    #[Test]
    public function a_processed_request_answers_409_and_is_left_alone(): void
    {
        $approved = $this->makeLeave([$this->tier(1, $this->tierOne)]);
        $this->approve($this->tierOne, ['id' => $approved, 'alias' => 'leave'])->assertOk();

        $this->approve($this->tierOne, ['id' => $approved, 'alias' => 'leave'])
            ->assertStatus(409)
            ->assertExactJson(['message' => 'This request has already been processed.']);
        $this->approve($this->tierOne, ['id' => $approved, 'alias' => 'leave', 'status' => 2])->assertStatus(409);
        $this->assertSame(1, (int) $this->row('app_leave', $approved)->status);

        $declined = $this->makeLeave([$this->tier(1, $this->tierOne)]);
        $this->approve($this->tierOne, ['id' => $declined, 'alias' => 'leave', 'status' => 2])->assertOk();
        $this->approve($this->tierOne, ['id' => $declined, 'alias' => 'leave'])->assertStatus(409);
        $this->assertSame(2, (int) $this->row('app_leave', $declined)->status);
    }

    // ───────────────────────────── 422 shapes ─────────────────────────────

    #[Test]
    public function an_unknown_application_an_unknown_alias_and_a_missing_id_answer_422(): void
    {
        $this->approve($this->tierOne, ['id' => 987654, 'alias' => 'leave'])
            ->assertStatus(422)
            ->assertExactJson(['message' => 'Leave request not found']);

        $this->approve($this->tierOne, ['id' => 1, 'alias' => 'zzz'])
            ->assertStatus(422)
            ->assertExactJson(['message' => 'Zzz request not found']);

        // No id: the alias still names the request that was not found.
        $this->approve($this->tierOne, ['data' => [['alias' => 'leave']]])
            ->assertStatus(422)
            ->assertExactJson(['message' => 'Leave request not found']);

        // Neither an alias nor an id.
        $this->approve($this->tierOne, ['data' => [['status' => 1]]])
            ->assertStatus(422)
            ->assertExactJson(['message' => 'Invalid alias or ID']);
    }

    #[Test]
    public function a_request_without_any_data_answers_400(): void
    {
        $this->approve($this->tierOne, [])->assertStatus(400)->assertExactJson(['message' => 'No data provided']);
        $this->approve($this->tierOne, ['data' => []])->assertStatus(400);
    }

    #[Test]
    public function a_request_inside_a_locked_pay_period_answers_422_and_nothing_changes(): void
    {
        $this->lockPeriod();
        $id = $this->makeLeave([$this->tier(1, $this->tierOne)], '2026-10-05');

        $this->approve($this->tierOne, ['id' => $id, 'alias' => 'leave'])
            ->assertStatus(422)
            ->assertExactJson(['message' => 'Cannot submit roster changes for a locked pay period.']);

        $row = $this->row('app_leave', $id);
        $this->assertSame(0, (int) $row->status);
        $this->assertNull($row->date_approve);
        $this->assertSame([1 => 0], $this->tiers('app_leave', $id));

        // Outside the locked window the same request goes through.
        DB::table('app_leave')->where('id', $id)->update(['date' => '2026-11-03']);
        $this->approve($this->tierOne, ['id' => $id, 'alias' => 'leave'])->assertOk();
        $this->assertSame(1, (int) $this->row('app_leave', $id)->status);
    }

    // ───────────────────────────── change shift: the roster lock ─────────────────────────────

    #[Test]
    public function an_approved_change_shift_request_updates_the_timesheet_of_that_day(): void
    {
        $id = $this->makeShiftRequest([$this->tier(1, $this->tierOne)], self::DATE, 7);

        $this->approve($this->tierOne, ['id' => $id, 'alias' => 'cs'])
            ->assertOk()
            ->assertExactJson(['results' => [
                ['id' => $id, 'alias' => 'cs', 'status' => 'success', 'message' => 'Cs request updated successfully'],
            ]]);

        $this->assertSame(1, (int) $this->row('app_shift', $id)->status);
        $timesheet = DB::table('timesheet')->where('idacct', $this->employee->id)->where('date', self::DATE)->first();
        $this->assertNotNull($timesheet, 'the timesheet of that day was created');
        $this->assertSame(7, (int) $timesheet->idshift);
        $this->assertSame('Monday', $timesheet->day);
    }

    #[Test]
    public function a_change_shift_request_is_refused_in_a_locked_pay_period_and_writes_no_timesheet(): void
    {
        $this->lockPeriod();
        $id = $this->makeShiftRequest([$this->tier(1, $this->tierOne)]);

        $this->approve($this->tierOne, ['id' => $id, 'alias' => 'cs'])
            ->assertStatus(422)
            ->assertJson(['message' => 'Cannot submit roster changes for a locked pay period.']);

        $this->assertSame(0, (int) $this->row('app_shift', $id)->status);
        $this->assertSame(0, DB::table('timesheet')->where('idacct', $this->employee->id)->count());
    }

    #[Test]
    public function a_change_shift_request_is_refused_when_the_employees_unit_roster_is_locked(): void
    {
        $period = $this->lockPeriod(0); // open for timekeeping, but the unit's roster is locked
        $unitId = (int) DB::table('units')->insertGetId([
            'name' => 'Kitchen', 'unittype' => 1, 'status' => 1, 'created_at' => now(), 'updated_at' => now(),
        ]);
        DB::table('accountjob')->insert([
            'idacct' => $this->employee->id, 'unitid' => $unitId, 'created_at' => now(), 'updated_at' => now(),
        ]);
        DB::table('roster_unit_lock')->insert([
            'idunit' => $unitId, 'idpayperiod' => $period->id, 'is_locked' => 1, 'lock_source' => 'manual',
            'created_at' => now(), 'updated_at' => now(),
        ]);
        $id = $this->makeShiftRequest([$this->tier(1, $this->tierOne)]);

        $response = $this->approve($this->tierOne, ['id' => $id, 'alias' => 'cs']);

        $response->assertStatus(422);
        $this->assertStringContainsString('Duty roster for Kitchen is locked for the period 2026-10-01 to 2026-10-15', $response->json('message'));
        $this->assertSame(0, (int) $this->row('app_shift', $id)->status);
        $this->assertSame(0, DB::table('timesheet')->where('idacct', $this->employee->id)->count());
    }

    // ───────────────────────────── batch ─────────────────────────────

    #[Test]
    public function a_batch_answers_one_item_per_request_with_successes_and_errors(): void
    {
        $this->lockPeriod(); // 2026-10-01 .. 2026-10-15 is closed
        $ok = $this->makeLeave([$this->tier(1, $this->tierOne)], '2026-11-03');
        $notMine = $this->makeLeave([$this->tier(1, $this->tierTwo)], '2026-11-03');
        $already = $this->makeLeave([$this->tier(1, $this->tierOne)], '2026-11-03');
        DB::table('app_leave')->where('id', $already)->update(['status' => 1]);
        $locked = $this->makeLeave([$this->tier(1, $this->tierOne)], '2026-10-10');

        $response = $this->approve($this->tierOne, ['data' => [
            ['id' => $notMine, 'alias' => 'leave'],
            ['id' => 987654, 'alias' => 'leave'],
            ['id' => $already, 'alias' => 'leave'],
            ['id' => 1, 'alias' => 'zzz'],
            ['id' => $locked, 'alias' => 'leave'],
            ['status' => 1],
        ]]);

        $response->assertOk();
        $results = $response->json('results');
        $this->assertCount(6, $results);
        $this->assertSame(['error', 'error', 'error', 'error', 'error', 'error'], array_column($results, 'status'));
        $this->assertSame('You are not authorized to act on this request.', $results[0]['message']);
        $this->assertSame('Leave request not found', $results[1]['message']);
        $this->assertSame('This request has already been processed.', $results[2]['message']);
        $this->assertSame('Zzz request not found', $results[3]['message']);
        $this->assertSame('Cannot submit roster changes for a locked pay period.', $results[4]['message']);
        $this->assertSame('Invalid alias or ID', $results[5]['message']);
        $this->assertSame($notMine, $results[0]['id']);

        // A batch that mixes outcomes: the good ones are applied, the bad ones reported.
        DB::table('app_leave')->where('id', $locked)->update(['date' => '2026-11-10']);
        $mixed = $this->approve($this->tierOne, ['data' => [
            ['id' => $ok, 'alias' => 'leave'],
            ['id' => $notMine, 'alias' => 'leave'],
            ['id' => $locked, 'alias' => 'leave', 'status' => 2, 'cancel_reason' => 'Duplicate'],
        ]])->assertOk();

        $this->assertSame(['success', 'error', 'success'], array_column($mixed->json('results'), 'status'));
        $this->assertSame(1, (int) $this->row('app_leave', $ok)->status);
        $this->assertSame(0, (int) $this->row('app_leave', $notMine)->status);
        $locked = $this->row('app_leave', $locked);
        $this->assertSame(2, (int) $locked->status, 'a per-item status overrides the batch status');
        $this->assertSame('Duplicate', $locked->cancel_reason);
    }

    #[Test]
    public function a_failing_item_in_a_batch_does_not_roll_back_the_items_before_it(): void
    {
        $first = $this->makeLeave([$this->tier(1, $this->tierOne)]);
        $second = $this->makeLeave([$this->tier(1, $this->tierTwo)]);

        $this->approve($this->tierOne, ['data' => [
            ['id' => $first, 'alias' => 'leave'],
            ['id' => $second, 'alias' => 'leave'],
        ]])->assertOk()->assertJsonPath('results.0.status', 'success')->assertJsonPath('results.1.status', 'error');

        $this->assertSame(1, (int) $this->row('app_leave', $first)->status);
        $this->assertSame(0, (int) $this->row('app_leave', $second)->status);
    }
}
