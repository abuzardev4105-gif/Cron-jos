<?php

use App\Console\Commands\DeleteOldPost;
use App\Console\Commands\TestCron;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();    //I add there hourly


Schedule::command(DeleteOldPost::class)->everyFiveSeconds();
Schedule::command(TestCron::class)->everyFiveMinutes();
