<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogActivity;
use App\Models\PaketKredit;
use Illuminate\Http\Request;

class PaketController extends Controller
{
    public function index(Request $request) {
        $data['paket'] = PaketKredit::get();

        return view('admin.pages.data_master.paket.paket', $data);
    }

    public function show(Request $request, $id) {
        $data['paket'] = PaketKredit::findOrFail($id);

        return view('admin.pages.data_master.paket.show', $data);
    }

    public function create(Request $request) {
        $data['title'] = "TAMBAH";

        return view('admin.pages.data_master.paket.form', $data);
    }

    public function edit(Request $request, $id) {
        $data['title'] = "UPDATE";
        $data['paket'] = PaketKredit::findOrFail($id);

        return view('admin.pages.data_master.paket.form', $data);
    }

    public function store(Request $request) {
        try {
            $data = $request->validate([
                // 'harga_min' => 'required',
                // 'harga_max' => 'required',
                'uang_muka' => 'required',
                'jumlah_cicilan' => 'required',
                'bunga' => 'required',
            ]);

            // $data['harga_min'] = str_replace('.', '', $data['harga_min']);
            // $data['harga_max'] = str_replace('.', '', $data['harga_max']);
            // if ($data['harga_max'] < $data['harga_min']) return redirect()->back()->with('error', 'harga max harus lebih tinggi')->withInput();

            PaketKredit::create($data);

            LogActivity::create([
                'user_id' => auth()->id(),
                'activity' => "Menambahkan paket kredit: Uang Muka {$data['uang_muka']}%, Jumlah Cicilan {$data['jumlah_cicilan']}, Bunga {$data['bunga']}%"
            ]);

            return redirect()->route('admin.paket')
            ->with('success', 'Data paket kredit berhasil ditambahkan');
        } catch (\Exception $e) {
            return redirect()->route('admin.paket')
                ->with('error', 'Gagal menambahkan data paket kredit ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id) {
        try {
            $data = $request->validate([
                // 'harga_min' => 'required',
                // 'harga_max' => 'required',
                'uang_muka' => 'required|integer',
                'jumlah_cicilan' => 'required|integer',
                'bunga' => 'required|integer',
            ]);

            // $data['harga_min'] = str_replace('.', '', $data['harga_min']);
            // $data['harga_max'] = str_replace('.', '', $data['harga_max']);
            if ($data['harga_max'] < $data['harga_min']) return redirect()->back()->with('error', 'harga max harus lebih tinggi')->withInput();

            $query = PaketKredit::findOrFail($id);
            $query->update($data);

            LogActivity::create([
                'user_id' => auth()->id(),
                'activity' => "Memperbarui paket kredit ID {$id}: Uang Muka {$data['uang_muka']}%, Jumlah Cicilan {$data['jumlah_cicilan']}, Bunga {$data['bunga']}%"
            ]);

            return redirect()->route('admin.paket')
                ->with('success', 'Data paket kredit berhasil diedit');
        } catch (\Exception $e) {
            return redirect()->route('admin.paket')
                ->with('error', 'Gagal memperbarui data paket kredit ' . $e->getMessage());
        }
    }

    public function delete(Request $request, $id) {
        try {
            $data = PaketKredit::findOrFail($id);
            $data->delete();

            LogActivity::create([
                'user_id' => auth()->id(),
                'activity' => "Menghapus paket kredit ID {$id}: Uang Muka {$data->uang_muka}%, Jumlah Cicilan {$data->jumlah_cicilan}, Bunga {$data->bunga}%"
            ]);

            return redirect()->back()->with('success', 'Berhasil menghapus data paket kredit');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus data paket kredit. '.$e->getMessage());
        }
    }
}
