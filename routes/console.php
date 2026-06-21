<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Terbitkan artikel terjadwal tiap menit (PRD §6.4).
Schedule::command('articles:publish-scheduled')->everyMinute()->withoutOverlapping();

// Regenerasi sitemap tiap jam (PRD §6.5).
Schedule::command('berita:sitemap')->hourly();

