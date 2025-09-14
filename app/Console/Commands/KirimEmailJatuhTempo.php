<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Cicilan;
use Illuminate\Support\Facades\Mail;
use App\Mail\JatuhTempoMail;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class KirimEmailJatuhTempo extends Command
{
    protected $signature = 'cicilan:kirim-email';
    protected $description = 'Kirim email ke user yang cicilannya jatuh tempo';

    public function handle()
    {
        $today = Carbon::today();
        $cicilans = Cicilan::where('tanggal_jatuh_tempo', $today)->with('order.mobil', 'order.pembeli')->get();

        foreach ($cicilans as $cicilan) {
            if ($cicilan->order && $cicilan->order->pembeli && $cicilan->order->mobil) {
                try {
                    Mail::to($cicilan->order->pembeli->email)
                        ->send(new JatuhTempoMail($cicilan));
                    $this->info('Email dikirim ke ' . $cicilan->order->pembeli->email);
                } catch (\Exception $e) {
                    Log::error('Gagal mengirim email untuk Cicilan ID '.$cicilan->kode_cicilan.': '.$e->getMessage());
                    $this->error('Cicilan ID '.$cicilan->kode_cicilan.' gagal: '.$e->getMessage());
                }
            } else {
                    Log::error('Gagal mengirim email untuk Cicilan ID '.$cicilan->kode_cicilan);
                $this->warn('Cicilan ID '.$cicilan->kode_cicilan.' gagal: relasi tidak lengkap.');
            }
        }
    }
}