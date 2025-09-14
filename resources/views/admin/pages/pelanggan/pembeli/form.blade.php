@extends('admin.app') {{-- pastikan ini sesuai dengan file master layout utama --}}

@section('title', $title ?? 'Dashboard') {{-- title halaman dinamis --}}

@section('content')
    <div class="container-fluid">
        @if (session('error'))
			<div class="alert alert-danger alert-dismissible fade show" role="alert">
				{{ session('error') }}
			</div>
		@endif

        <div class="card shadow mb-4">
            <div class="card-header py-3 d-sm-flex align-items-center justify-content-between">
                <h3 class="m-0 font-weight-bold text-primary">
					{{ isset($pembeli) ? 'Edit Data Pembeli' : 'Tambah Data Pembeli' }}
                </h3>
                <a href="{{ route('admin.pembeli') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
						class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali</a>
            </div>

            <div class="my-4 text-capitalize px-3">
                <form id="pembeliForm"
                @if (isset($pembeli))
                    onsubmit="confirmEdit(event, 'pembeliForm')"
                @endif
                action="{{ isset($pembeli) ? route('admin.pembeli.update', $pembeli->ktp) : route('admin.pembeli.store') }}" method="POST">
                    @csrf
                    @method('POST')
                    <x-form
                        label="Nomor Induk Kependudukan (NIK)"
                        name="ktp"
                        value="{{ $pembeli->ktp ?? '' }}"
                        placeholder="Masukkan NIK..."
                    />
                    <x-form
                        label="nama"
                        name="nama"
                        value="{{ $pembeli->nama ?? '' }}"
                        placeholder="Masukkan nama..."
                    />
                    <x-form
                        label="email"
                        name="email"
                        value="{{ $pembeli->email ?? '' }}"
                        placeholder="Masukkan email..."
                    />
                    @if (!isset($pembeli))
                        <x-form
                            label="password"
                            name="password"
                            value="{{ $pembeli->password ?? '' }}"
                            placeholder="Masukkan password..."
                        />
                    @endif
                    <x-form
                        label="telp"
                        name="telp"
                        value="{{ $pembeli->telp ?? '' }}"
                        placeholder="Masukkan telp..."
                    />
                    <x-textarea
                        label="alamat"
                        name="alamat"
                        value="{{ $pembeli->alamat ?? '' }}"
                        placeholder="Masukkan alamat..."
                    />
                    <div class="px-3 mt-3 d-flex justify-content-end">
                        <button class="btn btn-primary">submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
