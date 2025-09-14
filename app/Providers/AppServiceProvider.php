<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Cicilan;
use Carbon\Carbon;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot()
    {
        // Share data cicilan jatuh tempo ke semua view admin.*
        View::composer('admin.*', function ($view) {
            $jatuhTempo = Cicilan::with(['order.pembeli', 'order.mobil'])
                ->where('status_cicilan', 'belum_lunas')
                ->whereDate('jatuh_tempo', '<', Carbon::now())
                ->get();

            $view->with([
                'jatuh_tempo' => $jatuhTempo,
                'jatuh_tempo_count' => $jatuhTempo->count(),
            ]);
        });
    }
}