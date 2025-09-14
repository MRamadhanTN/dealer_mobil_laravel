<!DOCTYPE html>
<html lang="id">

	<head>
		<meta charset="utf-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

		<title>Login - Victory Auto</title>
		<link rel="icon" type="image/png" href="{{ asset('sb-admin-2/img/logo_favicon2.png') }}">

		<!-- Fonts & Icons -->
		<link href="{{ asset('sb-admin-2/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
		<link href="https://fonts.googleapis.com/css?family=Poppins:400,500,600,700&display=swap" rel="stylesheet">

		<!-- SB Admin 2 CSS -->
		<link href="{{ asset('sb-admin-2/css/sb-admin-2.min.css') }}" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

		<!-- Custom Style -->
		<style>
			body {
				font-family: 'Poppins', sans-serif;
				background: linear-gradient(270deg, #4e73df, #1cc88a, #36b9cc, #f6c23e);
				background-size: 800% 800%;
				animation: gradientBG 18s ease infinite;
				min-height: 100vh;
			}

			@keyframes gradientBG {
				0% {
					background-position: 0% 50%;
				}

				25% {
					background-position: 50% 100%;
				}

				50% {
					background-position: 100% 50%;
				}

				75% {
					background-position: 50% 0%;
				}

				100% {
					background-position: 0% 50%;
				}
			}

			.login-card {
				border-radius: 20px;
				overflow: hidden;
				box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
				border: none;
			}

			.login-image {
				background: url('{{ asset('sb-admin-2/img/login-bg.jpg') }}') center/cover no-repeat;
				position: relative;
			}

			.login-image::after {
				content: "";
				position: absolute;
				top: 0;
				right: 0;
				bottom: 0;
				left: 0;
				background: rgba(30, 41, 59, 0.5);
			}

			.btn-custom {
				background: linear-gradient(90deg, #4e73df, #1cc88a);
				color: white;
				border: none;
				font-weight: 600;
				border-radius: 50px;
				padding: 12px;
				transition: 0.3s;
			}

			.btn-custom:hover {
				background: linear-gradient(90deg, #1cc88a, #4e73df);
				transform: translateY(-2px);
			}

			.form-control-user {
				border-radius: 50px;
				padding: 14px 20px;
				font-size: 14px;
			}

			.title-text {
				font-weight: 700;
				font-size: 1.4rem;
				color: #4e73df;
			}
		</style>
	</head>

	<body>

		<div class="container">
			<div class="d-flex justify-content-center align-items-center min-vh-100">
				<div class="col-lg-8 col-md-10">
					<div class="card login-card">
						<div class="row g-0">
							<!-- Left Image -->
							<div class="col-lg-6 login-image d-none d-lg-block"></div>

							<!-- Right Form -->
							<div class="col-lg-6 bg-white px-5 pb-5 pt-4">
								<div class="text-center mb-4">
									<img src="{{ asset('sb-admin-2/img/logo_favicon12.png') }}" width="100" alt="Logo">
									<h4 class="mt-3 text-gray-900 font-weight-bold">Selamat Datang</h4>
									<p class="text-muted" style="font-size: 14px;">Login untuk akses dashboard Anda</p>
								</div>


								@if (session('error'))
									<div class="form-text text-danger mb-3 text-center" style="font-size: 14px">
										{{ session('error') }}
									</div>
								@endif
								@if (session('success'))
									<div class="form-text text-danger mb-3 text-success" style="font-size: 14px">
										{{ session('success') }}
									</div>
								@endif

								<form method="POST" action="{{ route('login.process') }}" class="user">
									@csrf
									<div class="mb-3">
										<input type="email" name="email" class="form-control form-control-user" value=""
											placeholder="Masukan email..." required autofocus>
									</div>
									<div class="mb-3 position-relative">
										<input type="password" id="password" name="password" class="form-control form-control-user pr-5"
											placeholder="Masukkan password Anda..." required autofocus>
										<span class="position-absolute"
											style="right:15px; top:50%; transform:translateY(-50%); cursor:pointer; color:#6c757d;"
											onclick="togglePassword('password', 'togglePasswordIcon1')">
											<i class="fa-solid fa-eye" id="togglePasswordIcon1"></i>
										</span>
									</div>
									<div class="d-flex justify-content-between mb-3">
										{{-- <div class="form-check small">
                                        <input type="checkbox" class="form-check-input" id="remember">
                                        <label for="remember" class="form-check-label">Remember Me</label>
                                    </div> --}}
										<a href="{{ route('admin.forgot_password') }}" class="small text-primary">Lupa Password?</a>
									</div>
									<button type="submit" class="btn btn-custom btn-user btn-block text-white">Login</button>
								</form>

								<div class="text-center mt-4">
									<small class="text-muted">© {{ date('Y') }} Victory Auto</small>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- JS -->
		<script src="{{ asset('sb-admin-2/vendor/jquery/jquery.min.js') }}"></script>
		<script src="{{ asset('sb-admin-2/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
		<script src="{{ asset('sb-admin-2/vendor/jquery-easing/jquery.easing.min.js') }}"></script>
		<script src="{{ asset('sb-admin-2/js/sb-admin-2.min.js') }}"></script>
		<script>
			function togglePassword(inputId, iconId) {
				const input = document.getElementById(inputId);
				const icon = document.getElementById(iconId);

				if (input.type === "password") {
					input.type = "text";
					icon.classList.remove("fa-eye");
					icon.classList.add("fa-eye-slash");
				} else {
					input.type = "password";
					icon.classList.remove("fa-eye-slash");
					icon.classList.add("fa-eye");
				}
			}
		</script>
	</body>
