<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schedule;


Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

Schedule::command('app:update-salary-effective-date')->daily();

// End the rendering/notice period: mark employees separated on their effective date.
Schedule::command('app:process-effective-separations')->daily();

Schedule::call(function () {
    Http::withHeaders([
        'apikey' => env('SUPABASE_KEY'),
    ])->get('https://pxkxgrajqvbrwqvmoiua.supabase.co/rest/v1/');
})->daily();
