<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// In app/Console/Kernel.php or routes/console.php
Schedule::call(function () {
    $files = Storage::disk('local')->files('attendance_pending');
    foreach ($files as $file) {
        $lastModified = Storage::disk('local')->lastModified($file);
        if (now()->timestamp - $lastModified > 3600) {
            Storage::disk('local')->delete($file);
        }
    }
})->hourly();