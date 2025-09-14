@extends('admin.app') {{-- pastikan ini sesuai dengan file master layout utama --}}

@section('title', $title ?? 'Dashboard') {{-- title halaman dinamis --}}

@section('content')
    <div class="container-fluid">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-sm-flex align-items-center justify-content-between">
				<h3 class="m-0 font-weight-bold text-primary">
					{{ isset($paket) ? 'Edit Data Paket Kredit' : 'Tambah Data Paket Kredit' }}
				</h3>
				<a href="{{ route('admin.paket') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
						class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali</a>
			</div>

            <div class="my-4 text-capitalize px-3">
                @if(session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                <form id="{{ isset($paket) ? 'kreditForm' : '' }}"
                @if (isset($paket))
                    onsubmit="confirmEdit(event, 'kreditForm')"
                @endif
                action="{{ isset($paket) ? route('admin.paket.update', $paket->kode_paket) : route('admin.paket.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('POST')
                    {{-- <x-form
                        label="harga min"
                        name="harga_min"
                        value="{{ $paket->harga_min ?? '' }}"
                        oninput="formatNumber(this)"
                        placeholder="Masukkan harga mininimal..."
                    />
                    <x-form
                        label="harga max"
                        name="harga_max"
                        value="{{ $paket->harga_max ?? '' }}"
                        oninput="formatNumber(this)"
                        placeholder="Masukkan harga maksimal..."
                    /> --}}
                    <x-form
                        label="uang muka (dalam persen)"
                        name="uang_muka"
                        type="number"
                        min="1" max="100"
                        value="{{ $paket->uang_muka ?? '' }}"
                        placeholder="Masukkan uang muka..."
                    />
                    <x-form
                        label="jumlah cicilan (dalam bulan)"
                        name="jumlah_cicilan"
                        type="number"
                        min="1"
                        value="{{ $paket->jumlah_cicilan ?? '' }}"
                        placeholder="Masukkan jumlah cicilan..."
                    />
                    <x-form
                        label="bunga per tahun (dalam persen)"
                        name="bunga"
                        type="number"
                        min="0" max="100"
                        value="{{ $paket->bunga ?? '' }}"
                        placeholder="Masukkan bunga..."
                    />
                    <div class="px-3 mt-3 d-flex justify-content-end">
						<button type="submit" class="btn btn-primary">
							{{ isset($paket) ? 'Simpan Perubahan' : 'Submit' }}
						</button>
					</div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('addon-script')
	<script>
		function formatNumber(input) {
			let value = input.value.replace(/\D/g, '');
			input.value = value.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
		}
	</script>
@endsection
