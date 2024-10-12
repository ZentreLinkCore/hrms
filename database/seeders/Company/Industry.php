<?php

namespace Database\Seeders\Company;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Industry extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         DB::statement("
                INSERT INTO `company_industry` (industry)
                VALUES ('Accounting Services'),
                       ('Airlines'),
                       ('Academe'),
                       ('Insurance'),
                       ('Logistics'),
                       ('Media'),
                       ('Software Development and Services'),
                       ('Banking'),
                       ('Hospitality'),
                       ('Manufacturing'),
                       ('Medical'),
                       ('Real Estate / Construction'),
                       ('Retail'),
                       ('Utilities'),
                       ('BPO'),
                       ('IT Office Systems And Services'),
                       ('Design'),
                       ('Engineering'),
                       ('Health and Beauty'),
                       ('Human Resources'),
                       ('Legal'),
                       ('Marketing'),
                       ('Sales'),
                       ('Transportation / Shipping'),
                       ('Security / Safety Control'),
                       ('Civil Services'),
                       ('Customer Service'),
                       ('Hotel and Tourism'),
                       ('Building / Architectural'),
                       ('General'),
                       ('Hotel and Restaurant');
         ");
    }
}
