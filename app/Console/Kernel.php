<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\JatuhTempoMail;
use App\Models\Cicilan;
use Carbon\Carbon;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */

protected function schedule(Schedule $schedule)
{
    $schedule->call(function () {
        // Panggil method cekJatuhTempo dari controller
        app(\App\Http\Controllers\Admin\PembelianController::class)->cekJatuhTempo();
    })->everyMinute(); // misal tiap hari jam 08:00
}

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
