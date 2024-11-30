<?php

namespace Database\Seeders\F00013;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Holidays extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('holidays')->insert([
            ['name' => 'New Years Day', 'date' => '2022-01-01', 'idtype' => 1, 'regcode' => null, 'provcode' => null, 'munid' => null, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Chinese New Year', 'date' => '2022-02-01', 'idtype' => 2, 'regcode' => null, 'provcode' => null, 'munid' => null, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'People Power Revolution', 'date' => '2022-02-25', 'idtype' => 2, 'regcode' => null, 'provcode' => null, 'munid' => null, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'The Day Of Valor', 'date' => '2022-04-09', 'idtype' => 1, 'regcode' => null, 'provcode' => null, 'munid' => null, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Maundy Thursday', 'date' => '2022-04-14', 'idtype' => 1, 'regcode' => null, 'provcode' => null, 'munid' => null, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Good Friday', 'date' => '2022-04-15', 'idtype' => 1, 'regcode' => null, 'provcode' => null, 'munid' => null, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Black Saturday', 'date' => '2022-04-16', 'idtype' => 2, 'regcode' => null, 'provcode' => null, 'munid' => null, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Labor Day', 'date' => '2022-05-01', 'idtype' => 1, 'regcode' => null, 'provcode' => null, 'munid' => null, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Eidl Fitr', 'date' => '2022-05-03', 'idtype' => 1, 'regcode' => null, 'provcode' => null, 'munid' => null, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Independence Day', 'date' => '2022-05-09', 'idtype' => 1, 'regcode' => null, 'provcode' => null, 'munid' => null, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Eidul Adha', 'date' => '2022-06-12', 'idtype' => 1, 'regcode' => null, 'provcode' => null, 'munid' => null, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Ninoy Aquino Day', 'date' => '2022-07-10', 'idtype' => 2, 'regcode' => null, 'provcode' => null, 'munid' => null, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'National Heroes Day', 'date' => '2022-08-21', 'idtype' => 1, 'regcode' => null, 'provcode' => null, 'munid' => null, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'All Saints Day', 'date' => '2022-08-29', 'idtype' => 2, 'regcode' => null, 'provcode' => null, 'munid' => null, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Bonifacio Day', 'date' => '2022-10-31', 'idtype' => 1, 'regcode' => null, 'provcode' => null, 'munid' => null, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Immaculate Conception Day', 'date' => '2022-11-01', 'idtype' => 2, 'regcode' => null, 'provcode' => null, 'munid' => null, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Christmas Day', 'date' => '2022-11-30', 'idtype' => 1, 'regcode' => null, 'provcode' => null, 'munid' => null, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Rizal Day', 'date' => '2022-12-08', 'idtype' => 1, 'regcode' => null, 'provcode' => null, 'munid' => null, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Additional Special Nonworking holiday', 'date' => '2022-12-25', 'idtype' => 2, 'regcode' => null, 'provcode' => null, 'munid' => null, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Election Day', 'date' => '2022-12-26', 'idtype' => 2, 'regcode' => null, 'provcode' => null, 'munid' => null, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Pbbm Declares Oct. 31', 'date' => '2022-12-30', 'idtype' => 2, 'regcode' => null, 'provcode' => null, 'munid' => null, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Special Day after Christmas', 'date' => '2023-01-01', 'idtype' => 2, 'regcode' => null, 'provcode' => null, 'munid' => null, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'New Years Day', 'date' => '2023-01-02', 'idtype' => 1, 'regcode' => null, 'provcode' => null, 'munid' => null, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Araw Ng Kagitingan', 'date' => '2023-02-24', 'idtype' => 1, 'regcode' => null, 'provcode' => null, 'munid' => null, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Black Saturday', 'date' => '2023-03-01', 'idtype' => 2, 'regcode' => null, 'provcode' => null, 'munid' => null, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'All Saints Day', 'date' => '2023-04-06', 'idtype' => 2, 'regcode' => null, 'provcode' => null, 'munid' => null, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Good Friday', 'date' => '2023-04-07', 'idtype' => 1, 'regcode' => null, 'provcode' => null, 'munid' => null, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Labor Day', 'date' => '2023-04-08', 'idtype' => 1, 'regcode' => null, 'provcode' => null, 'munid' => null, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Independence Day', 'date' => '2023-04-10', 'idtype' => 1, 'regcode' => null, 'provcode' => null, 'munid' => null, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'National Heroes Day', 'date' => '2023-04-22', 'idtype' => 1, 'regcode' => null, 'provcode' => null, 'munid' => null, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Bonifacio Day', 'date' => '2023-05-01', 'idtype' => 1, 'regcode' => null, 'provcode' => null, 'munid' => null, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Christmas Day', 'date' => '2023-06-12', 'idtype' => 1, 'regcode' => null, 'provcode' => null, 'munid' => null, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Rizal Day', 'date' => '2023-06-29', 'idtype' => 1, 'regcode' => null, 'provcode' => null, 'munid' => null, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Maundy Thursday', 'date' => '2023-08-21', 'idtype' => 1, 'regcode' => null, 'provcode' => null, 'munid' => null, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Eidul-fitar (tentative Date)', 'date' => '2023-08-28', 'idtype' => 1, 'regcode' => null, 'provcode' => null, 'munid' => null, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Eid Al-adha (feast Of The Sacrifice) (tentative Date)', 'date' => '2023-10-30', 'idtype' => 1, 'regcode' => null, 'provcode' => null, 'munid' => null, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'People Power Anniversary', 'date' => '2023-11-01', 'idtype' => 2, 'regcode' => null, 'provcode' => null, 'munid' => null, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Ninoy Aquino Day', 'date' => '2023-11-02', 'idtype' => 2, 'regcode' => null, 'provcode' => null, 'munid' => null, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'All Souls Day', 'date' => '2023-11-27', 'idtype' => 2, 'regcode' => null, 'provcode' => null, 'munid' => null, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Feast Of The Immaculate Conception', 'date' => '2023-12-08', 'idtype' => 2, 'regcode' => null, 'provcode' => null, 'munid' => null, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'New Years Eve', 'date' => '2023-12-25', 'idtype' => 2, 'regcode' => null, 'provcode' => null, 'munid' => null, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Muntinlupa Charter Day', 'date' => '2023-12-26', 'idtype' => 2, 'regcode' => '13', 'provcode' => '1376', 'munid' => 1375, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Philippine Barangay Election', 'date' => '2023-12-30', 'idtype' => 2, 'regcode' => null, 'provcode' => null, 'munid' => null, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Additional Special Non-working Day', 'date' => '2023-12-31', 'idtype' => 2, 'regcode' => null, 'provcode' => null, 'munid' => null, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'New Years Day', 'date' => '2024-01-01', 'idtype' => 1, 'regcode' => null, 'provcode' => null, 'munid' => null, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Additional Special Non-working Day', 'date' => '2024-02-09', 'idtype' => 2, 'regcode' => null, 'provcode' => null, 'munid' => null, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Chinese New Year', 'date' => '2024-02-10', 'idtype' => 2, 'regcode' => null, 'provcode' => null, 'munid' => null, 'created_at' => now(), 'updated_at' => now()],
        ]);
        
        DB::table('holiday_type')->insert([
            ['type' => 'Legal', 'alias' => 'L'],
            ['type' => 'Special', 'alias' => 'S'],
            ['type' => 'Legal Special', 'alias' => 'LS'],
        ]);
    }
}
