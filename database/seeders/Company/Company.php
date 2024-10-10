<?php

namespace Database\Seeders\Company;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Company extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement("
        INSERT INTO `company` 
        VALUES (1,1,NULL,NULL,'Startup Builder Inc.',NULL,'09090909099',NULL,'startupbuilder.example.com',2,7,4,'startupbuilder.net','000-000-000-000','00-0000000-0','00-000000000-0','00-000000000-0',NULL,NULL,NULL,NULL,NULL,NULL,'mission','vision','2024-10-09 16:00:00','2024-10-09 16:00:00');
        ");
    }
}
