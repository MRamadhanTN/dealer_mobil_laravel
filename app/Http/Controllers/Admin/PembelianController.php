<?php

namespace App\Http\Controllers\Admin;

use App\Exports\OrderExport;
use App\Http\Controllers\Controller;
use App\Models\Cicilan;
use App\Models\LogActivity;
use App\Models\Mobil;
use App\Models\Order;
use App\Models\PaketKredit;
use App\Models\Pembeli;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Mail;
use App\Mail\JatuhTempoMail;

class PembelianController extends Controller
{
    public function index(Request $request) {
        $awal_bulan = Carbon::now()->startOfMonth()->toDateString();
        $akhir_bulan = Carbon::now()->endOfMonth()->toDateString();

        if ($request->type_pembayaran == 'kredit') {
            $data['pembelian'] = Order::with('pembeli', 'mobil')
                ->where('type_pembayaran', 'kredit')
                ->get();

            $kodeTransaksi = $data['pembelian']->pluck('kode_transaksi');

            $cicil = Cicilan::whereIn('kode_transaksi', $kodeTransaksi)->get();

            // ✅ DP bulan ini
            $dpBulanIni = $data['pembelian']
                ->whereBetween('created_at', [$awal_bulan, $akhir_bulan])
                ->sum('total_pembayaran');

            // ✅ Cicilan lunas bulan ini
            $cicilanLunasBulanIni = $cicil
                ->whereBetween('jatuh_tempo', [$awal_bulan, $akhir_bulan])
                ->where('status_cicilan', 'lunas')
                ->sum('total_bayar');

            // ✅ Semua DP (semua bulan)
            $dpSemua = $data['pembelian']->sum('total_pembayaran');

            // ✅ Semua cicilan lunas (semua bulan)
            $cicilanSemuaLunas = $cicil->where('status_cicilan', 'lunas')->sum('total_bayar');

            $data['laporan'] = [
                'pendapatan_bulan_ini' => $cicilanLunasBulanIni + $dpBulanIni,
                'seluruh_pendapatan'   => $cicilanSemuaLunas + $dpSemua,
                'kredit_belum_lunas_bulan_ini' => $cicil
                    ->whereBetween('jatuh_tempo', [$awal_bulan, $akhir_bulan])
                    ->where('status_cicilan', 'belum_lunas')
                    ->count(),
                'dp_bulan_ini' => $dpBulanIni,
            ];
        } else {
            // CASH
            $data['pembelian'] = Order::with('pembeli', 'mobil')
                ->where('type_pembayaran', 'cash')
                ->get();

            $data['laporan'] = [
                'pendapatan_bulan_ini' => $data['pembelian']
                    ->whereBetween('created_at', [$awal_bulan, $akhir_bulan])
                    ->sum('total_pembayaran'),
                'seluruh_pendapatan' => $data['pembelian']->sum('total_pembayaran'),
                'kredit_belum_lunas_bulan_ini' => 0,
                'dp_bulan_ini' => 0,
            ];
        }

        return view('admin.pages.pembelian.pembelian', $data);
    }

    public function download(Request $request) {
        $data = Order::query()->with('pembeli', 'mobil', 'cicilan', 'paket_kredit');
        if ($request->type == 'now') {
            $data->whereDate('created_at', Carbon::now());
        } else {
            $date = explode('-', $request->daterange);
            $start = Carbon::parse($date[0])->format('Y-m-d');
            $end = Carbon::parse($date[1])->format('Y-m-d');
            $data->whereBetween('created_at', [$start, $end]);
        }

        $data = $data->get();
        if ($data->count() == 0)  return back()->with('error', 'no data found in that range.');

        return Excel::download(new OrderExport($data), 'pembelian.xlsx');
    }

    public function show(Request $request, $id) {
        $pembelian = Order::with('pembeli', 'mobil', 'paket_kredit', 'cicilan')->findOrFail($id);

        // DP (uang muka)
        $dp = $pembelian->type_pembayaran == 'kredit' ? $pembelian->total_pembayaran : 0;

        // total cicilan yang sudah dibayar
        $totalCicilanLunas = $pembelian->cicilan->where('status_cicilan', 'lunas')->sum('total_bayar');


        // total pembayaran yang sudah masuk = DP + cicilan lunas
        $totalPembayaran = $dp + $totalCicilanLunas;

        // total seluruh cicilan (pokok + bunga)
        $totalCicilan = $pembelian->cicilan->sum('total_bayar');

        // sisa pembayaran = seluruh cicilan - yang sudah dibayar
        $sisaPembayaran = ($totalCicilan + $dp) - $totalPembayaran;

        // total bayar 12 bulan (DP + cicilan anuitas) untuk ditampilkan
        if ($pembelian->type_pembayaran == 'kredit') {
            $pokok = $pembelian->mobil->harga - $dp;
            $i = ($pembelian->paket_kredit->bunga / 100) / 12;
            $n = $pembelian->paket_kredit->jumlah_cicilan;
            $angsuran = ($pokok * $i) / (1 - pow(1 + $i, -$n));
            $totalBayar12Bulan = $dp + $pembelian->cicilan->sum('total_bayar');
        } else {
            $totalBayar12Bulan = $pembelian->total_harga;
        }

        // cek jatuh tempo cicilan
        foreach ($pembelian->cicilan as $cicilan) {
            $cicilan->jatuh_tempo_status = ($cicilan->status_cicilan == 'belum_lunas' && Carbon::parse($cicilan->jatuh_tempo)->lt(Carbon::now()))
                ? 'jatuh_tempo'
                : 'aman';
        }

        return view('admin.pages.pembelian.show', [
            'pembelian' => $pembelian,
            'totalPembayaran' => $totalPembayaran,
            'sisaPembayaran' => $sisaPembayaran,
            'totalBayar12Bulan' => $totalBayar12Bulan,
            'type_pembayaran'  => $request->get('type_pembayaran') ?? $pembelian->type_pembayaran,
        ]);
    }


    public function create(Request $request) {
        $data['pembeli'] = Pembeli::pluck('nama', 'ktp');
        $data['mobil'] = Mobil::select('kode_mobil', 'merk', 'type', 'harga')->get();
        $data['paket'] = PaketKredit::get();
        $data['title'] = "TAMBAH";

        return view('admin.pages.pembelian.form', $data);
    }

    public function edit(Request $request, $id) {
        $data['title'] = "UPDATE";
        $data['pembelian'] = Order::findOrFail($id);

        return view('admin.pages.pembelian.form', $data);
    }

    public function store(Request $request) {
        DB::beginTransaction();
        $data = $request->validate([
            'ktp' => 'required|exists:pembeli,ktp',
            'kode_mobil' => 'required|exists:mobil,kode_mobil',
            'type_pembayaran' => 'required|in:cash,kredit',
            'kode_paket' => 'nullable|exists:paket_kredit,kode_paket',
        ]);

        $mobil = Mobil::find($request->kode_mobil);
        $data['total_harga'] = $mobil->harga;
        if ($request->type_pembayaran == 'kredit') {
            $kredit = PaketKredit::find($request->kode_paket);
            $data['total_pembayaran'] = $mobil->harga * $kredit->uang_muka / 100;
        } else {
            $data['total_pembayaran'] = $mobil->harga;
        }
        $data['tanggal_bayar'] = date('Y-m-d');

        $order = Order::create($data);

        LogActivity::create([
            'user_id' => auth()->id(),
            'activity' => "Membuat pembelian baru dengan kode transaksi {$order->kode_transaksi}"
        ]);


        if ($order->type_pembayaran == 'kredit') {
            $sisaCicilan = $mobil->harga - $order->total_pembayaran; // pokok pinjaman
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
                    'kode_transaksi' => $order->kode_transaksi,
                    'cicilan_ke'     => $noCicilan++,
                    'jatuh_tempo'    => Carbon::now()->addMonths($bulan),
                    'total_bayar'    => $angsuran,        // simpan angka asli (bisa 21,345.56)
                    'pokok'          => $pokokBulanIni,
                    'bunga'          => $bungaBulanIni,
                ]);
            }
        }

        DB::commit();

        return redirect()->route('admin.pembelian', ['type_pembayaran' => $request->type_pembayaran])
                ->with('success', 'Berhasil membuat data pembelian');

    }

    public function update(Request $request, $id) {
        $data = $request->validate([
            'harga_min' => 'required|integer',
            'harga_max' => 'required|integer',
            'uang_muka' => 'required|integer',
            'jumlah_cicilan' => 'required|integer',
            'bunga' => 'required|integer',
        ]);

        if ($data['harga_max'] < $request['harga_min']) return redirect()->back()->with('error', 'harga max harus lebih tinggi')->withInput();

        $query = Order::findOrFail($id);
        $query->update($data);
        LogActivity::create([
            'user_id' => auth()->id(),
            'activity' => "Memperbarui data pembelian dengan kode transaksi {$query->kode_transaksi}"
        ]);

        return redirect()->route('admin.pembelian');
    }

    public function delete(Request $request, $id) {
        $data = Order::findOrFail($id);
        $data->delete();

        LogActivity::create([
            'user_id' => auth()->id(),
            'activity' => "Menghapus pembelian dengan kode transaksi {$data->kode_transaksi}"
        ]);

        return redirect()->back()->with('success', 'berhasil menghapus data pembelian');
    }

    // ✅ Ambil cicilan yang jatuh tempo & kirim email
    public function cekJatuhTempo()
    {
        $jatuhTempo = Cicilan::with('order.pembeli')
            ->where('status_cicilan', 'belum_lunas')
            ->whereDate('jatuh_tempo', '<', Carbon::now())
            ->get();

        foreach ($jatuhTempo as $cicilan) {
            $pembeli = $cicilan->order->pembeli;

            if ($pembeli && $pembeli->email) {
                Mail::to($pembeli->email)->send(new JatuhTempoMail($cicilan));
            }
        }

        $totalJatuhTempo = $jatuhTempo->count();

        $adminId = auth()->id() ?? 1; // 1 = ID user admin default
        LogActivity::create([
            'user_id' => $adminId,
            'activity' => "Mengirim notifikasi cicilan jatuh tempo ke {$totalJatuhTempo} pelanggan"
        ]);


        return response()->json([
            'message' => 'Notifikasi cicilan jatuh tempo berhasil dikirim',
            'total' => $jatuhTempo->count()
        ]);
    }
}