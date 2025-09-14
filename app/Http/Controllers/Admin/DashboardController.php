<?php

// DashboardController.php
namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Cicilan;
use App\Models\Mobil;
use App\Models\Order;
use App\Models\PaketKredit;
use App\Models\LogActivity;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function dashboard()
    {
        // Statistik total
        $totalMobil = Mobil::count();
        $totalPaketKredit = PaketKredit::count();
        $totalCash = Order::where('type_pembayaran', 'cash')->count();
        $totalKredit = Order::where('type_pembayaran', 'kredit')->count();

        // Pemasukan bulan ini (cash + kredit) yang sudah lunas
        $awalBulan = Carbon::now()->startOfMonth()->toDateString();
        $akhirBulan = Carbon::now()->endOfMonth()->toDateString();

        // Cash lunas bulan ini
        $cashBulanIni = Order::where('type_pembayaran', 'cash')
            ->whereBetween('created_at', [$awalBulan, $akhirBulan])
            ->sum('total_pembayaran');

        // Kredit DP bulan ini
        $kreditDPBulanIni = Order::where('type_pembayaran', 'kredit')
            ->whereBetween('created_at', [$awalBulan, $akhirBulan])
            ->sum('total_pembayaran');

        // Cicilan lunas bulan ini
        $cicilanLunasBulanIni = Cicilan::where('status_cicilan', 'lunas')
            ->whereBetween('jatuh_tempo', [$awalBulan, $akhirBulan])
            ->sum('total_bayar');

        $pemasukanBulanIni = $cashBulanIni + $kreditDPBulanIni + $cicilanLunasBulanIni;

        // Total pemasukan seluruhnya yang sudah lunas
        $cashTotal = Order::where('type_pembayaran', 'cash')->sum('total_pembayaran');
        $kreditDPTotal = Order::where('type_pembayaran', 'kredit')->sum('total_pembayaran');
        $cicilanLunasTotal = Cicilan::where('status_cicilan', 'lunas')->sum('total_bayar');

        $totalPemasukan = $cashTotal + $kreditDPTotal + $cicilanLunasTotal;

        // Data chart 7 hari terakhir
        $chartLabels = [];
        $chartCash = [];
        $chartKredit = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $chartLabels[] = $date->format('d M');

            $cashCount = Order::where('type_pembayaran', 'cash')
                                ->whereDate('created_at', $date)
                                ->count();
            $kreditCount = Order::where('type_pembayaran', 'kredit')
                                ->whereDate('created_at', $date)
                                ->count();

            $chartCash[] = $cashCount;
            $chartKredit[] = $kreditCount;
        }

        // 5 log activity terakhir
        $logActivity = LogActivity::with('user')->latest()->take(5)->get();

        return view('admin.pages.dashboard.dashboard', compact(
            'totalMobil',
            'totalPaketKredit',
            'totalCash',
            'totalKredit',
            'chartLabels',
            'chartCash',
            'chartKredit',
            'logActivity',
            'pemasukanBulanIni',
            'totalPemasukan'
        ));
    }
}
