<?php

namespace Database\Seeders\Account;

use App\Models\AccountJob;
use App\Models\Account;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class Accounts extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $softdev = Account::updateOrCreate(['empid' => 'softdev'], [
            'empid' => 'softdev',
            'fname' => 'Software',
            'lname' => 'Developer',
            'mname' => 'Fullstack',
            'password' => Hash::make('admin123'),
            'email' => 'softdev@gmail.com',
            'nickname' => 'softdev',
            'bdate' => '1999-06-04',
            'birth_place' => 'Danao City Hospital',
            'emergency_name' => 'Software Developer',
            'emergency_number' => '09700936310',
            'relationship' => 'Mother',
            'addr_street' => 'Sanlorenzo',
            'addr_area' => 'Sandayong Sur',
            'addr_city' => 'Danao City',
            'addr_prov' => 'Cebu',
            'addr_code' => '6004',
            'per_street' => 'Sanlorenzo',
            'per_area' => 'Sandayong Sur',
            'per_city' => 'Danao City',
            'per_prov' => 'Cebu',
            'per_code' => '6004',
            'salutation' => 'Mr.',
            'cnumber' => '09700936310',
            'gender' => 'Male',
            'civil_status' => 'Single',
            'dependents' => 4,
            'nationality' => 1,
            'religion' => 'Roman Catholic',
            'bloodtype' => 'O+',
            'height' => '162.56',
            'weight' => '64',
            'pic' => 'softdev.jpg',
            'tin' => '000-000-000',
            'sss' => '00-0000000-0',
            'philhealth' => '0000-0000-0000',
            'pag_ibig' => '0000-0000-0000',
            'bankid' => 1,
            'bank_account' => '0000000000000',
            'addr_flag' => 1,
            'role_access' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $softdevHdate = \fake()->dateTimeBetween('2020-01-01', '2022-01-01');
        AccountJob::updateOrCreate(['idacct' => $softdev->id], [
            'idacct' => $softdev->id,
            'posid' => 84,
            'unitid' => 26,
            'joblvlid' => 7,
            'empstat' => 5,
            'laborid' => 1,
            'paygrpid' => 2,
            'salary' => $this->getPhSalaryForJobLvl(7),
            'hdate' => $softdevHdate->format('Y-m-d'),
            'rdate' => $softdevHdate->modify('+6 months')->format('Y-m-d'),
        ]);

        // Job assignment per employee: the rest of the personal record is randomly generated below.
        $employees = [
            ['empid' => '00005', 'posid' => 9, 'unitid' => 10, 'joblvlid' => 5, 'paygrpid' => 2, 'role_access' => 4],
            ['empid' => '00022', 'posid' => 19, 'unitid' => 6, 'joblvlid' => 5, 'paygrpid' => 2, 'role_access' => 2],
            ['empid' => '00037', 'posid' => 36, 'unitid' => 22, 'joblvlid' => 7, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00048', 'posid' => 48, 'unitid' => 13, 'joblvlid' => 8, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00054', 'posid' => 22, 'unitid' => 24, 'joblvlid' => 7, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00067', 'posid' => 83, 'unitid' => 12, 'joblvlid' => 5, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00071', 'posid' => 15, 'unitid' => 16, 'joblvlid' => 8, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00091', 'posid' => 54, 'unitid' => 25, 'joblvlid' => 5, 'paygrpid' => 2, 'role_access' => 2],
            ['empid' => '00093', 'posid' => 14, 'unitid' => 20, 'joblvlid' => 7, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00097', 'posid' => 50, 'unitid' => 3, 'joblvlid' => 8, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00102', 'posid' => 53, 'unitid' => 25, 'joblvlid' => 5, 'paygrpid' => 2, 'role_access' => 2],
            ['empid' => '00106', 'posid' => 8, 'unitid' => 9, 'joblvlid' => 4, 'paygrpid' => 1, 'role_access' => 2],
            ['empid' => '00111', 'posid' => 25, 'unitid' => 25, 'joblvlid' => 7, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00115', 'posid' => 45, 'unitid' => 2, 'joblvlid' => 7, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00120', 'posid' => 1, 'unitid' => 24, 'joblvlid' => 8, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00133', 'posid' => 5, 'unitid' => 4, 'joblvlid' => 5, 'paygrpid' => 2, 'role_access' => 2],
            ['empid' => '00135', 'posid' => 18, 'unitid' => 25, 'joblvlid' => 7, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00138', 'posid' => 63, 'unitid' => 4, 'joblvlid' => 6, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00146', 'posid' => 1, 'unitid' => 24, 'joblvlid' => 8, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00149', 'posid' => 35, 'unitid' => 14, 'joblvlid' => 5, 'paygrpid' => 2, 'role_access' => 2],
            ['empid' => '00157', 'posid' => 16, 'unitid' => 12, 'joblvlid' => 6, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00158', 'posid' => 45, 'unitid' => 2, 'joblvlid' => 7, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00162', 'posid' => 33, 'unitid' => 2, 'joblvlid' => 4, 'paygrpid' => 1, 'role_access' => 2],
            ['empid' => '00164', 'posid' => 45, 'unitid' => 2, 'joblvlid' => 7, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00176', 'posid' => 40, 'unitid' => 9, 'joblvlid' => 4, 'paygrpid' => 1, 'role_access' => 2],
            ['empid' => '00180', 'posid' => 72, 'unitid' => 2, 'joblvlid' => 5, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00183', 'posid' => 38, 'unitid' => 6, 'joblvlid' => 7, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00184', 'posid' => 6, 'unitid' => 23, 'joblvlid' => 6, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00191', 'posid' => 29, 'unitid' => 4, 'joblvlid' => 7, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00193', 'posid' => 16, 'unitid' => 27, 'joblvlid' => 6, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00194', 'posid' => 18, 'unitid' => 25, 'joblvlid' => 7, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00198', 'posid' => 37, 'unitid' => 6, 'joblvlid' => 7, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00200', 'posid' => 3, 'unitid' => 10, 'joblvlid' => 3, 'paygrpid' => 1, 'role_access' => 1],
            ['empid' => '00207', 'posid' => 2, 'unitid' => 6, 'joblvlid' => 3, 'paygrpid' => 1, 'role_access' => 2],
            ['empid' => '00212', 'posid' => 49, 'unitid' => 10, 'joblvlid' => 4, 'paygrpid' => 1, 'role_access' => 3],
            ['empid' => '00215', 'posid' => 56, 'unitid' => 6, 'joblvlid' => 8, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00220', 'posid' => 83, 'unitid' => 6, 'joblvlid' => 6, 'paygrpid' => 2, 'role_access' => 6],
            ['empid' => '00226', 'posid' => 24, 'unitid' => 25, 'joblvlid' => 7, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00228', 'posid' => 4, 'unitid' => 12, 'joblvlid' => 3, 'paygrpid' => 1, 'role_access' => 2],
            ['empid' => '00235', 'posid' => 24, 'unitid' => 25, 'joblvlid' => 7, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00236', 'posid' => 48, 'unitid' => 13, 'joblvlid' => 8, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00237', 'posid' => 41, 'unitid' => 5, 'joblvlid' => 1, 'paygrpid' => 1, 'role_access' => 2],
            ['empid' => '00242', 'posid' => 48, 'unitid' => 13, 'joblvlid' => 8, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00244', 'posid' => 59, 'unitid' => 11, 'joblvlid' => 4, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00245', 'posid' => 16, 'unitid' => 12, 'joblvlid' => 6, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00248', 'posid' => 82, 'unitid' => 12, 'joblvlid' => 4, 'paygrpid' => 1, 'role_access' => 2],
            ['empid' => '00250', 'posid' => 73, 'unitid' => 6, 'joblvlid' => 4, 'paygrpid' => 1, 'role_access' => 2],
            ['empid' => '00254', 'posid' => 36, 'unitid' => 8, 'joblvlid' => 7, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00258', 'posid' => 62, 'unitid' => 13, 'joblvlid' => 4, 'paygrpid' => 1, 'role_access' => 2],
            ['empid' => '00263', 'posid' => 47, 'unitid' => 26, 'joblvlid' => 7, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00268', 'posid' => 58, 'unitid' => 21, 'joblvlid' => 7, 'paygrpid' => 2, 'role_access' => 2],
            ['empid' => '00272', 'posid' => 1, 'unitid' => 24, 'joblvlid' => 8, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00275', 'posid' => 45, 'unitid' => 2, 'joblvlid' => 7, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00276', 'posid' => 43, 'unitid' => 9, 'joblvlid' => 8, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00277', 'posid' => 42, 'unitid' => 9, 'joblvlid' => 8, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00281', 'posid' => 15, 'unitid' => 16, 'joblvlid' => 8, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00282', 'posid' => 15, 'unitid' => 8, 'joblvlid' => 8, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00283', 'posid' => 36, 'unitid' => 19, 'joblvlid' => 7, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00286', 'posid' => 61, 'unitid' => 12, 'joblvlid' => 6, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00287', 'posid' => 24, 'unitid' => 25, 'joblvlid' => 7, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00288', 'posid' => 66, 'unitid' => 9, 'joblvlid' => 7, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00289', 'posid' => 26, 'unitid' => 15, 'joblvlid' => 7, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00290', 'posid' => 52, 'unitid' => 15, 'joblvlid' => 7, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00293', 'posid' => 64, 'unitid' => 2, 'joblvlid' => 8, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00294', 'posid' => 60, 'unitid' => 12, 'joblvlid' => 8, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00296', 'posid' => 55, 'unitid' => 7, 'joblvlid' => 8, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00299', 'posid' => 61, 'unitid' => 12, 'joblvlid' => 6, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00301', 'posid' => 40, 'unitid' => 9, 'joblvlid' => 4, 'paygrpid' => 1, 'role_access' => 2],
            ['empid' => '00302', 'posid' => 69, 'unitid' => 12, 'joblvlid' => 7, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00304', 'posid' => 27, 'unitid' => 15, 'joblvlid' => 4, 'paygrpid' => 1, 'role_access' => 2],
            ['empid' => '00305', 'posid' => 45, 'unitid' => 2, 'joblvlid' => 7, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00306', 'posid' => 12, 'unitid' => 13, 'joblvlid' => 5, 'paygrpid' => 1, 'role_access' => 2],
            ['empid' => '00309', 'posid' => 31, 'unitid' => 4, 'joblvlid' => 4, 'paygrpid' => 2, 'role_access' => 2],
            ['empid' => '00310', 'posid' => 43, 'unitid' => 9, 'joblvlid' => 8, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00311', 'posid' => 29, 'unitid' => 4, 'joblvlid' => 7, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00313', 'posid' => 57, 'unitid' => 21, 'joblvlid' => 8, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00314', 'posid' => 30, 'unitid' => 9, 'joblvlid' => 5, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00315', 'posid' => 43, 'unitid' => 9, 'joblvlid' => 8, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00316', 'posid' => 42, 'unitid' => 9, 'joblvlid' => 8, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00317', 'posid' => 57, 'unitid' => 21, 'joblvlid' => 8, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00318', 'posid' => 30, 'unitid' => 9, 'joblvlid' => 5, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00319', 'posid' => 28, 'unitid' => 12, 'joblvlid' => 4, 'paygrpid' => 1, 'role_access' => 2],
            ['empid' => '00320', 'posid' => 43, 'unitid' => 9, 'joblvlid' => 8, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00321', 'posid' => 46, 'unitid' => 6, 'joblvlid' => 7, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00322', 'posid' => 21, 'unitid' => 25, 'joblvlid' => 8, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00323', 'posid' => 81, 'unitid' => 7, 'joblvlid' => 4, 'paygrpid' => 1, 'role_access' => 2],
            ['empid' => '00324', 'posid' => 71, 'unitid' => 26, 'joblvlid' => 4, 'paygrpid' => 1, 'role_access' => 2],
            ['empid' => '00325', 'posid' => 20, 'unitid' => 18, 'joblvlid' => 4, 'paygrpid' => 1, 'role_access' => 2],
            ['empid' => '00326', 'posid' => 34, 'unitid' => 8, 'joblvlid' => 4, 'paygrpid' => 2, 'role_access' => 2],
            ['empid' => '00327', 'posid' => 59, 'unitid' => 12, 'joblvlid' => 4, 'paygrpid' => 1, 'role_access' => 2],
            ['empid' => '00328', 'posid' => 17, 'unitid' => 12, 'joblvlid' => 8, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00329', 'posid' => 21, 'unitid' => 25, 'joblvlid' => 8, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00330', 'posid' => 15, 'unitid' => 17, 'joblvlid' => 8, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00331', 'posid' => 46, 'unitid' => 6, 'joblvlid' => 7, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00332', 'posid' => 18, 'unitid' => 25, 'joblvlid' => 7, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00333', 'posid' => 74, 'unitid' => 24, 'joblvlid' => 8, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00334', 'posid' => 74, 'unitid' => 24, 'joblvlid' => 8, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00335', 'posid' => 30, 'unitid' => 9, 'joblvlid' => 5, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00336', 'posid' => 75, 'unitid' => 6, 'joblvlid' => 6, 'paygrpid' => 2, 'role_access' => 7],
            ['empid' => '00337', 'posid' => 30, 'unitid' => 9, 'joblvlid' => 5, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00338', 'posid' => 76, 'unitid' => 7, 'joblvlid' => 7, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00339', 'posid' => 43, 'unitid' => 9, 'joblvlid' => 8, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00340', 'posid' => 43, 'unitid' => 9, 'joblvlid' => 8, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00341', 'posid' => 77, 'unitid' => 28, 'joblvlid' => 8, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00342', 'posid' => 79, 'unitid' => 4, 'joblvlid' => 4, 'paygrpid' => 1, 'role_access' => 2],
            ['empid' => '00343', 'posid' => 78, 'unitid' => 14, 'joblvlid' => 3, 'paygrpid' => 1, 'role_access' => 2],
            ['empid' => '00344', 'posid' => 80, 'unitid' => 4, 'joblvlid' => 8, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00345', 'posid' => 80, 'unitid' => 4, 'joblvlid' => 8, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00346', 'posid' => 80, 'unitid' => 4, 'joblvlid' => 8, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00347', 'posid' => 50, 'unitid' => 3, 'joblvlid' => 8, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00349', 'posid' => 30, 'unitid' => 9, 'joblvlid' => 5, 'paygrpid' => 2, 'role_access' => 2],
            ['empid' => '00348', 'posid' => 30, 'unitid' => 9, 'joblvlid' => 5, 'paygrpid' => 2, 'role_access' => 2],
            ['empid' => '00352', 'posid' => 15, 'unitid' => 19, 'joblvlid' => 8, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00351', 'posid' => 29, 'unitid' => 4, 'joblvlid' => 7, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00350', 'posid' => 46, 'unitid' => 6, 'joblvlid' => 7, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00353', 'posid' => 42, 'unitid' => 18, 'joblvlid' => 8, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00354', 'posid' => 46, 'unitid' => 6, 'joblvlid' => 7, 'paygrpid' => 2, 'role_access' => 3],
            ['empid' => '00355', 'posid' => 57, 'unitid' => 11, 'joblvlid' => 8, 'paygrpid' => 2, 'role_access' => 3],
        ];

        foreach ($employees as $emp) {
            $firstName = \fake()->firstName();
            $lastName = \fake()->lastName();
            $street = \fake()->streetAddress();
            $area = \fake()->word();
            $city = \fake()->city();
            $prov = \fake()->state();
            $code = \fake()->postcode();
            $salutation = \fake()->randomElement(['Mr.', 'Ms.']);

            $account = Account::updateOrCreate(['empid' => $emp['empid']], [
                'empid' => $emp['empid'],
                'fname' => $firstName,
                'lname' => $lastName,
                'mname' => \fake()->lastName(),
                'password' => Hash::make('admin123'),
                'email' => strtolower($firstName) . strtolower($lastName) . \fake()->randomElement(['@example.com', '@yahoo.com', '@gmail.com']),
                'nickname' => strtolower($firstName),
                'bdate' => \fake()->dateTimeBetween('-24 years', '-18 years')->format('Y-m-d'),
                'birth_place' => \fake()->city(),
                'emergency_name' => \fake()->name(),
                'emergency_number' => '09' . \fake()->numerify('#########'),
                'relationship' => \fake()->randomElement(['Mother', 'Father', 'Sister', 'Brother', 'Spouse', 'Child', 'Friend', 'Relative']),
                'addr_street' => $street,
                'addr_area' => $area,
                'addr_city' => $city,
                'addr_prov' => $prov,
                'addr_code' => $code,
                'per_street' => $street,
                'per_area' => $area,
                'per_city' => $city,
                'per_prov' => $prov,
                'per_code' => $code,
                'salutation' => $salutation,
                'cnumber' => '09' . \fake()->numerify('#########'),
                'gender' => $salutation === 'Mr.' ? 'Male' : 'Female',
                'civil_status' => \fake()->randomElement(['Single', 'Married', 'Widowed', 'Separated']),
                'dependents' => \fake()->numberBetween(1, 10),
                'nationality' => 1,
                'religion' => 'Roman Catholic',
                'bloodtype' => \fake()->randomElement(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-']),
                'height' => \fake()->numberBetween(100, 300),
                'weight' => \fake()->numberBetween(100, 300),
                'tin' => \fake()->numerify('###-###-###'),
                'sss' => \fake()->numerify('##-#######-#'),
                'philhealth' => \fake()->numerify('####-####-####'),
                'pag_ibig' => \fake()->numerify('####-####-####'),
                'bankid' => \fake()->randomElement([1, 2]),
                'bank_account' => \fake()->numerify('#############'),
                'addr_flag' => 1,
                'role_access' => $emp['role_access'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $hdate = \fake()->dateTimeBetween('2014-01-01', '2024-01-01');
            AccountJob::updateOrCreate(['idacct' => $account->id], [
                'idacct' => $account->id,
                'posid' => $emp['posid'],
                'unitid' => $emp['unitid'],
                'joblvlid' => $emp['joblvlid'],
                'empstat' => 5,
                'laborid' => 1,
                'paygrpid' => $emp['paygrpid'],
                'salary' => $this->getPhSalaryForJobLvl($emp['joblvlid']),
                'hdate' => $hdate->format('Y-m-d'),
                'rdate' => $hdate->modify('+' . \fake()->numberBetween(5, 6) . ' months')->format('Y-m-d'),
            ]);
        }
    }

    /**
     * Get realistic Philippine monthly basic salary based on job level ID.
     *
     * Level 1: General Manager                    (₱150,000 - ₱180,000)
     * Level 2: Executive Assist Manager / Manager (₱110,000 - ₱140,000)
     * Level 3: Executive Committee                 (₱85,000 - ₱105,000)
     * Level 4: Department Head                    (₱65,000 - ₱80,000)
     * Level 5: Assistant Department Head          (₱45,000 - ₱60,000)
     * Level 6: Section Head                       (₱32,000 - ₱42,000)
     * Level 7: Supervisor                         (₱24,000 - ₱30,000)
     * Level 8: Rank & File                        (₱16,000 - ₱22,000)
     */
    private function getPhSalaryForJobLvl(?int $joblvlid): float
    {
        return match ($joblvlid) {
            1 => (float) \fake()->numberBetween(150000, 180000),
            2 => (float) \fake()->numberBetween(110000, 140000),
            3 => (float) \fake()->numberBetween(85000, 105000),
            4 => (float) \fake()->numberBetween(65000, 80000),
            5 => (float) \fake()->numberBetween(45000, 60000),
            6 => (float) \fake()->numberBetween(32000, 42000),
            7 => (float) \fake()->numberBetween(24000, 30000),
            8 => (float) \fake()->numberBetween(16000, 22000),
            default => (float) \fake()->numberBetween(18000, 35000),
        };
    }
}
