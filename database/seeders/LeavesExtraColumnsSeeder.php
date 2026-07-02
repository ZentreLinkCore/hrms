<?php

namespace Database\Seeders;

use App\Models\Leave;
use Illuminate\Database\Seeder;

class LeavesExtraColumnsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // VL
        Leave::where('alias', 'VL')->update([
            'paid' => true,
            'eligibility' => 'All',
            'attachment_threshold' => 0,
            'description' => 'Paid vacation credits for rest and recreation activities.',
        ]);

        // SL
        Leave::where('alias', 'SL')->update([
            'paid' => true,
            'eligibility' => 'All',
            'attachment_threshold' => 2,
            'description' => 'Paid leave credits for medical check-ups, illnesses, or recovery. Medical certificates are required if duration exceeds 2 days.',
        ]);

        // EL
        Leave::where('alias', 'EL')->update([
            'paid' => true,
            'eligibility' => 'All',
            'attachment_threshold' => 0,
            'description' => 'Paid leave credits for urgent and unforeseen family or household incidents.',
        ]);

        // ML
        Leave::where('alias', 'ML')->update([
            'paid' => true,
            'eligibility' => 'Female',
            'attachment_threshold' => 1,
            'description' => 'Extended paid leave for childbirth recovery. Requires medical/birth certificates upload.',
        ]);

        // PL
        Leave::where('alias', 'PL')->update([
            'paid' => true,
            'eligibility' => 'Male',
            'attachment_threshold' => 1,
            'description' => 'Paid leave for male regular employees to assist spouses in childbirth recovery.',
        ]);

        // SPL
        Leave::where('alias', 'SPL')->update([
            'paid' => true,
            'eligibility' => 'All',
            'attachment_threshold' => 1,
            'description' => 'Special paid leave under R.A. 8972 for solo parents. Valid Solo Parent ID must be on record.',
        ]);

        // BL
        Leave::where('alias', 'BL')->update([
            'paid' => true,
            'eligibility' => 'All',
            'attachment_threshold' => 1,
            'description' => 'Paid leave for employees suffering death in their immediate family circles. Requires death certificate audit.',
        ]);

        // LWOP (Unpaid)
        Leave::whereIn('alias', ['LWOP', 'MLWOP', 'S'])->update([
            'paid' => false,
            'eligibility' => 'All',
            'attachment_threshold' => 0,
            'description' => 'Unpaid leave of absence when standard paid credits are exhausted.',
        ]);

        // Update any other remaining leaves to have defaults
        Leave::whereNull('description')->update([
            'paid' => true,
            'eligibility' => 'All',
            'attachment_threshold' => 0,
            'description' => 'Leave configuration policy.',
        ]);
    }
}
