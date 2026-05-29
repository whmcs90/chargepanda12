<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        $schedule->command('cp:followup-reminder')->dailyAt('00:00');
        $schedule->command('cp:subscription-renewal')->dailyAt('00:00');
        $schedule->command('cp:check-updates')->hourly();

        // Demo site: refresh all demo data every day at 3:00 AM
        // Only runs when APP_ENV=demo (guarded inside the command itself too)
        if (app()->environment('demo')) {
            $schedule->command('demo:refresh', ['--force'])->dailyAt('03:00');
        }
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
