<?php

namespace App\Console\Commands;

use App\Actions\Notifications\CreateNotificationAction;
use App\Models\Account;
use App\Models\AccountJob;
use App\Models\NotificationSetting;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Schema;

class NotifyBirthdaysCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'hrms:notify-birthdays-anniversaries';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Dispatch daily birthday and work anniversary milestone greetings respecting privacy opt-outs.';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $today = Carbon::today();
        $todayMonthDay = $today->format('m-d');
        $todayYear = (int) $today->format('Y');

        $this->info("Checking active employees with birthdays or work anniversaries on {$todayMonthDay}...");

        $activeEmployees = Account::where('status', 1)->get(['id', 'empid', 'fname', 'lname', 'bdate']);

        $birthdayCount = 0;
        $anniversaryCount = 0;

        foreach ($activeEmployees as $employee) {
            $idacct = (int) $employee->id;

            // 1. Check privacy opt-out settings
            $setting = null;
            if (Schema::hasTable('notification_settings')) {
                $setting = NotificationSetting::where('idacct', $idacct)->first();
            }

            // 2. Birthday check
            if (!empty($employee->bdate)) {
                $bdateMonthDay = Carbon::parse($employee->bdate)->format('m-d');
                if ($bdateMonthDay === $todayMonthDay) {
                    $optOut = $setting ? (bool) $setting->birthday_privacy_opt_out : false;
                    if (!$optOut) {
                        $dedupKey = "birthday_{$idacct}_{$today->format('Y')}";
                        $notif = CreateNotificationAction::execute(
                            $idacct,
                            'birthday.today',
                            'announcements',
                            "Happy Birthday, {$employee->fname}!",
                            "Wishing you a fantastic birthday and a wonderful year ahead from all of us at the company!",
                            [
                                'dedup_key' => $dedupKey,
                                'priority' => 'normal',
                                'resource_type' => 'account',
                                'resource_id' => $idacct,
                            ]
                        );

                        if ($notif) {
                            $birthdayCount++;
                        }
                    }
                }
            }

            // 3. Work Anniversary check
            $job = AccountJob::where('idacct', $idacct)->first(['hdate']);
            if ($job && !empty($job->hdate)) {
                $hdateObj = Carbon::parse($job->hdate);
                $hdateMonthDay = $hdateObj->format('m-d');
                $yearsWorked = $todayYear - (int) $hdateObj->format('Y');

                if ($hdateMonthDay === $todayMonthDay && $yearsWorked > 0) {
                    $optOut = $setting ? (bool) $setting->anniversary_privacy_opt_out : false;
                    if (!$optOut) {
                        $dedupKey = "anniversary_{$idacct}_{$today->format('Y')}";
                        $suffix = $yearsWorked === 1 ? 'st' : ($yearsWorked === 2 ? 'nd' : ($yearsWorked === 3 ? 'rd' : 'th'));
                        $notif = CreateNotificationAction::execute(
                            $idacct,
                            'anniversary.milestone',
                            'announcements',
                            "Happy Work Anniversary, {$employee->fname}!",
                            "Congratulations on reaching your {$yearsWorked}{$suffix} work anniversary! Thank you for your continued dedication.",
                            [
                                'dedup_key' => $dedupKey,
                                'priority' => 'normal',
                                'resource_type' => 'account',
                                'resource_id' => $idacct,
                                'data' => ['years' => $yearsWorked],
                            ]
                        );

                        if ($notif) {
                            $anniversaryCount++;
                        }
                    }
                }
            }
        }

        $this->info("Dispatched {$birthdayCount} birthday greetings and {$anniversaryCount} work anniversary milestones.");
        return Command::SUCCESS;
    }
}
