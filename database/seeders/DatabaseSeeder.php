<?php

namespace Database\Seeders;


// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Database\Seeders\Access\AccType;
use Database\Seeders\Accounjob\UpdateWshift;
use Database\Seeders\Account\Accounts;
use Database\Seeders\Allowances\AllowanceType;
use Database\Seeders\Classification\Units;
use Database\Seeders\Classification\Unittype;
use Database\Seeders\Company\Company;
use Database\Seeders\Company\Industry;
use Database\Seeders\Company\Nationality;
use Database\Seeders\Company\Site;
use Database\Seeders\Company\CompanyAttachment;
use Database\Seeders\Country\Municipality;
use Database\Seeders\Country\Province;
use Database\Seeders\Country\Region;
use Database\Seeders\DisciplinaryAction\DisciplinaryActionSeeder;
use Database\Seeders\Educational\Educational;
use Database\Seeders\EmployeeStatus\EmployeeStatus;
use Database\Seeders\EmploymentHistory\EmploymentHistory;
use Database\Seeders\Joblvl\Joblvl;
use Database\Seeders\Licences\LicensesSeeder;
use Database\Seeders\PayGroup\PayGroup;
use Database\Seeders\Payroll\Period;
use Database\Seeders\Position\Position;
use Database\Seeders\Preferences\PreferencesSeeder;
use Database\Seeders\PreferencesMeasure\PreferencesMeasure;
use Database\Seeders\Shift\Shift;
use Database\Seeders\Timesheet\Timesheet;
use Database\Seeders\TrainingsOrExam\TrainingsOrExam;
use Database\Seeders\Awards\AwardsSeeder;
use Database\Seeders\F00013\Holidays;
use Database\Seeders\Leaves\Leaves;
use Database\Seeders\ChartofAccount\ChartofAccount;
use Database\Seeders\SAPCode\SAPCode;
use Database\Seeders\AccClassification\TransactionClass;
use Database\Seeders\ExcelUploader\ExcelUploaderSeeder;
use Database\Seeders\ChartofAccount\ChartofAccount;
use Database\Seeders\SAPCode\SAPCode;
use Database\Seeders\AccClassification\TransactionClass;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Account::factory(10)->create();

        $this->call([
            AccType::class,
            Units::class,
            Unittype::class,
            EmployeeStatus::class,
            Joblvl::class,
            Position::class,
            Accounts::class,
            Shift::class,
            Company::class,
            Industry::class,
            Site::class,
            Nationality::class,
            CompanyAttachment::class,
            Municipality::class,
            Province::class,
            Region::class,
            UpdateWshift::class,
            PayGroup::class,
            Timesheet::class,
            Educational::class,
            EmploymentHistory::class,
            TrainingsOrExam::class,
            LicensesSeeder::class,
            DisciplinaryActionSeeder::class,
            AwardsSeeder::class,
            PreferencesSeeder::class,
            PreferencesMeasure::class,
            Period::class,
            AllowanceType::class,
            Leaves::class,
            ExcelUploaderSeeder::class,
            Holidays::class,
            ChartofAccount::class,
            SAPCode::class,
            TransactionClass::class,
        ]);
    }
}
