<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogActivity;
use App\Models\Pembeli;
use Illuminate\Http\Request;

class PembeliController extends Controller
{
    public function index(Request $request) {
        $data['pembeli'] = Pembeli::paginate(1);

        return view('admin.pages.pelanggan.pembeli.pembeli', $data);
    }

    public function show(Request $request, $id) {
        $data['pembeli'] = Pembeli::findOrFail($id);

        LogActivity::create([
            'user_id' => auth()->id(),
            'activity' => "Melihat detail pembeli: {$data['pembeli']->nama} (KTP: {$data['pembeli']->ktp})"
        ]);

        return view('admin.pages.pelanggan.pembeli.show', $data);
    }

    public function create(Request $request) {
        $data['title'] = "TAMBAH";

        return view('admin.pages.pelanggan.pembeli.form', $data);
    }

    public function edit(Request $request, $id) {
        $data['title'] = "UPDATE";
        $data['pembeli'] = Pembeli::findOrFail($id);

        return view('admin.pages.pelanggan.pembeli.form', $data);
    }

    public function store(Request $request) {
        $data = $request->validate([
            'ktp' => 'required|unique:pembeli,ktp',
            'email' => 'required|email|unique:pembeli,email',
            'password' => 'required|min:8',
            'alamat' => 'required',
            'nama' => 'required',
            'telp' => 'required',
        ]);

        $data['password'] = bcrypt($request->password);
        Pembeli::create($data);

        Pembeli::create($data);

        LogActivity::create([
            'user_id' => auth()->id(), // pastikan admin login
            'activity' => "Menambahkan pembeli baru: {$data['nama']} (KTP: {$data['ktp']})"
        ]);

        return redirect()->route('admin.pembeli');
    }

    public function update(Request $request, $id) {
        try {
            $data = $request->validate([
                'ktp' => 'required|unique:pembeli,ktp,'.$id.',ktp',
                'email' => 'required|email|unique:pembeli,email,'.$id.',ktp',
                'password' => 'nullable|min:8',
                'alamat' => 'nullable',
                'nama' => 'nullable',
                'telp' => 'nullable',
            ]);

            $query = Pembeli::findOrFail($id);
            if ($request->password) {
                $data['password'] = bcrypt($request->password);
            }
            $query->update($data);
            LogActivity::create([
                'user_id' => auth()->id(),
                'activity' => "Memperbarui data pembeli: {$query->nama} (KTP: {$query->ktp})"
            ]);

            return redirect()->route('admin.pembeli')->with('success', 'berhasil menghapus data pembeli');
        } catch (\Throwable $th) {
            return back()->with('error', 'Gagal memperbarui data pembeli');
        }
    }

    public function delete(Request $request, $id) {
        $data = Pembeli::findOrFail($id);
        $data->delete();

        LogActivity::create([
            'user_id' => auth()->id(),
            'activity' => "Menghapus pembeli: {$data->nama} (KTP: {$data->ktp})"
        ]);

        return redirect()->back()->with('success', 'berhasil menghapus data pembeli');
    }
}
