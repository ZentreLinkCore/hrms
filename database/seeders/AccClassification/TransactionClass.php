<?php

namespace Database\Seeders\AccClassification;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TransactionClass extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('transactionclass')->insert([
            [
                'code' => 'LOAN',
                'desc' => 'LOAN',
                'istax' => 0,
                'transtype' => 0,
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => '13TH MONTH-FP',
                'desc' => '13TH MONTH FINAL PAY',
                'istax' => 0,
                'transtype' => 1,
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => '1ST QTR BQT. INCENTIVE',
                'desc' => '1ST QTR BQT. INCENTIVE',
                'istax' => 1,
                'transtype' => 1,
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'ABSENT',
                'desc' => 'ABSENT',
                'istax' => 0,
                'transtype' => 0,
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'BASIC ADJ.',
                'desc' => 'BASIC ADJUSTMENT',
                'istax' => 1,
                'transtype' => 1,
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
