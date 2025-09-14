@extends('admin.app') {{-- pastikan ini sesuai dengan file master layout utama --}}

@section('title', $title ?? 'Dashboard') {{-- title halaman dinamis --}}

@section('content')
	<div class="container-fluid">

		@if (session('error'))
			<div class="alert alert-danger">
				{{ session('error') }}
			</div>
		@endif

		@if (session('success'))
			<div class="alert alert-success">
				{{ session('success') }}
			</div>
		@endif

		<div class="card shadow mb-4">
			<div class="card-header py-3 d-flex justify-content-between align-items-center">
				<h3 class="m-0 font-weight-bold text-primary">Detail Transaksi</h3>
				<a href="{{ route('admin.pembelian') }}?type_pembayaran={{ $type_pembayaran }}"
					class="btn btn-sm btn-primary shadow-sm mr-2">
					<i class="fas fa-arrow-left fa-sm text-white-50"></i> Kembali
				</a>
			</div>
			<div class="card-body">
				<div class="row">
					<div class="col-12 row justify-content-center">
						<div class="col-12 col-md-8 col-lg-4 mb-5">
							<img src="{{ asset('storage/' . $pembelian->mobil->gambar) }}" width="100%" alt="">
						</div>
					</div>
					<div class="col-12 col-md-6 col-lg-4 text-capitalize">
						<h5>Data Transaksi</h5>
						<p>Kode Transaksi : {{ $pembelian->kode_transaksi }}</p>
						<p>Kode Mobil : {{ $pembelian->kode_mobil }}</p>
						<p>KTP Pembeli : {{ $pembelian->ktp }}</p>
						<p>Tanggal Bayar : {{ $pembelian->tanggal_bayar }}</p>
						@if ($pembelian->type_pembayaran == 'kredit' && $pembelian->paket_kredit)
							<p> Bunga : {{ $pembelian->paket_kredit->bunga }}% ({{ $pembelian->paket_kredit->kode_paket }})</p>
						@endif
					</div>
					<div class="col-12 col-md-6 col-lg-4">
						{{-- <div href="#mymodal"
                            data-toggle="modal"
                            data-target="#mymodal"
                            style="cursor: pointer"
                            onclick="showImage('{{ asset('storage/'.$pembelian->mobil->gambar) }}')">
                            <img src="{{ asset('storage/'.$pembelian->mobil->gambar) }}" alt="mobil-{{ $pembelian->mobil->merk }}" width="200">
                        </div> --}}
						<h5>Data Mobil</h5>
						<p>Kode Mobil : {{ $pembelian->mobil->kode_mobil }}</p>
						<p>Merk Mobil : {{ $pembelian->mobil->merk }}</p>
						<p>Type Mobil : {{ $pembelian->mobil->type }}</p>
						<p>Warna Mobil : {{ $pembelian->mobil->warna }}</p>
						<p>Harga : Rp {{ number_format($pembelian->mobil->harga, 0, ',', '.') }}</p>
					</div>
					<div class="col-12 col-md-6 col-lg-4">
						<h5>Data Pembeli</h5>
						<p>KTP Pembeli : {{ $pembelian->pembeli->ktp }}</p>
						<p>Nama Pembeli : {{ $pembelian->pembeli->nama }}</p>
						<p>Telepon Pembeli : {{ $pembelian->pembeli->telp }}</p>
						<p>Alamat Pembeli : {{ $pembelian->pembeli->alamat }}</p>
					</div>
					<div class="col-12 mt-5">
						<div class="card">
							<div class="card-body d-flex justify-content-between text-center font-weight-bold">
								@if ($pembelian->type_pembayaran == 'kredit' && $pembelian->paket_kredit)
									<span class="flex-fill px-3 border-right">
										Total Bayar {{ $pembelian->paket_kredit->jumlah_cicilan }} Bulan : <br />
										Rp {{ number_format($totalBayar12Bulan, 0, ',', '.') }}
									</span>
								@else
									<span class="flex-fill px-3" style="font-size: 1.2rem; font-weight: bold;">
										Total Cash : <br />
										Rp {{ number_format($totalBayar12Bulan, 0, ',', '.') }}
									</span>
								@endif



								@if ($pembelian->type_pembayaran == 'kredit')
									<span class="flex-fill px-3 border-right">
										DP : <br />
										Rp {{ number_format($pembelian->total_pembayaran, 0, ',', '.') }}
									</span>

									<span class="flex-fill px-3 border-right">
										Telah Dibayar : <br />
										Rp {{ number_format($totalPembayaran, 0, ',', '.') }}
									</span>

									<span class="flex-fill px-3">
										Sisa Pembayaran : <br />
										Rp {{ number_format($sisaPembayaran, 0, ',', '.') }}
									</span>
								@endif
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

		@if ($pembelian->type_pembayaran == 'kredit')
			<div class="card shadow mb-4">
				<div class="card-header py-3">
					<h6 class="m-0 font-weight-bold text-primary">Detail Cicilan Pembeli</h6>
				</div>
				<div class="card-body">
					<div class="table-responsive">
						<table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
							<thead>
								<tr>
									<th>#</th>
									<th>Kode Cicilan</th>
									<th>Status Cicilan</th>
									<th>Jatuh Tempo</th>
									<th>Total Bayar</th>
									<th>Action</th>
								</tr>
							</thead>
							<tbody>
								@forelse ($pembelian->cicilan as $item)
									<tr>
										<td>{{ $item->cicilan_ke }}</td>
										<td>{{ $item->kode_cicilan }}</td>
										<td>
											{{ str_replace('_', ' ', $item->status_cicilan) }}
											@if ($item->status_cicilan == 'lunas')
												<span class="btn btn-success btn-circle" style="width: 19px; height: 27px">
													<i class="fas fa-check" style="font-size: 11px"></i>
												</span>
											@else
												<span class="btn btn-danger btn-circle" style="width: 19px; height: 27px">
													<i class="fas fa-exclamation-triangle" style="font-size: 11px"></i>
												</span>
											@endif
										</td>
										<td>
											{{ $item->jatuh_tempo }}
											@if ($item->jatuh_tempo_status == 'jatuh_tempo')
												<span class="badge badge-danger">Jatuh Tempo</span>
											@endif
										</td>
										<td>Rp. {{ number_format($item->total_bayar, 0, 0, '.') }}</td>
										<td>
											<form action="{{ route('admin.cicilan.update', [$item->kode_transaksi, $item->kode_cicilan]) }}"
												method="POST" id="update-{{ $item->kode_cicilan }}" class="d-inline">
												@csrf @method('POST')
												@if ($item->status_cicilan == 'belum_lunas')
													<button type="submit" class="btn btn-success btn-circle" style="width: 19px; height: 27px">
														<i class="fas fa-pen" style="font-size: 11px"></i>
													</button>
												@endif
											</form>
										</td>
									</tr>
								@empty
									<tr>
										<td colspan="7">Tidak ada data</td>
									</tr>
								@endforelse
							</tbody>
						</table>
					</div>
				</div>
			</div>
		@endif
	</div>
@endsection
