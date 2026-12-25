<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Console\Scheduling\Schedule;
use App\Models\Location;


/*
|--------------------------------------------------------------------------
| Scheduled Tasks (Laravel 11)
|--------------------------------------------------------------------------
*/

return function (Schedule $schedule) {

    $schedule->command('alerts:contracts')->daily();

    $schedule->call(function () {
        Location::where('etat', 'en_cours')
            ->whereDate('date_fin', '<', now())
            ->update(['etat' => 'terminee']);
    })->daily();
    

    Schedule::command('contrats:sync-status')->everyMinute();


};
