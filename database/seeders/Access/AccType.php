<?php

namespace Database\Seeders\Access;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AccType extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('accesstype')->insert([
            [
                'type' => 'Sysadmin',
                'employees_portal_access' => 1,
                'manager_portal_access' => 1,
                'hr_portal_access' => 1,
                'tk_portal_access' => 1,
                'payroll_portal_access' => 1,
                'adm_portal_access' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'type' => 'Manager',
                'employees_portal_access' => 0,
                'manager_portal_access' => 1,
                'hr_portal_access' => 0,
                'tk_portal_access' => 0,
                'payroll_portal_access' => 0,
                'adm_portal_access' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'type' => 'Employee',
                'employees_portal_access' => 1,
                'manager_portal_access' => 0,
                'hr_portal_access' => 0,
                'tk_portal_access' => 0,
                'payroll_portal_access' => 0,
                'adm_portal_access' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'type' => 'HR',
                'employees_portal_access' => 0,
                'manager_portal_access' => 0,
                'hr_portal_access' => 1,
                'tk_portal_access' => 0,
                'payroll_portal_access' => 0,
                'adm_portal_access' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'type' => 'Timekeeping',
                'employees_portal_access' => 0,
                'manager_portal_access' => 0,
                'hr_portal_access' => 0,
                'tk_portal_access' => 1,
                'payroll_portal_access' => 0,
                'adm_portal_access' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'type' => 'Payroll',
                'type' => 'Timekeeping',
                'employees_portal_access' => 0,
                'manager_portal_access' => 0,
                'hr_portal_access' => 0,
                'tk_portal_access' => 0,
                'payroll_portal_access' => 1,
                'adm_portal_access' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'type' => 'Admin',
                'type' => 'Timekeeping',
                'employees_portal_access' => 0,
                'manager_portal_access' => 0,
                'hr_portal_access' => 0,
                'tk_portal_access' => 0,
                'payroll_portal_access' => 0,
                'adm_portal_access' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
