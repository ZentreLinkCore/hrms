<?php

namespace Database\Seeders\Payroll;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class OvertimeRateSeeder extends Seeder
{
    /**
     * Run the database seeds for overtime_rates table.
     */
    public function run(): void
    {
        if (!Schema::hasTable('overtime_rates')) {
            return;
        }

        $earningsClassId = Schema::hasTable('transactionclass')
            ? DB::table('transactionclass')->where('code', 'EARNINGS')->value('id')
            : null;

        // Correct table name is chartofaccounts (plural 's')
        $coaTable = Schema::hasTable('chartofaccounts') ? 'chartofaccounts' : (Schema::hasTable('chartofaccount') ? 'chartofaccount' : null);

        $getCoaId = function ($code) use ($coaTable) {
            if (!$coaTable) return null;
            return DB::table($coaTable)->where('code', $code)->value('id') ?? DB::table($coaTable)->first()?->id;
        };

        $overtimeRates = [
            [
                'code' => 'OT01',
                'desc' => 'Regular Overtime (125%)',
                'rate' => 1.25,
                'payregfields' => 'ot_reg',
                'idclass' => $earningsClassId,
                'coaids' => $getCoaId('5010-006'), // Regular Overtime Pay
                'status' => 1,
            ],
            [
                'code' => 'OT02',
                'desc' => 'Rest Day Overtime (130%)',
                'rate' => 1.30,
                'payregfields' => 'ot_rd',
                'idclass' => $earningsClassId,
                'coaids' => $getCoaId('5010-008'), // Rest Day Premium Pay
                'status' => 1,
            ],
            [
                'code' => 'OT03',
                'desc' => 'Special Holiday Overtime (130%)',
                'rate' => 1.30,
                'payregfields' => 'ot_sh',
                'idclass' => $earningsClassId,
                'coaids' => $getCoaId('5010-009'), // Holiday OT Premium Pay
                'status' => 1,
            ],
            [
                'code' => 'OT04',
                'desc' => 'Special Holiday Rest Day Overtime (169%)',
                'rate' => 1.69,
                'payregfields' => 'ot_shrd',
                'idclass' => $earningsClassId,
                'coaids' => $getCoaId('5010-009'), // Holiday OT Premium Pay
                'status' => 1,
            ],
            [
                'code' => 'OT05',
                'desc' => 'Regular Holiday Overtime (200%)',
                'rate' => 2.60,
                'payregfields' => 'ot_lh',
                'idclass' => $earningsClassId,
                'coaids' => $getCoaId('5010-009'), // Holiday OT Premium Pay
                'status' => 1,
            ],
            [
                'code' => 'OT06',
                'desc' => 'Regular Holiday Rest Day Overtime (260%)',
                'rate' => 3.38,
                'payregfields' => 'ot_lhrd',
                'idclass' => $earningsClassId,
                'coaids' => $getCoaId('5010-009'), // Holiday OT Premium Pay
                'status' => 1,
            ],
        ];

        foreach ($overtimeRates as $item) {
            DB::table('overtime_rates')->updateOrInsert(
                ['code' => $item['code']],
                [
                    'desc'         => $item['desc'],
                    'rate'         => $item['rate'],
                    'payregfields' => $item['payregfields'],
                    'idclass'      => $item['idclass'],
                    'coaids'       => $item['coaids'],
                    'status'       => $item['status'],
                    'updated_at'   => now(),
                    'created_at'   => now(),
                ]
            );
        }
    }
}
