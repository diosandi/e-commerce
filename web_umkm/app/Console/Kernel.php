<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use App\Console\Commands\TestRajaOngkir;
use App\Console\Commands\SetRajaOngkirApiKey;
use App\Console\Commands\ReleaseExpiredStock;
use App\Console\Commands\FixCanceledOrderStock;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        TestRajaOngkir::class,
        SetRajaOngkirApiKey::class,
        ReleaseExpiredStock::class,
        FixCanceledOrderStock::class,
    ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        // Release expired order stock every hour
        $schedule->command('stock:release-expired')->hourly();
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