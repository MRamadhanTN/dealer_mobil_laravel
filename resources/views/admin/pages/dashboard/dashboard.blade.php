{{-- dashboard.blade.php --}}
@extends('admin.app')

@section('content')
	<div class="row">
		<!-- Cards Statistik -->
		<div class="col-xl-3 col-md-6 mb-4">
			<div class="card border-left-primary shadow h-100 py-2">
				<div class="card-body">
					<div class="row align-items-center">
						<div class="col mr-2">
							<div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Mobil</div>
							<div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalMobil }}</div>
						</div>
						<div class="col-auto">
							<i class="fas fa-car fa-2x text-gray-300"></i>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="col-xl-3 col-md-6 mb-4">
			<div class="card border-left-success shadow h-100 py-2">
				<div class="card-body">
					<div class="row align-items-center">
						<div class="col mr-2">
							<div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Paket Kredit</div>
							<div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalPaketKredit }}</div>
						</div>
						<div class="col-auto">
							<i class="fas fa-file-invoice-dollar fa-2x text-gray-300"></i>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="col-xl-3 col-md-6 mb-4">
			<div class="card border-left-warning shadow h-100 py-2">
				<div class="card-body">
					<div class="row align-items-center">
						<div class="col mr-2">
							<div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Total Cash</div>
							<div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalCash }}</div>
						</div>
						<div class="col-auto">
							<i class="fas fa-money-bill-wave fa-2x text-gray-300"></i>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="col-xl-3 col-md-6 mb-4">
			<div class="card border-left-danger shadow h-100 py-2">
				<div class="card-body">
					<div class="row align-items-center">
						<div class="col mr-2">
							<div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Total Kredit</div>
							<div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalKredit }}</div>
						</div>
						<div class="col-auto">
							<i class="fas fa-credit-card fa-2x text-gray-300"></i>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

    <div class="row">
        <div class="col-xl-6 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Pemasukan Bulan Ini</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Rp {{ number_format($pemasukanBulanIni,0,',','.') }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar-alt fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-6 col-md-6 mb-4">
            <div class="card border-left-secondary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-secondary text-uppercase mb-1">Total Pemasukan Lunas</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Rp {{ number_format($totalPemasukan,0,',','.') }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-wallet fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

	{{-- Charts --}}
	<div class="row">
		<div class="col-lg-8 mb-4">
			<div class="card shadow">
				<div class="card-header py-3">
					<h6 class="m-0 font-weight-bold text-primary">Order 7 Hari Terakhir</h6>
				</div>
				<div class="card-body">
                    <div class="chart-bar">
                        <canvas id="orderChart"></canvas>
                    </div>
				</div>
			</div>
		</div>

		<div class="col-lg-4 mb-4">
			<div class="card shadow">
				<div class="card-header py-3">
					<h6 class="m-0 font-weight-bold text-primary">Persentase Pembayaran</h6>
				</div>
				<div class="card-body">
					<canvas id="paymentPieChart"></canvas>
				</div>
			</div>
		</div>
	</div>

	{{-- Log Activity --}}
	<div class="row">
		<div class="col-lg-12">
			<div class="card shadow mb-4">
				<div class="card-header py-3 d-sm-flex align-items-center justify-content-between">
					<h6 class="m-0 font-weight-bold text-primary h3">Log Activity Terbaru</h6>
				</div>
				<div class="card-body">
					<div class="table-responsive">
						<table class="table table-bordered text-center" id="dataTable" width="100%" cellspacing="0">
							<thead>
								<tr>
									<th>No</th>
									<th>User</th>
									<th>Activity</th>
									<th>Waktu</th>
								</tr>
							</thead>
							<tbody>
								@forelse ($logActivity as $index => $log)
									<tr>
										<td style="vertical-align: middle;">{{ $index + 1 }}</td>
										<td style="vertical-align: middle;">{{ $log->user->name ?? 'Tidak Diketahui' }}</td>
										<td style="vertical-align: middle; text-align: left;">{{ $log->activity }}</td>
										<td style="vertical-align: middle;">{{ \Carbon\Carbon::parse($log->created_at)->format('d M Y,H:i') }}</td>
									</tr>
								@empty
									<tr>
										<td colspan="4" class="text-center">Tidak ada aktivitas terbaru</td>
									</tr>
								@endforelse
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
@endsection

@section('addon-script')
	<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    {{-- bar chart --}}
    <script>
        const orderChart = new Chart(
            document.getElementById('orderChart'),
            {
                type: 'bar',
                data: {
                    labels: {!! json_encode($chartLabels) !!},
                    datasets: [
                        {
            				label: 'Cash',
            				data: {!! json_encode($chartCash) !!},
            				backgroundColor: 'rgba(255, 206, 86, 0.2)',
            				borderColor: 'rgba(255, 206, 86, 1)',
            				borderWidth: 2,
            				fill: true,
            			},
            			{
            			    label: 'Kredit',
            				data: {!! json_encode($chartKredit) !!},
            				backgroundColor: 'rgba(54, 162, 235, 0.2)',
            				borderColor: 'rgba(54, 162, 235, 1)',
            				borderWidth: 2,
            				fill: true,
            			}
        			],
        			options: {
        				responsive: true
        			}
                }
            }
        );
    </script>

    {{-- pie chart --}}
    <script>
		const paymentPieChart = new Chart(
            document.getElementById('paymentPieChart'),
            {
                type: 'pie',
                data: {
    				labels: ['Cash', 'Kredit'],
    				datasets: [{
    					data: [{{ $totalCash }}, {{ $totalKredit }}],
    					backgroundColor: ['rgba(255, 206, 86, 1)', 'rgba(54, 162, 235, 1)'],
    				}],
    				options: {
        				responsive: true
        			}
    			},
            } // We'll add the configuration details later.
        );
    </script>
@endsection()
