<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\Timesheet;
use App\Queries\Timesheet\GetLastPunchQuery;
use Carbon\Carbon;
use PHPUnit\Framework\Attributes\Test;

/**
 * The attendance cooldown reads the employee's latest punch from the timesheet's date and time
 * columns. These cover its boundaries: midnight, the one-day look-back, a punch later than the
 * reference moment, and the time zone the stored wall-clock time is read in.
 */
class GetLastPunchQueryTest extends DisposableDatabaseTestCase
{
    private function timesheet(Account $account, array $columns): Timesheet
    {
        $date = $columns['date_in'] ?? $columns['date_out'] ?? '2026-10-14';

        return Timesheet::create(['idacct' => $account->id, 'date' => $date, 'day' => Carbon::parse($date)->format('l'), 'idshift' => 0] + $columns);
    }

    private function lastPunch(Account $account, Carbon $at): ?Carbon
    {
        return GetLastPunchQuery::execute(['account_id' => $account->id, 'at' => $at]);
    }

    #[Test]
    public function a_punch_just_before_midnight_is_the_last_punch_for_a_moment_just_after_it(): void
    {
        $account = $this->makeAccount();
        $this->timesheet($account, ['date_in' => '2026-10-14', 'timein' => '23:59:30']);

        $at = Carbon::parse('2026-10-15 00:00:10', 'Asia/Manila');
        $last = $this->lastPunch($account, $at);

        $this->assertNotNull($last);
        $this->assertSame('2026-10-14 23:59:30', $last->format('Y-m-d H:i:s'));
        $this->assertSame(40, $at->getTimestamp() - $last->getTimestamp());
    }

    #[Test]
    public function the_latest_of_the_four_in_out_pairs_wins(): void
    {
        $account = $this->makeAccount();
        $this->timesheet($account, [
            'date_in'   => '2026-10-14', 'timein'   => '08:00:00',
            'date_out'  => '2026-10-14', 'timeout'  => '12:00:00',
            'date_in2'  => '2026-10-14', 'timein2'  => '13:00:00',
            'date_out2' => '2026-10-14', 'timeout2' => '17:30:00',
        ]);

        $last = $this->lastPunch($account, Carbon::parse('2026-10-14 18:00:00', 'Asia/Manila'));

        $this->assertSame('2026-10-14 17:30:00', $last->format('Y-m-d H:i:s'));
    }

    #[Test]
    public function a_punch_later_than_the_reference_moment_is_ignored(): void
    {
        $account = $this->makeAccount();
        $this->timesheet($account, [
            'date_in'  => '2026-10-14', 'timein'  => '08:00:00',
            'date_out' => '2026-10-14', 'timeout' => '12:00:30',
        ]);

        // A delayed punch stamped 11:59:00 is judged against the 08:00:00 time in, not the 12:00:30 out.
        $this->assertSame(
            '2026-10-14 08:00:00',
            $this->lastPunch($account, Carbon::parse('2026-10-14 11:59:00', 'Asia/Manila'))->format('Y-m-d H:i:s')
        );

        // Before the first punch of the day there is nothing to compare with.
        $this->assertNull($this->lastPunch($account, Carbon::parse('2026-10-14 07:59:59', 'Asia/Manila')));
    }

    #[Test]
    public function a_punch_at_the_reference_moment_itself_counts(): void
    {
        $account = $this->makeAccount();
        $this->timesheet($account, ['date_in' => '2026-10-14', 'timein' => '08:00:00']);

        $last = $this->lastPunch($account, Carbon::parse('2026-10-14 08:00:00', 'Asia/Manila'));

        $this->assertNotNull($last);
        $this->assertSame('2026-10-14 08:00:00', $last->format('Y-m-d H:i:s'));
    }

    #[Test]
    public function only_punches_of_the_last_day_are_read(): void
    {
        $account = $this->makeAccount();
        $this->timesheet($account, ['date_in' => '2026-10-13', 'timein' => '23:59:30']);

        // The look-back starts at the previous calendar date of `at`: 2026-10-14 for 2026-10-15.
        $this->assertNull($this->lastPunch($account, Carbon::parse('2026-10-15 00:00:10', 'Asia/Manila')));
        $this->assertNotNull($this->lastPunch($account, Carbon::parse('2026-10-14 00:00:10', 'Asia/Manila')));
    }

    #[Test]
    public function the_stored_wall_clock_time_is_read_in_the_time_zone_of_the_reference_moment(): void
    {
        $account = $this->makeAccount();
        $this->timesheet($account, ['date_in' => '2026-10-14', 'timein' => '08:00:00']);

        $manila = $this->lastPunch($account, Carbon::parse('2026-10-14 09:00:00', 'Asia/Manila'));
        $utc = $this->lastPunch($account, Carbon::parse('2026-10-14 09:00:00', 'UTC'));

        $this->assertSame('Asia/Manila', $manila->getTimezone()->getName());
        $this->assertSame('UTC', $utc->getTimezone()->getName());
        $this->assertSame('2026-10-14T00:00:00+00:00', $manila->copy()->utc()->toIso8601String());
        $this->assertSame('2026-10-14T08:00:00+00:00', $utc->toIso8601String());
    }

    #[Test]
    public function another_employees_punches_and_unusable_input_give_nothing(): void
    {
        $account = $this->makeAccount();
        $other = $this->makeAccount();
        $this->timesheet($other, ['date_in' => '2026-10-14', 'timein' => '08:00:00']);
        $at = Carbon::parse('2026-10-14 08:00:30', 'Asia/Manila');

        $this->assertNull($this->lastPunch($account, $at));
        $this->assertNull(GetLastPunchQuery::execute(['account_id' => 0, 'at' => $at]));
        $this->assertNull(GetLastPunchQuery::execute(['account_id' => $other->id, 'at' => '2026-10-14 08:00:30']));
        $this->assertNull(GetLastPunchQuery::execute(['account_id' => $other->id]));
        $this->assertNotNull($this->lastPunch($other, $at));
    }
}
