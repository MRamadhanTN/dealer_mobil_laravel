<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\FileUpload;
use App\Http\Controllers\Controller;
use App\Models\LogActivity;
use App\Models\Mobil;
use Illuminate\Http\Request;

class MobilController extends Controller
{
    public function index(Request $request) {
        $data['mobil'] = Mobil::get();

        return view('admin.pages.data_master.mobil.mobil', $data);
    }

    public function show(Request $request, $id) {
        $data['mobil'] = Mobil::findOrFail($id);

        return view('admin.pages.data_master.mobil.show', $data);
    }

    public function create(Request $request) {
        $data['title'] = "TAMBAH";

        return view('admin.pages.data_master.mobil.form', $data);
    }

    public function edit(Request $request, $id) {
        $data['title'] = "UPDATE";
        $data['mobil'] = Mobil::findOrFail($id);

        return view('admin.pages.data_master.mobil.form', $data);
    }

    public function store(Request $request) {
    try {
        $data = $request->validate([
            'merk' => 'required|min:2',
            'type' => 'required|min:2',
            'warna' => 'required',
            'harga' => 'required',
            'gambar' => 'nullable|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = FileUpload::file_upload('mobil', $request->gambar);
        }

        $data['harga'] = str_replace('.', '', $data['harga']);
        Mobil::create($data);

        LogActivity::create([
            'user_id' => auth()->id(),
            'activity' => 'Menambahkan mobil: '.$data['merk'].' '.$data['type']
        ]);

        return redirect()->route('admin.mobil')
            ->with('success', 'Data mobil berhasil ditambahkan');
        } catch (\Exception $e) {
            return redirect()->route('admin.mobil')
                ->with('error', 'Gagal menambahkan data mobil ' . $e->getMessage());
        }
    }

public function update(Request $request, $id) {
    try {
        $data = $request->validate([
            'merk' => 'required|min:2',
            'type' => 'required|min:2',
            'warna' => 'required',
            'harga' => 'required',
            'gambar' => 'nullable|max:2048',
        ]);

        $query = Mobil::findOrFail($id);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = FileUpload::file_upload(
                'mobil',
                $request->gambar,
                $query->gambar ? $query->gambar : null
            );
        }

        $data['harga'] = str_replace('.', '', $data['harga']);
        $query->update($data);

        LogActivity::create([
            'user_id' => auth()->id(),
            'activity' => 'Memperbarui mobil ID '.$id.' menjadi: '.$data['merk'].' '.$data['type']
        ]);

        return redirect()->route('admin.mobil')
            ->with('success', 'Data mobil berhasil diedit');
        } catch (\Exception $e) {
            return redirect()->route('admin.mobil')
                ->with('error', 'Gagal memperbarui data mobil ' . $e->getMessage());
        }
    }


    public function delete(Request $request, $id)
    {
        try {
            $data = Mobil::findOrFail($id);

            // kalau ada gambar, hapus juga filenya
            if ($data->gambar && file_exists(storage_path('app/public/'.$data->gambar))) {
                unlink(storage_path('app/public/'.$data->gambar));
            }

            $data->delete();

            LogActivity::create([
                'user_id' => auth()->id(),
                'activity' => 'Menghapus mobil: '.$data->merk.' '.$data->type
            ]);

        return redirect()->back()->with('success', 'Berhasil menghapus data mobil');
            } catch (\Exception $e) {
                return redirect()->back()->with('error', 'Gagal menghapus data mobil. '.$e->getMessage());
            }
        }
}
