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
				<h6 class="m-0 font-weight-bold text-primary h3">Data Mobil</h6>
				<a href="{{ route('admin.mobil.create') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
						class="fas fa-download fa-sm text-white-50"></i> Tambah</a>
			</div>
			<div class="card-body">
				<div class="table-responsive">
					<table class="table table-bordered text-center" id="dataTable" width="100%" cellspacing="0">
						<thead>
							<tr>
								<th>Kode</th>
								<th>Merk</th>
								<th>Type</th>
								<th>Warna</th>
								<th>Harga</th>
								<th>Gambar</th>
								<th>Action</th>
							</tr>
						</thead>
						{{-- <tfoot>
                            <tr>
                                <th>Kode</th>
                                <th>Merk</th>
                                <th>Type</th>
                                <th>Warna</th>
                                <th>Harga</th>
                                <th>Gambar</th>
                                <th>Action</th>
                            </tr>
                        </tfoot> --}}
						<tbody>
							@forelse ($mobil as $item)
								<tr>
									<td style="text-align: center; vertical-align: middle;">{{ $item->kode_mobil }}</td>
									<td style="text-align: center; vertical-align: middle;">{{ $item->merk }}</td>
									<td style="text-align: center; vertical-align: middle;">{{ $item->type }}</td>
									<td style="text-align: center; vertical-align: middle;">{{ $item->warna }}</td>
									<td style="text-align: center; vertical-align: middle;">Rp. {{ number_format($item->harga, 0, 0, '.') }}</td>
 								    <td style="text-align: center; vertical-align: middle;">
										<span href="#mymodal" data-toggle="modal" data-target="#mymodal" style="cursor: pointer"
											onclick="showImage('{{ asset('storage/' . $item->gambar) }}')">

											<img src="{{ asset('storage/' . $item->gambar) }}" alt="mobil-{{ $item->merk }}" height="100">
										</span>
									</td>
									<td style="text-align: center; vertical-align: middle;">
										<a href="{{ route('admin.mobil.show', $item->kode_mobil) }}" class="btn btn-primary btn-circle"
											style="width: 19px; height: 27px">
											<i class="fas fa-arrow-right" style="font-size: 11px"></i>
										</a>
										<a href="{{ route('admin.mobil.edit', $item->kode_mobil) }}" class="btn btn-success btn-circle"
											style="width: 19px; height: 27px">
											<i class="fas fa-pen" style="font-size: 11px"></i>
										</a>
										<form id="del-{{ $item->kode_mobil }}" action="{{ route('admin.mobil.delete', $item->kode_mobil) }}"
											method="POST" class="d-inline">
											@csrf
											@method('DELETE')
											<button type="button" class="btn btn-danger btn-circle" style="width: 19px; height: 27px"
												onclick="confirmDelete('{{ $item->kode_mobil }}')">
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

