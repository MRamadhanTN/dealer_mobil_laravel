@extends('admin.app') {{-- pastikan ini sesuai dengan file master layout utama --}}

@section('title', $title ?? 'Dashboard') {{-- title halaman dinamis --}}

@section('content')
	<div class="container-fluid">
		<div class="card shadow mb-4">
			<div class="card-header py-3">
				<div class="d-flex justify-content-between align-items-center">
					<h3 class="m-0 font-weight-bold text-primary">Tambah Pembelian <span
							style="text-transform: capitalize">{{ request()->get('type_pembayaran') ?? 'Cash' }}</span></h3>
					<div class="d-flex justify-content-between align-items-center">
						<a href="{{ route('admin.pembelian') }}?type_pembayaran={{ request()->get('type_pembayaran') }}"
							class="btn btn-sm btn-primary shadow-sm mr-2">
							<i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali
						</a>
					</div>
				</div>
			</div>

			<div class="my-4 px-3">
				<form action="{{ route('admin.pembelian.store') }}" method="POST">
					@csrf
					@method('POST')

					<x-form-select label="Pilih Pembeli" name="ktp" :options="$pembeli" />

					<x-form-select label="Pilih Mobil" name="kode_mobil" id="select_kode_mobil" :options="$mobil->mapWithKeys(fn($m) => [$m->kode_mobil => $m->merk . ' (' . $m->type . ')'])" />


					{{-- Input hidden untuk type pembayaran --}}
					<input type="hidden" name="type_pembayaran" value="{{ request()->get('type_pembayaran') ?? 'cash' }}">

					{{-- Paket kredit --}}
					<div style="display: {{ request()->get('type_pembayaran') == 'kredit' ? 'block' : 'none' }}" id="paket_detail">
						<x-form-select label="Pilih Paket" name="kode_paket" id="select_kode_paket" :options="$paket->pluck('kode_paket', 'kode_paket')" :wraperattribute="false" />

						{{-- Detail paket --}}
						<div class="mt-3 border p-3" id="paket_info" style="display:none;">
							<p>Jumlah Cicilan: <span id="jumlah_cicilan"></span></p>
							<p>Bunga: <span id="bunga"></span>%</p>
							{{-- <p>DP : <span id="dp"></span></p> --}}
						</div>
					</div>

					<div class="px-3 mt-3 d-flex justify-content-end">
						<button class="btn btn-primary">submit</button>
					</div>
				</form>
			</div>
		</div>
	</div>
@endsection

@section('addon-script')
	<script>
		const paketSelect = document.getElementById("select_kode_paket");
		const paketInfo = document.getElementById("paket_info");
		const jumlahCicilan = document.getElementById("jumlah_cicilan");
		const bunga = document.getElementById("bunga");
		// const dpField = document.getElementById("dp");

		// Data paket dari backend (PHP -> JS)
		const paketData = @json($paket->keyBy('kode_paket'));

		function updatePaketDetail() {
			const kodePaket = paketSelect.value;
			if (kodePaket && paketData && paketData[kodePaket]) {
				const data = paketData[kodePaket];
				jumlahCicilan.textContent = data.jumlah_cicilan + ' bulan';
				bunga.textContent = data.bunga;

				// const dpValue = data.harga_mobil * (data.uang_muka / 100);
				// dpField.textContent = 'Rp ' + Number(dpValue).toLocaleString('id-ID');

				paketInfo.style.display = 'block';
			} else {
				paketInfo.style.display = 'none';
			}
		}

		paketSelect.addEventListener('change', updatePaketDetail);

		// Load detail saat halaman pertama kali (misal ada pre-selected paket)
		document.addEventListener('DOMContentLoaded', function() {
			updatePaketDetail();
		});
	</script>

	<script>
		paket = document.getElementById("paket_detail")

		pembayaranSelect = document.getElementById("select_type_pembayaran")
		paketSelect = document.getElementById("select_kode_paket")
		mobilSelect = document.getElementById("select_kode_mobil")

		pembayaranSelect.addEventListener('change', function() {
			if (pembayaranSelect.value == 'kredit') {
				paket.style.display = "block"
			} else {
				paket.style.display = "none"
				paketSelect.value = null
			}
		})

		document.addEventListener('DOMContentLoaded', async function() {
			if (pembayaranSelect.value == 'kredit') {
				paket.style.display = "block"
			} else {
				paketSelect.value = null
			}
		})
	</script>
@endsection
