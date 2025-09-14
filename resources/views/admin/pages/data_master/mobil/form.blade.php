@extends('admin.app') {{-- pastikan ini sesuai dengan file master layout utama --}}

@section('title', $title ?? 'Dashboard') {{-- title halaman dinamis --}}

@section('content')
	<div class="container-fluid">
		<div class="card shadow mb-4">
			<div class="card-header py-3 d-sm-flex align-items-center justify-content-between">
				<h3 class="m-0 font-weight-bold text-primary">
					{{ isset($mobil) ? 'Edit Data Mobil' : 'Tambah Data Mobil' }}
				</h3>
				<a href="{{ route('admin.mobil') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
						class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali</a>
			</div>

			<div class="my-4 text-capitalize px-3">
				<form id="mobilForm"
                    @if (isset($mobil))
                        onsubmit="confirmEdit(event, 'mobilForm')"
                    @endif
					action="{{ isset($mobil) ? route('admin.mobil.update', $mobil->kode_mobil) : route('admin.mobil.store') }}"
					method="POST" enctype="multipart/form-data">
					@csrf

					@method('POST')
					<x-form label="merk" name="merk" value="{{ $mobil->merk ?? '' }}" placeholder="Masukkan merk..." />
					<x-form label="type" name="type" value="{{ $mobil->type ?? '' }}" placeholder="Masukkan type..." />
					<x-form label="warna" name="warna" value="{{ $mobil->warna ?? '' }}" placeholder="Masukkan warna..." />
					<x-form label="harga" name="harga" oninput="formatNumber(this)" value="{{ $mobil->harga ?? '' }}"
						placeholder="Masukkan harga..." />
					<x-form label="gambar" name="gambar" type="file" value="{{ $mobil->gambar ?? '' }}" />
					{{-- tampilkan gambar lama hanya jika edit --}}
					@if (isset($mobil) && $mobil->gambar)
						<div class="mt-3 px-3">
							<img src="{{ asset('storage/' . $mobil->gambar) }}" alt="Gambar Mobil" class="img-thumbnail" width="200">
						</div>
					@endif

					<div class="px-3 mt-3 d-flex justify-content-end">
						<button type="submit" class="btn btn-primary">
							{{ isset($mobil) ? 'Simpan Perubahan' : 'Submit' }}
						</button>
					</div>
				</form>
			</div>
		</div>
	</div>
@endsection

@section('addon-script')
	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
	<script>
		function formatNumber(input) {
			let value = input.value.replace(/\D/g, '');
			input.value = value.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
		}
	</script>
@endsection
