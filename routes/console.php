<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('load:demo', function () {
    $this->call('db:seed', ['--force' => true]);
    $this->call('db:seed', ['--class' => 'Database\\Seeders\\DemoSeeder', '--force' => true]);
    $this->info('Demo data loaded.');
})->purpose('Load demo employees, shops, products, and sample orders');
