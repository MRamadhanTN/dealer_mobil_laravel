@extends('admin.app') {{-- pastikan ini sesuai dengan file master layout utama --}}

@section('title', $title ?? 'Dashboard') {{-- title halaman dinamis --}}

@section('content')
	<div class="container-fluid">
		@if (session('success'))
			<div class="alert alert-success alert-dismissible fade show" role="alert">
				{{ session('success') }}
			</div>
		@endif

		@if (session('error'))
			<div class="alert alert-danger alert-dismissible fade show" role="alert">
				{{ session('error') }}
			</div>
		@endif

		<div class="card shadow mb-4">
			<div class="card-header py-3 d-sm-flex align-items-center justify-content-between">
				<h3 class="m-0 font-weight-bold text-primary">Data Paket Kredit</h3>
				<a href="{{ route('admin.paket.create') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
						class="fas fa-download fa-sm text-white-50"></i> Tambah</a>
			</div>
			<div class="card-body">
				<div class="table-responsive">
					<table class="table table-bordered text-center" id="dataTable" width="100%" cellspacing="0">
						<thead>
							<tr>
								<th>Kode</th>
								{{-- <th>Harga Min</th>
								<th>Harga Max</th> --}}
								<th>Uang Muka</th>
								<th>Jumlah Cicilan</th>
								<th>Bunga</th>
								<th>Action</th>
							</tr>
						</thead>
						{{-- <tfoot>
                            <tr>
                                <th>Kode</th>
                                <th>Harga Min</th>
                                <th>Harga Max</th>
                                <th>Uang Muka</th>
                                <th>Jumlah Cicilan</th>
                                <th>Bunga</th>
                                <th>Action</th>
                            </tr>
                        </tfoot> --}}
						<tbody>
							@forelse ($paket as $item)
								<tr>
									<td style="text-align: center; vertical-align: middle;">{{ $item->kode_paket }}</td>
									{{-- <td style="text-align: center; vertical-align: middle;">Rp. {{ number_format($item->harga_min, 0, 0, '.') }}
									</td>
									<td style="text-align: center; vertical-align: middle;">Rp. {{ number_format($item->harga_max, 0, 0, '.') }}
									</td> --}}
									<td style="text-align: center; vertical-align: middle;">{{ $item->uang_muka }}%</td>
									<td style="text-align: center; vertical-align: middle;">{{ $item->jumlah_cicilan }} bulan</td>
									<td style="text-align: center; vertical-align: middle;">{{ $item->bunga }}%</td>
									<td style="text-align: center; vertical-align: middle;">
										<form action="{{ route('admin.paket.delete', $item->kode_paket) }}" method="post"
											id="del-{{ $item->kode_paket }}">
											@csrf @method('DELETE')
										</form>
										{{-- <a href="{{ route('admin.paket.show', $item->kode_paket) }}" class="btn btn-primary btn-circle"
											style="width: 19px; height: 27px">
											<i class="fas fa-arrow-right" style="font-size: 11px"></i>
										</a> --}}
										<a href="{{ route('admin.paket.edit', $item->kode_paket) }}" class="btn btn-success btn-circle"
											style="width: 19px; height: 27px">
											<i class="fas fa-pen" style="font-size: 11px"></i>
										</a>
										<form id="del-{{ $item->paket }}" action="{{ route('admin.paket.delete', $item->kode_paket) }}"
											method="POST" class="d-inline">
											@csrf
											@method('DELETE')
											<button type="button" class="btn btn-danger btn-circle" style="width: 19px; height: 27px"
												onclick="confirmDelete('{{ $item->kode_paket }}')">
												<i class="fas fa-trash" style="font-size: 11px"></i>
											</button>
										</form>
									</td>
								</tr>
							@empty
								<tr>
									<td colspan="7" class="text-center">Tidak ada data</td>
								</tr>
							@endforelse
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
@endsection
