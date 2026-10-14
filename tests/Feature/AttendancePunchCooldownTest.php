<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\Timesheet;
use App\Models\UserBiometricDevice;
use Carbon\Carbon;
use PHPUnit\Framework\Attributes\Test;

class AttendancePunchCooldownTest extends DisposableDatabaseTestCase
{
    private const COOLDOWN_MESSAGE = 'Please wait a moment before recording another punch.';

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
}
