<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cicilan;
use App\Models\Mobil;
use App\Models\Order;
use App\Models\PaketKredit;
use App\Models\Pembeli;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function me() {
        try {
            $data = Pembeli::where('ktp', auth()->user()->ktp)->first();

            return $this->SuccessResponse(200, 'OK', $data);
        } catch (\Throwable $th) {
            return $this->ErrorResponse(500, 'INTERNAL SERVER ERROR', $th->getMessage());
        }
    }

    public function mobil(Request $request) {
        try {
            if ($request->only) {
                $select = explode(',', $request->only);

                $data = Mobil::query();
                foreach($select as $only) {
                    $data = $data->select($only);
                }
                $data = $data->get();
            } else {
                $data = Mobil::get();
            }

            return $this->SuccessResponse(200, 'OK', $data);
        } catch (\Throwable $th) {
            return $this->ErrorResponse(500, 'INTERNAL SERVER ERROR', $th->getMessage());
        }
    }

    public function mobilShow(Request $request, $kode) {
        try {
            $data = Mobil::find($kode);

            return $this->SuccessResponse(200, 'OK', $data);
        } catch (\Throwable $th) {
            return $this->ErrorResponse(500, 'INTERNAL SERVER ERROR', $th->getMessage());
        }
    }

    public function paket(Request $request) {
        try {
            $data = PaketKredit::get();

            return $this->SuccessResponse(200, 'OK', $data);
        } catch (\Throwable $th) {
            return $this->ErrorResponse(500, 'INTERNAL SERVER ERROR', $th->getMessage());
        }
    }

    public function paketShow(Request $request, $kode) {
        try {
            $data = PaketKredit::find($kode);

            return $this->SuccessResponse(200, 'OK', $data);
        } catch (\Throwable $th) {
            return $this->ErrorResponse(500, 'INTERNAL SERVER ERROR', $th->getMessage());
        }
    }

    public function order(Request $request) {
        try {
            $data = Order::query()->where('ktp', auth()->user()->ktp)->with('mobil', 'paket_kredit')->orderBy('created_at', 'desc');
            if ($request->type) {
                $data->where('type_pembayaran', $request->type);
            }
            $data = $data->get();
            return $this->SuccessResponse(200, 'OK', $data);
        } catch (\Throwable $th) {
            return $this->ErrorResponse(500, 'INTERNAL SERVER ERROR', $th->getMessage());
        }
    }

    public function showOrder($id) {
        try {
            $data = Order::where('kode_transaksi', $id)->with('mobil', 'paket_kredit', 'cicilan')->first();

            return $this->SuccessResponse(200, 'OK', $data);
        } catch (\Throwable $th) {
            return $this->ErrorResponse(500, 'INTERNAL SERVER ERROR', $th->getMessage());
        }
    }

    public function newOrder(Request $request) {
        try {
            $data = $request->validate([
                'kode_mobil' => 'required|exists:mobil,kode_mobil',
                'kode_paket' => 'nullable|exists:paket_kredit,kode_paket',
                'type_pembayaran' => 'required|in:cash,kredit',
                'total_pembayaran' => 'nullable',
            ]);

            $mobil = Mobil::find($request->kode_mobil);
            $data['ktp'] = auth()->user()->ktp;
            $data['total_harga'] = $mobil->harga;
            $data['total_pembayaran'] = $mobil->harga;
            $data['tanggal_bayar'] = date('Y-m-d');

            if ($request->type_pembayaran == 'kredit') {
                $kredit = PaketKredit::find($request->kode_paket);
                $data['total_pembayaran'] = floor($mobil->harga * $kredit->uang_muka / 100);
            }

            DB::beginTransaction();
            $data = Order::create($data);

            if ($data->type_pembayaran == 'kredit') {
                $sisaCicilan = $mobil->harga - $data->total_pembayaran; // pokok pinjaman
                $n = $kredit->jumlah_cicilan; // tenor dalam bulan
                $i = ($kredit->bunga / 100) / 12; // bunga bulanan (misal 6% / 12)

                // Hitung angsuran per bulan dengan rumus anuitas
                $angsuran = ($sisaCicilan * $i) / (1 - pow(1 + $i, -$n));

                $noCicilan = 1;
                $sisaPokok = $sisaCicilan;

                for ($bulan = 1; $bulan <= $n; $bulan++) {
                    // bunga bulan ini = sisa pokok × i
                    $bungaBulanIni = $sisaPokok * $i;
                    // pokok bulan ini = angsuran - bunga bulan ini
                    $pokokBulanIni = $angsuran - $bungaBulanIni;
                    // kurangi sisa pokok
                    $sisaPokok -= $pokokBulanIni;

                    Cicilan::create([
                        'kode_transaksi' => $data->kode_transaksi,
                        'cicilan_ke'     => $noCicilan++,
                        'jatuh_tempo'    => Carbon::now()->addMonths($bulan),
                        'total_bayar'    => $angsuran,        // simpan angka asli (bisa 21,345.56)
                        'pokok'          => $pokokBulanIni,
                        'bunga'          => $bungaBulanIni,
                    ]);
                }
            }

            DB::commit();
            return $this->SuccessResponse(200, 'OK', $data);
        } catch (\Throwable $th) {
            DB::rollBack();
            return $this->ErrorResponse(402, 'BAD REQUEST', $th->getMessage());
        }
    }

    public function cicilan(Request $request) {
        try {
            $data = Cicilan::where('ktp', auth()->user()->ktp)->get();

            return $this->SuccessResponse(200, 'OK', $data);
        } catch (\Throwable $th) {
            return $this->ErrorResponse(500, 'INTERNAL SERVER ERROR', $th->getMessage());
        }
    }

    public function updateCicilan(Request $request, $trx, $id) {
        try {
            $query = Cicilan::where('kode_transaksi', $trx)->get();
            $cicilan = $query->find($id);

            if ($cicilan->cicilan_ke > 1) {
                $oldCicilan = $query->where('cicilan_ke', $cicilan->cicilan_ke-1)->first();
                if ($oldCicilan->status_cicilan != 'lunas') return back()->with('error', 'selesaikan cicilan sebelumnya terlebih dahulu');
            }

            $cicilan->update(['status_cicilan' => 'lunas']);

            return $this->SuccessResponse(200, 'OK', $cicilan);
        } catch (\Throwable $th) {
            return $this->ErrorResponse(500, 'INTERNAL SERVER ERROR', $th->getMessage());
        }
    }
}