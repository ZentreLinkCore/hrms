<?php

namespace Database\Seeders;


// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\User;
use Database\Seeders\Access\AccType;
use Database\Seeders\Accounjob\UpdateWshift;
use Database\Seeders\Classification\Units;
use Database\Seeders\Classification\Unittype;
use Database\Seeders\Company\Company;
use Database\Seeders\Company\Industry;
use Database\Seeders\Company\Nationality;
use Database\Seeders\Company\Site;
use Database\Seeders\Country\Municipality;
use Database\Seeders\Country\Province;
use Database\Seeders\Country\Region;
use Database\Seeders\EmployeeStatus\EmployeeStatus;
use Database\Seeders\Joblvl\Joblvl;
use Database\Seeders\Position\Position;
use Database\Seeders\Shift\Shift;
use Database\Seeders\User\Users;
use Database\Seeders\Labor\Labortype;
use Database\Seeders\PayGroup\PayGroup;
use Database\Seeders\Timesheet\Timesheet;
use Database\Seeders\Educational\Educational;
use Database\Seeders\EmploymentHistory\EmploymentHistory;
use Database\Seeders\TrainingsOrExam\TrainingsOrExam;
use Database\Seeders\Licences\LicensesSeeder;
use Database\Seeders\DisciplinaryAction\DisciplinaryActionSeeder;
use Database\Seeders\Translog\TranslogSeeder;
use Database\Seeders\Preferences\PreferencesSeeder;
use Database\Seeders\PreferencesMeasure\PreferencesMeasure;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $this->call([
            AccType::class,
            Units::class,
            Unittype::class,
            EmployeeStatus::class,
            Joblvl::class,
            Position::class,
            Users::class,
            Shift::class,
            Company::class,
            Industry::class,
            Site::class,
            Nationality::class,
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
            TranslogSeeder::class,
            PreferencesSeeder::class,
            PreferencesMeasure::class,
        ]);
    }
}
