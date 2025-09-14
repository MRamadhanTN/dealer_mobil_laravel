<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
	<!-- Sidebar Toggle (Topbar) -->
	<button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
		<i class="fa fa-bars"></i>
	</button>

	<!-- Topbar Navbar -->
	<ul class="navbar-nav ml-auto">

		<!-- Nav Item - Alerts -->
		<li class="nav-item dropdown no-arrow mx-1">
			<a class="nav-link dropdown-toggle" href="#" id="alertsDropdown" role="button" data-toggle="dropdown"
				aria-haspopup="true" aria-expanded="false">
				<i class="fas fa-bell fa-fw"></i>
				<!-- Counter - Alerts -->
				@if ($jatuh_tempo_count > 0)
					<span class="badge badge-danger badge-counter">{{ $jatuh_tempo_count }}</span>
				@endif
			</a>
			<!-- Dropdown - Alerts -->
			<div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in"
				aria-labelledby="alertsDropdown">
				<h6 class="dropdown-header">
					Notifikasi Jatuh Tempo
				</h6>
				@forelse($jatuh_tempo as $item)
					<a class="dropdown-item d-flex align-items-center"
						href="{{ route('admin.pembelian.show', $item->kode_transaksi) }}">
						<div class="mr-3">
							<div class="icon-circle bg-danger">
								<i class="fas fa-exclamation-triangle text-white"></i>
							</div>
						</div>
						<div>
							<div class="small text-gray-500">
								{{ \Carbon\Carbon::parse($item->jatuh_tempo)->format('d M Y') }}
							</div>

							@php
								$fullName = $item->order->pembeli->nama ?? 'Pelanggan';
								$nameParts = explode(' ', $fullName);
								$middleName = count($nameParts) >= 3 ? $nameParts[1] : $fullName;
							@endphp

							<span class="font-weight-bold">
								{{ $middleName }} telat bayar!
							</span>
						</div>
					</a>
				@empty
					<span class="dropdown-item text-center small text-gray-500">Tidak ada yang jatuh tempo</span>
				@endforelse
			</div>
		</li>

		<div class="topbar-divider d-none d-sm-block"></div>

		<!-- Nav Item - User Information -->
		<li class="nav-item dropdown no-arrow">
			<a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown"
				aria-haspopup="true" aria-expanded="false">
				<img class="img-profile rounded-circle" src="{{ asset('sb-admin-2/img/logo.png') }}">
			</a>
			<!-- Dropdown - User Information -->
			<div class="dropdown-menu dropdown-menu-right shadow animated--grow-in p-0" aria-labelledby="userDropdown"
				style="min-width: 220px;">
				<!-- User Info -->
				<div class="dropdown-item d-flex align-items-center bg-light px-3 py-2">
					<img class="img-profile rounded-circle mr-3" src="{{ asset('sb-admin-2/img/logo.png') }}"
						style="width:40px; height:40px; object-fit:cover;">
					<div class="d-flex flex-column">
						<span class="font-weight-bold text-dark">{{ Auth::user()->name ?? 'User' }}</span>
						<small class="text-muted">{{ Auth::user()->email ?? '-' }}</small>
					</div>
				</div>

				<div class="dropdown-divider my-0"></div>

				<!-- Logout -->
				<a class="dropdown-item d-flex align-items-center px-3 py-2 hover-bg-light" href="{{ route('logout') }}"
					onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
					<i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-600"></i>
					Logout
				</a>

				<!-- Logout Form -->
				<form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
					@csrf
				</form>
			</div>
		</li>
	</ul>
</nav>
