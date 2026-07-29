<?php

namespace Database\Seeders\Payroll;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BankSeeder extends Seeder
{
    /**
     * Run the database seeds for banklist table.
     */
    public function run(): void
    {
        $banks = [
            [
                'acronym' => 'SECB',
                'bank'    => 'Security Bank Corporation',
                'status'  => 1,
            ],
            [
                'acronym' => 'BDO',
                'bank'    => 'Banco De Oro Unibank, Inc.',
                'status'  => 1,
            ],
            [
                'acronym' => 'UBP',
                'bank'    => 'Union Bank of the Philippines',
                'status'  => 1,
            ],
            [
                'acronym' => 'RCBC',
                'bank'    => 'Rizal Commercial Banking Corporation',
                'status'  => 1,
            ],
            [
                'acronym' => 'PNB',
                'bank'    => 'Philippine National Bank',
                'status'  => 1,
            ],
            [
                'acronym' => 'MBTC',
                'bank'    => 'Metropolitan Bank & Trust Company',
                'status'  => 1,
            ],
            [
                'acronym' => 'EW',
                'bank'    => 'EastWest Banking Corporation',
                'status'  => 1,
            ],
            [
                'acronym' => 'AUB',
                'bank'    => 'Asia United Bank Corporation',
                'status'  => 1,
            ],
            [
                'acronym' => 'BPI',
                'bank'    => 'Bank of the Philippine Islands',
                'status'  => 1,
            ],
            [
                'acronym' => 'CBC',
                'bank'    => 'China Banking Corporation',
                'status'  => 1,
            ],
            [
                'acronym' => 'LBP',
                'bank'    => 'Land Bank of the Philippines',
                'status'  => 1,
            ],
            [
                'acronym' => 'DBP',
                'bank'    => 'Development Bank of the Philippines',
                'status'  => 1,
            ],
        ];

        foreach ($banks as $item) {
            DB::table('banklist')->updateOrInsert(
                ['acronym' => $item['acronym']],
                [
                    'bank'       => $item['bank'],
                    'status'     => $item['status'],
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }
}
