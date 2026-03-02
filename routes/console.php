<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schedule;


Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

Schedule::command('app:update-salary-effective-date')->daily();

Schedule::call(function () {
    $url = config('services.supabase.url');
    $key = config('services.supabase.key');

    Http::withHeaders([
        'apikey' => $key,
        'Authorization' => 'Bearer ' . $key,
        'Content-Type' => 'application/json',
    ])->get($url);
})->daily();
