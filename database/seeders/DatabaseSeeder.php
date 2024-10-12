<?php

namespace Database\Seeders;


// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Database\Seeders\Classification\Units;
use Database\Seeders\Classification\Unittype;
use Database\Seeders\EmployeeStatus\EmployeeStatus;
use Database\Seeders\Joblvl\Joblvl;
use Database\Seeders\Position\Position;
use Database\Seeders\User\Users;
use Database\Seeders\Access\AccType;
use Database\Seeders\Labor\Labortype;
use Database\Seeders\PayGroup\PayGroup;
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
            Labortype::class,
            EmployeeStatus::class,
            Joblvl::class,
            Position::class,
            Users::class,
            PayGroup::class,
        ]);
    }
}
