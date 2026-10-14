<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\Timelog;
use App\Models\Timesheet;
use App\Models\UserBiometricDevice;
use Carbon\Carbon;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

class AttendancePunchCooldownTest extends DisposableDatabaseTestCase
{
    private const COOLDOWN_MESSAGE = 'Please wait a moment before recording another punch.';

    private string $originalTimezone;

    protected function setUp(): void
    {
        parent::setUp();

        $this->originalTimezone = date_default_timezone_get();
    }

    protected function tearDown(): void
    {
        date_default_timezone_set($this->originalTimezone);

        parent::tearDown();
    }

    /** Run the application in another time zone: the config key the controller reads and PHP's default zone. */
    private function useAppTimezone(string $timezone): void
    {
        config(['app.timezone' => $timezone]);
        date_default_timezone_set($timezone);
    }

    private function enrolledAccount(string ...$deviceIds): Account
    {
        $account = $this->makeAccount();

        foreach ($deviceIds ?: ['device-A'] as $deviceId) {
            UserBiometricDevice::create([
                'user_id'   => $account->id,
                'device_id' => $deviceId,
                'is_active' => true,
            ]);
        }

        return $account;
    }

    private function punch(Account $account, string $type, string $at, string $deviceId = 'device-A')
    {
        $this->travelTo(Carbon::parse($at));

        return $this->actingAs($account, 'sanctum')->postJson('/api/attendance/record', [
            'type'      => $type,
            'device_id' => $deviceId,
        ]);
    }

    /**
     * A punch carrying the client's own `timestamp`, the way the mobile app posts it
     * (`new Date().toISOString()`). The server clock is moved to $serverNow, in the app time zone.
     */
    private function punchWithTimestamp(Account $account, string $type, string $timestamp, ?string $serverNow = null, string $deviceId = 'device-A')
    {
        $this->travelTo(Carbon::parse($serverNow ?? '2026-10-14 12:00:00', config('app.timezone')));

        return $this->actingAs($account, 'sanctum')->postJson('/api/attendance/record', [
            'type'      => $type,
            'device_id' => $deviceId,
            'timestamp' => $timestamp,
        ]);
    }

    private function row(Account $account): Timesheet
    {
        return Timesheet::where('idacct', $account->id)->firstOrFail();
    }

    #[Test]
    public function a_second_time_in_inside_sixty_seconds_is_refused_with_the_cooldown_message(): void
    {
        $account = $this->enrolledAccount();

        $this->punch($account, 'time_in', '2026-10-14 08:00:00')->assertOk();

        $this->punch($account, 'time_in', '2026-10-14 08:00:30')
            ->assertStatus(400)
            ->assertExactJson(['status' => 400, 'message' => self::COOLDOWN_MESSAGE]);
        $this->punch($account, 'time_in', '2026-10-14 08:00:59')
            ->assertStatus(400)
            ->assertJson(['message' => self::COOLDOWN_MESSAGE]);

        $this->assertSame('08:00:00', $this->row($account)->timein);
        $this->assertSame(1, Timesheet::where('idacct', $account->id)->count());
    }

    #[Test]
    public function at_sixty_seconds_the_cooldown_has_passed_and_the_normal_rules_apply_again(): void
    {
        $account = $this->enrolledAccount();

        $this->punch($account, 'time_in', '2026-10-14 08:00:00')->assertOk();

        $this->punch($account, 'time_in', '2026-10-14 08:01:00')
            ->assertStatus(400)
            ->assertJson(['message' => 'Already timed in. Please time out first.']);
    }

    #[Test]
    public function a_time_out_later_than_sixty_seconds_after_the_time_in_still_works(): void
    {
        $account = $this->enrolledAccount();

        $this->punch($account, 'time_in', '2026-10-14 08:00:00')->assertOk();

        $this->punch($account, 'time_out', '2026-10-14 12:00:30')
            ->assertOk()
            ->assertJson(['message' => 'Time Out recorded successfully (12:00 PM).']);

        $row = $this->row($account);
        $this->assertSame('08:00:00', $row->timein);
        $this->assertSame('12:00:30', $row->timeout);
    }

    #[Test]
    public function a_repeated_time_out_inside_sixty_seconds_is_refused_and_keeps_the_first_time_out(): void
    {
        $account = $this->enrolledAccount();

        $this->punch($account, 'time_in', '2026-10-14 08:00:00')->assertOk();
        $this->punch($account, 'time_out', '2026-10-14 12:00:30')->assertOk();

        $this->punch($account, 'time_out', '2026-10-14 12:00:50')
            ->assertStatus(400)
            ->assertExactJson(['status' => 400, 'message' => self::COOLDOWN_MESSAGE]);
        $this->assertSame('12:00:30', $this->row($account)->timeout);

        // Later than a minute the "Last Out" update still goes through.
        $this->punch($account, 'time_out', '2026-10-14 12:02:00')
            ->assertOk()
            ->assertJson(['message' => 'Time Out updated to 12:02 PM (Last Out).']);
        $this->assertSame('12:02:00', $this->row($account)->timeout);
    }

    #[Test]
    public function a_time_in_right_after_a_time_out_waits_out_the_cooldown_then_works(): void
    {
        $account = $this->enrolledAccount();

        $this->punch($account, 'time_in', '2026-10-14 08:00:00')->assertOk();
        $this->punch($account, 'time_out', '2026-10-14 12:00:30')->assertOk();

        $this->punch($account, 'time_in', '2026-10-14 12:01:00')
            ->assertStatus(400)
            ->assertJson(['message' => self::COOLDOWN_MESSAGE]);

        $this->punch($account, 'time_in', '2026-10-14 12:05:00')
            ->assertOk()
            ->assertJson(['message' => 'Time In recorded successfully (12:05 PM).']);
        $this->assertSame('12:05:00', $this->row($account)->timein);
    }

    #[Test]
    public function the_cooldown_follows_the_employee_across_devices_and_not_other_employees(): void
    {
        $account = $this->enrolledAccount('device-A', 'device-B');
        $other = $this->enrolledAccount('device-C');

        $this->punch($account, 'time_in', '2026-10-14 08:00:00', 'device-A')->assertOk();

        // A different enrolled device of the same employee is still inside the cooldown.
        $this->punch($account, 'time_in', '2026-10-14 08:00:20', 'device-B')
            ->assertStatus(400)
            ->assertJson(['message' => self::COOLDOWN_MESSAGE]);

        // Another employee punching in the same minute is unaffected.
        $this->punch($other, 'time_in', '2026-10-14 08:00:20', 'device-C')->assertOk();
    }

    /** @return array<string, array{0: string, 1: string, 2: string, 3: string}> app time zone, posted timestamp, stored date, stored time */
    public static function postedTimestamps(): array
    {
        return [
            'Z under UTC'                              => ['UTC', '2026-10-14T00:00:00.000Z', '2026-10-14', '00:00:00'],
            'Z under Manila is eight hours later'      => ['Asia/Manila', '2026-10-14T00:00:00.000Z', '2026-10-14', '08:00:00'],
            'evening Z stays on its UTC date under UTC' => ['UTC', '2026-10-13T20:30:00.000Z', '2026-10-13', '20:30:00'],
            'evening Z moves to the next Manila date'  => ['Asia/Manila', '2026-10-13T20:30:00.000Z', '2026-10-14', '04:30:00'],
            '+08:00 under UTC'                         => ['UTC', '2026-10-14T08:00:00+08:00', '2026-10-14', '00:00:00'],
            '+08:00 under Manila keeps the wall time'  => ['Asia/Manila', '2026-10-14T08:00:00+08:00', '2026-10-14', '08:00:00'],
            '-08:00 under UTC'                         => ['UTC', '2026-10-13T16:00:00-08:00', '2026-10-14', '00:00:00'],
            '-08:00 under Manila'                      => ['Asia/Manila', '2026-10-13T16:00:00-08:00', '2026-10-14', '08:00:00'],
        ];
    }

    #[Test]
    #[DataProvider('postedTimestamps')]
    public function a_posted_timestamp_is_stored_in_the_application_time_zone(string $timezone, string $timestamp, string $date, string $time): void
    {
        $this->useAppTimezone($timezone);
        $account = $this->enrolledAccount();

        $response = $this->punchWithTimestamp($account, 'time_in', $timestamp);

        $response->assertOk();
        $row = $this->row($account);
        $this->assertSame($date, $row->date->toDateString(), 'timesheet.date');
        $this->assertSame($date, $row->date_in->toDateString(), 'timesheet.date_in');
        $this->assertSame($time, $row->timein, 'timesheet.timein');

        $log = Timelog::where('idacct', $account->id)->firstOrFail();
        $this->assertSame($date, $log->work_date->toDateString(), 'timelogs.work_date');
        $this->assertSame($time, $log->work_time, 'timelogs.work_time');

        $response->assertJsonPath('record.time', date('h:i A', strtotime($time)));
    }

    #[Test]
    #[DataProvider('applicationTimezones')]
    public function a_posted_time_out_timestamp_is_converted_the_same_way(string $timezone, string $timeIn, string $timeOut): void
    {
        $this->useAppTimezone($timezone);
        $account = $this->enrolledAccount();

        $this->punchWithTimestamp($account, 'time_in', '2026-10-14T00:00:00.000Z')->assertOk();
        $this->punchWithTimestamp($account, 'time_out', '2026-10-14T09:00:00.000Z')->assertOk();

        $row = $this->row($account);
        $this->assertSame($timeIn, $row->timein);
        $this->assertSame($timeOut, $row->timeout);
        $this->assertSame('2026-10-14', $row->date_out->toDateString());
    }

    /** @return array<string, array{0: string, 1: string, 2: string}> */
    public static function applicationTimezones(): array
    {
        return [
            'UTC'         => ['UTC', '00:00:00', '09:00:00'],
            'Asia/Manila' => ['Asia/Manila', '08:00:00', '17:00:00'],
        ];
    }

    #[Test]
    #[DataProvider('onlyTheZone')]
    public function a_punch_across_midnight_is_still_inside_the_cooldown(string $timezone): void
    {
        $this->useAppTimezone($timezone);
        $account = $this->enrolledAccount();

        $this->punch($account, 'time_in', '2026-10-14 23:59:30')->assertOk();

        // 40 seconds later, on the next calendar day.
        $this->punch($account, 'time_out', '2026-10-15 00:00:10')
            ->assertStatus(400)
            ->assertExactJson(['status' => 400, 'message' => self::COOLDOWN_MESSAGE]);
        $this->assertNull($this->row($account)->timeout);

        // At sixty seconds the cooldown is over and the normal rules answer instead.
        $this->punch($account, 'time_out', '2026-10-15 00:00:30')
            ->assertStatus(400)
            ->assertJsonMissing(['message' => self::COOLDOWN_MESSAGE]);
    }

    #[Test]
    #[DataProvider('onlyTheZone')]
    public function posted_timestamps_on_both_sides_of_local_midnight_are_inside_the_cooldown(string $timezone): void
    {
        $this->useAppTimezone($timezone);
        $account = $this->enrolledAccount();

        // 23:59:30 and 00:00:10 in Asia/Manila (15:59:30Z and 16:00:10Z), 40 seconds apart in every zone.
        $this->punchWithTimestamp($account, 'time_in', '2026-10-14T15:59:30.000Z', '2026-10-14 23:59:35')->assertOk();

        $this->punchWithTimestamp($account, 'time_out', '2026-10-14T16:00:10.000Z', '2026-10-15 00:00:11')
            ->assertStatus(400)
            ->assertExactJson(['status' => 400, 'message' => self::COOLDOWN_MESSAGE]);
        $this->assertNull($this->row($account)->timeout);
    }

    /** @return array<string, array{0: string}> */
    public static function onlyTheZone(): array
    {
        return ['UTC' => ['UTC'], 'Asia/Manila' => ['Asia/Manila']];
    }

    #[Test]
    public function a_backdated_timestamp_is_judged_by_its_own_time_and_not_by_the_server_clock(): void
    {
        $this->useAppTimezone('Asia/Manila');
        $account = $this->enrolledAccount();

        $this->punch($account, 'time_in', '2026-10-14 08:00:00')->assertOk();

        // An offline punch delivered an hour later: 08:00:30 on the device is 30 seconds after the
        // first punch, however late the request arrives.
        $this->punchWithTimestamp($account, 'time_in', '2026-10-14T00:00:30.000Z', '2026-10-14 09:00:00')
            ->assertStatus(400)
            ->assertExactJson(['status' => 400, 'message' => self::COOLDOWN_MESSAGE]);

        // 08:01:00 on the device is a minute after it: the cooldown has passed and the normal rule applies.
        $this->punchWithTimestamp($account, 'time_in', '2026-10-14T00:01:00.000Z', '2026-10-14 09:00:00')
            ->assertStatus(400)
            ->assertJson(['message' => 'Already timed in. Please time out first.']);

        $this->assertSame('08:00:00', $this->row($account)->timein);
    }
}
