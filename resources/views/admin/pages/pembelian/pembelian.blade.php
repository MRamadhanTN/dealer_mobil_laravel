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

		<div class="row">
            <!-- Pendapatan Bulan Ini -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-primary shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                    Pendapatan Bulan Ini</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    Rp. {{ number_format($laporan['pendapatan_bulan_ini'], 0, 0, '.') }}
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-calendar fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Seluruh Pendapatan -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-success shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                    Seluruh Pendapatan</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                    Rp. {{ number_format($laporan['seluruh_pendapatan'], 0, 0, '.') }}
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @if (request()->type_pembayaran == 'kredit')
                <!-- Kredit Belum Lunas Bulan Ini -->
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-warning shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1 -100">
                                        Kredit Belum Lunas Bulan Ini</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        {{ $laporan['kredit_belum_lunas_bulan_ini'] }}
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-exclamation-circle fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- DP Bulan Ini -->
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-info shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                        DP Bulan Ini</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        Rp. {{ number_format($laporan['dp_bulan_ini'], 0, 0, '.') }}
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-wallet fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>

		<div class="card shadow mb-4">
			<div class="card-header py-3">
				<div class="d-flex justify-content-between align-items-center">
					<h3 class="m-0 font-weight-bold text-primary">Pembayaran <span
							style="text-transform: capitalize">{{ request()->get('type_pembayaran') ?? 'Cash' }}</span></h3>
					<div class="d-flex justify-content-between align-items-center">
						<a href="{{ route('admin.pembelian.create') }}?type_pembayaran={{ request()->get('type_pembayaran') }}"
							class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm mr-2">
							<i class="fas fa-download fa-sm text-white-50"></i> Tambah
						</a>
						<a class="d-sm-inline-block btn btn-sm btn-primary shadow-sm" data-toggle="modal" data-target="#download">
							<i class="fas fa-download fa-sm text-white-50"></i> Export
						</a>
					</div>
				</div>
			</div>
			<div class="card-body">
				<div class="table-responsive">
					<table class="table table-bordered text-center" id="dataTable" width="100%" cellspacing="0">
						<thead>
							<tr>
								<th>Kode</th>
								<th>Pembeli</th>
								{{-- <th>Kode Mobil</th> --}}
								@if (request()->get('type_pembayaran') == 'kredit')
									<th>Paket Kredit</th>
								@endif
								{{-- <th>Harga</th> --}}
								<th>Total Pembayaran</th>
								{{-- <th>Tanggal Bayar</th> --}}
								<th>Action</th>
							</tr>
						</thead>
						{{-- <tfoot>
                        </tfoot> --}}
						<tbody>
							@forelse ($pembelian as $item)
								<tr>
									<td>{{ $item->kode_transaksi }}</td>
									<td>{{ $item->pembeli->nama }}</td>
									{{-- <td>{{ $item->kode_mobil }}</td> --}}
									@if (request()->get('type_pembayaran') == 'kredit')
										<td>{{ $item->kode_paket }}</td>
									@endif
									{{-- <td>Rp. {{ number_format($item->total_harga,0,0,'.') }}</td> --}}
									<td>Rp. {{ number_format($item->total_pembayaran, 0, 0, '.') }}</td>
									{{-- <td>{{ $item->tanggal_bayar }}</td> --}}
									<td>
										<a
											href="{{ route('admin.pembelian.show', $item->kode_transaksi) }}?type_pembayaran={{ $item->type_pembayaran }}"
											class="btn btn-primary btn-circle" style="width: 19px; height: 27px">
											<i class="fas fa-arrow-right" style="font-size: 11px"></i>
										</a>
										<form action="{{ route('admin.pembelian.delete', $item->kode_transaksi) }}" method="post"
											id="del-{{ $item->kode_transaksi }}" class="d-inline">
											@csrf @method('DELETE')
											<button onclick="confirmDelete('{{ $item->kode_transaksi }}')" type="button"
												class="btn btn-danger btn-circle" style="width: 19px; height: 27px">
												<i class="fas fa-trash" style="font-size: 11px"></i>
											</button>
										</form>
									</td>
								</tr>
							@empty
								<tr>
									<td class="text-center" colspan="{{ request()->get('type_pembayaran') == 'kredit' ? 7 : 8 }}">Tidak ada data
									</td>
								</tr>
							@endforelse
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>

	<div class="modal fade" id="download" tabindex="-1" role="dialog" aria-labelledby="download">
		<div class="modal-dialog modal-dialog-centered" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h4>Pilih Tanggal</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span>&times;</span>
					</button>
				</div>
				<div class="modal-body">
					<form id="orderdownload" action="{{ route('admin.pembelian.download') }}">
						<input class="form-control" type="text" name="daterange"
							value="{{ date('m') }}/01/{{ date('Y') }} - {{ date('m') }}/28/{{ date('Y') }}" />
						<input type="hidden" name="type_pembayaran" value="{{ request()->type_pembayaran }}">
					</form>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
					<a href="/order/download?type_pembayaran={{ request()->type_pembayaran }}&type=now" class="btn btn-primary">Hari
						Ini</a>
					<button form="orderdownload" class="btn btn-success">Download</button>
				</div>
			</div>
		</div>
	</div>
@endsection

@section('addon-script')
	<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
	<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
	<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
	<script>
		$(function() {
			$('input[name="daterange"]').daterangepicker({
				opens: 'left'
			}, function(start, end, label) {
				console.log("A new date selection was made: " + start.format('YYYY-MM-DD') + ' to ' + end
					.format('YYYY-MM-DD'));
			});
		});
	</script>
@endsection
