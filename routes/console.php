<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('dashboard:summary', function () {
    $this->info('Startup India Progress Monitoring Dashboard is installed.');
})->purpose('Show dashboard installation summary');
