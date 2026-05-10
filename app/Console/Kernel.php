<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Jalankan pengecekan expired booking setiap 1 menit
        $schedule->command('bookings:expire')
                 ->everyMinute()
                 ->withoutOverlapping()   // Cegah double-run jika command sebelumnya belum selesai
                 ->runInBackground()      // Tidak block scheduler process
                 ->appendOutputTo(storage_path('logs/bookings-expire.log'));
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}

