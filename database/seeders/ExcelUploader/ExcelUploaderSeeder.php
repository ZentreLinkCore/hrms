<?php

namespace Database\Seeders\ExcelUploader;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ExcelUploaderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('excel_uploader')->insert([
            [
                'template' => 'Business Units',
                'filename' => 'business_units.xlsx',
                'foldername' => 'business_units',
                'phpfile' => 'BusinessUnitsController.php',
                'column' => 'Unit Name, Unit Under, Type'
            ],
            [
                'template' => 'Company Profile',
                'filename' => 'company_profile.xlsx',
                'foldername' => 'company_profile',
                'phpfile' => 'CompanyProfileController.php',
                'column' => 'Unit Type, RDO, Company Name, Contact Number, Fax Number, Email, Type, Industry,
                             Size, Website, BIR Number, SSS Number, Pag-ibig Number, Philhealth Number, Building Address,
                             Street, Baranggay, City, Province, Zip Code'
            ],
            [
                'template' => 'Position',
                'filename' => 'position.xlsx',
                'foldername' => 'position',
                'phpfile' => 'PositionController.php',
                'column' => 'Unit, Name'
            ],
            [
                'template' => 'Employee',
                'filename' => 'employee.xlsx',
                'foldername' => 'employee',
                'phpfile' => 'EmployeeController.php',
                'column' => ''
            ]
        ]);
    }
}
