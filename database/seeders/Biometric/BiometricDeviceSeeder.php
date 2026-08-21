<?php

namespace Database\Seeders\Biometric;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * BiometricDeviceSeeder
 *
 * Seeds the 10 demo biometric device records for development/demo environments.
 * Moved out of the migration (2026_06_20_000001_create_biometric_devices_table.php)
 * so that a fresh `php artisan migrate` produces 0 rows (AC-1),
 * and `php artisan db:seed` produces 10 rows (AC-2).
 *
 * Same shape as Database\Seeders\Incident\IncidentReportSeeder.
 */
class BiometricDeviceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Only seed if the table is empty — prevents doubling rows on repeated db:seed runs
        if (DB::table('biometric_devices')->count() > 0) {
            return;
        }

        $now = now();

        DB::table('biometric_devices')->insert([
            [
                'location'    => 'SUB Software Solutions Entrance',
                'serial_no'   => 'TEST123456789',
                'status'      => 'online',
                'last_update' => '2026-06-18 09:41:00',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'location'    => 'SUB Software Solutions Exit',
                'serial_no'   => 'TEST987654321',
                'status'      => 'online',
                'last_update' => '2026-06-18 09:38:00',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'location'    => 'Main Office Lobby',
                'serial_no'   => 'DEV-2024-00112',
                'status'      => 'offline',
                'last_update' => '2026-06-17 16:15:00',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'location'    => 'Warehouse Gate A',
                'serial_no'   => 'WH-GATE-A-0044',
                'status'      => 'online',
                'last_update' => '2026-06-17 11:22:00',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'location'    => 'Warehouse Gate B',
                'serial_no'   => 'WH-GATE-B-0045',
                'status'      => 'offline',
                'last_update' => '2026-06-16 08:05:00',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'location'    => 'Cafeteria Entrance',
                'serial_no'   => 'CAF-ENT-7781',
                'status'      => 'online',
                'last_update' => '2026-06-18 07:30:00',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'location'    => 'Parking Level 2',
                'serial_no'   => 'PKG-L2-3309',
                'status'      => 'online',
                'last_update' => '2026-06-15 18:12:00',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'location'    => 'Server Room Access',
                'serial_no'   => 'SRV-RM-9901',
                'status'      => 'online',
                'last_update' => '2026-06-18 10:02:00',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'location'    => 'HR Department',
                'serial_no'   => 'HR-DPT-1120',
                'status'      => 'offline',
                'last_update' => '2026-06-14 14:44:00',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'location'    => 'Executive Floor',
                'serial_no'   => 'EXE-FLR-5500',
                'status'      => 'online',
                'last_update' => '2026-06-18 08:55:00',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
        ]);
    }
}
