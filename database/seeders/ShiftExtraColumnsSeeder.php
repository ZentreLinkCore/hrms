<?php

namespace Database\Seeders;

use App\Models\Shift;
use App\Models\ShiftPolicy;
use Illuminate\Database\Seeder;

class ShiftExtraColumnsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Update existing shifts
        $allShifts = Shift::all();
        foreach ($allShifts as $shift) {
            $typeLower = strtolower($shift->type);
            
            if (str_contains($typeLower, 'rest')) {
                $shift->code = 'REST';
                $shift->color = 'slate';
                $shift->is_night_shift = false;
                $shift->break_minutes = 0;
            } else {
                $stime = $shift->stime;
                if ($stime) {
                    $hour = (int)substr($stime, 0, 2);
                    if ($hour >= 22 || $hour < 5) {
                        $shift->code = 'NIGHT';
                        $shift->color = 'indigo';
                        $shift->is_night_shift = true;
                        $shift->break_minutes = 30;
                    } else if ($hour >= 14 && $hour < 22) {
                        $shift->code = 'EVE';
                        $shift->color = 'blue';
                        $shift->is_night_shift = false;
                        $shift->break_minutes = 30;
                    } else {
                        $shift->code = 'DAY';
                        $shift->color = 'emerald';
                        $shift->is_night_shift = false;
                        $shift->break_minutes = 60;
                    }
                } else {
                    $shift->code = 'DAY';
                    $shift->color = 'emerald';
                    $shift->is_night_shift = false;
                    $shift->break_minutes = 60;
                }
            }
            $shift->save();
        }

        // Seed default policy if not exists
        $restDayShift = Shift::where('code', 'REST')->first();
        $restDayShiftId = $restDayShift ? 'SH-' . str_pad($restDayShift->id, 3, '0', STR_PAD_LEFT) : 'SH-001';

        ShiftPolicy::firstOrCreate([
            'id' => 1
        ], [
            'default_rest_day_shift_id' => $restDayShiftId,
            'grace_period_minutes' => 10,
            'min_break_duration' => 30,
            'auto_flag_night_shifts' => false
        ]);
    }
}
