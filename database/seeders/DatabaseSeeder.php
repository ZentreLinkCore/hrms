<?php

namespace Database\Seeders;


// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Database\Seeders\AccClassification\TransactionClass;
use Database\Seeders\AccClassification\TransactionType;
use Database\Seeders\AccClassification\LoanTypeSeeder;
use Database\Seeders\Access\AccType;
use Database\Seeders\Accounjob\UpdateWshift;
use Database\Seeders\Account\Accounts;
use Database\Seeders\Allowances\EmployeeAllowances;
use Database\Seeders\Awards\AwardsSeeder;
use Database\Seeders\ChartofAccount\ChartofAccount;
use Database\Seeders\Classification\Units;
use Database\Seeders\Classification\Unittype;
use Database\Seeders\Company\Company;
use Database\Seeders\Company\CompanyAttachment;
use Database\Seeders\Company\Industry;
use Database\Seeders\Company\Nationality;
use Database\Seeders\Company\Site;
use Database\Seeders\Country\Municipality;
use Database\Seeders\Country\Province;
use Database\Seeders\Country\Region;
use Database\Seeders\DisciplinaryAction\DisciplinaryActionSeeder;
use Database\Seeders\Incident\IncidentReportSeeder;
use Database\Seeders\Biometric\BiometricDeviceSeeder;
use Database\Seeders\Educational\Educational;
use Database\Seeders\EmployeeStatus\EmployeeStatus;
use Database\Seeders\EmploymentHistory\EmploymentHistory;
use Database\Seeders\F00013\Holidays;
use Database\Seeders\Joblvl\Joblvl;
use Database\Seeders\Leaves\AccountLeaves;
use Database\Seeders\Leaves\Leaves;
use Database\Seeders\Licences\LicensesSeeder;
use Database\Seeders\PayGroup\PayGroup;
use Database\Seeders\Payroll\AnnualPeriod;
use Database\Seeders\Payroll\BankSeeder;
use Database\Seeders\Payroll\OvertimeRateSeeder;
use Database\Seeders\Payroll\Period;
use Database\Seeders\Payroll\SssContributionTableSeeder;
use Database\Seeders\Position\Position;
use Database\Seeders\Preferences\PreferencesSeeder;
use Database\Seeders\PreferencesMeasure\PreferencesMeasure;
use Database\Seeders\SalaryAdjustmentTypesSeeder;
use Database\Seeders\SAPCode\SAPCode;
use Database\Seeders\Shift\Shift;
use Database\Seeders\Timesheet\Timesheet;
use Database\Seeders\TrainingsOrExam\TrainingsOrExam;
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
            Educational::class,
            EmploymentHistory::class,
            TrainingsOrExam::class,
            LicensesSeeder::class,
            DisciplinaryActionSeeder::class,
            IncidentReportSeeder::class,
            BiometricDeviceSeeder::class,
            AwardsSeeder::class,
            PreferencesSeeder::class,
            PreferencesMeasure::class,
            Period::class,
            AnnualPeriod::class,
            EmployeeAllowances::class,
            Leaves::class,
            AccountLeaves::class,
            // Timesheet::class,
            Holidays::class,
            ChartofAccount::class,
            SAPCode::class,
            TransactionClass::class,
            TransactionType::class,
            LoanTypeSeeder::class,
            SalaryAdjustmentTypesSeeder::class,
            AttendanceResolutionSeeder::class,
            ApproverMatrixSeeder::class,
            ShiftExtraColumnsSeeder::class,
            LeavesExtraColumnsSeeder::class,
            NsdTableSeeder::class,
            BankSeeder::class,
            OvertimeRateSeeder::class,
            SssContributionTableSeeder::class,
            StatutoryPeriodTypeSeeder::class,
            BirTaxTableSeeder::class,
            ConversationSeeder::class,
        ]);
    }
}
