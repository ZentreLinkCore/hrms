<?php

namespace Database\Seeders\Company;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CompanyAttachment extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('company_attachment')->insert([
            [
                'company_id' => 1,
                'doctype' => 'Code of Conduct Cover',
                'attachment' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'company_id' => 1,
                'doctype' => 'Acknowledgement',
                'attachment' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'company_id' => 1,
                'doctype' => 'Code of Discipline Part 1',
                'attachment' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'company_id' => 1,
                'doctype' => 'Code of Discipline Part 2',
                'attachment' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
