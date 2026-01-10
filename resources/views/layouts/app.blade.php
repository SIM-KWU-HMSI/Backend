<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title') - SIM Kewirausahaan HMSI</title>

    <!-- Vite CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

    <style>
        :root {
            --primary-purple: #6f42c1;
            --secondary-purple: #8a63d2;
            --light-purple: #e2d9f3;
            --dark-purple: #59359a;
            --accent-teal: #20c997;
        }

        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background-color: #f8f9fa;
        }
        .main-content {
            flex: 1;
        }
        .navbar {
            background: linear-gradient(135deg, var(--primary-purple), var(--dark-purple));
            box-shadow: 0 2px 10px rgba(111, 66, 193, 0.2);
        }
        .navbar-brand {
            font-weight: bold;
            color: white !important;
            font-size: 1.3rem;
        }
        .nav-link {
            color: rgba(255, 255, 255, 0.9) !important;
            transition: all 0.3s;
        }
        .nav-link:hover {
            color: white !important;
            transform: translateY(-2px);
        }
        .btn-primary {
            background-color: var(--primary-purple);
            border-color: var(--primary-purple);
        }
        .btn-primary:hover {
            background-color: var(--dark-purple);
            border-color: var(--dark-purple);
        }
        .btn-outline-primary {
            color: var(--primary-purple);
            border-color: var(--primary-purple);
        }
        .btn-outline-primary:hover {
            background-color: var(--primary-purple);
            border-color: var(--primary-purple);
        }
        .btn-success {
            background-color: var(--accent-teal);
            border-color: var(--accent-teal);
        }
        .btn-success:hover {
            background-color: #1baa7a;
            border-color: #1baa7a;
        }
        .footer-contact {
            background-color: var(--dark-purple);
            color: white;
            border-top: 5px solid var(--accent-teal);
        }
        .auth-card {
            max-width: 450px;
            margin: 2rem auto;
            box-shadow: 0 10px 30px rgba(111, 66, 193, 0.15);
            border-radius: 15px;
            overflow: hidden;
            border: none;
        }
        .auth-card .card-header {
            background: linear-gradient(135deg, var(--primary-purple), var(--secondary-purple));
            color: white;
            padding: 1.5rem;
            border-bottom: none;
        }
        .required-field::after {
            content: " *";
            color: #dc3545;
        }
        .form-control:focus {
            border-color: var(--primary-purple);
            box-shadow: 0 0 0 0.25rem rgba(111, 66, 193, 0.25);
        }
        .input-group-text {
            background-color: var(--light-purple);
            border-color: #dee2e6;
            color: var(--primary-purple);
        }
        .text-primary {
            color: var(--primary-purple) !important;
        }
        .text-success {
            color: var(--accent-teal) !important;
        }
        .badge-purple {
            background-color: var(--primary-purple);
            color: white;
        }
        .gradient-bg {
            background: linear-gradient(135deg, #f8f9fa 0%, #e2d9f3 100%);
        }
        .hero-section {
            background: linear-gradient(135deg, var(--primary-purple), var(--secondary-purple));
            color: white;
            border-radius: 15px;
            padding: 3rem;
            margin-bottom: 3rem;
        }
        .feature-icon {
            background: var(--light-purple);
            color: var(--primary-purple);
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            margin: 0 auto 1rem;
        }
        .sdg-card {
            border-left: 5px solid var(--primary-purple);
            transition: transform 0.3s;
        }
        .sdg-card:hover {
            transform: translateY(-5px);
        }
        .cs-contact i {
            font-size: 1.2rem;
            width: 30px;
        }

        /* New styles for navbar */
        .dropdown-menu {
            background-color: white;
            border: 1px solid rgba(111, 66, 193, 0.1);
            box-shadow: 0 5px 15px rgba(111, 66, 193, 0.15);
            border-radius: 10px;
            margin-top: 10px;
        }

        .dropdown-item {
            color: var(--dark-purple);
            transition: all 0.2s;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            margin: 2px 5px;
        }

        .dropdown-item:hover {
            background-color: var(--light-purple);
            color: var(--primary-purple);
            transform: translateX(5px);
        }

        .dropdown-divider {
            border-color: rgba(111, 66, 193, 0.1);
        }

        .nav-link .badge {
            font-size: 0.6rem;
            padding: 0.2rem 0.4rem;
            margin-left: -8px;
            margin-top: -5px;
        }

        .dropdown-toggle::after {
            vertical-align: middle;
            margin-left: 5px;
        }
    </style>
</head>
<body class="gradient-bg">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="/">
                <i class="bi bi-shop-window me-2"></i>SIM Kewirausahaan HMSI
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    @if(session('user_role') === 'admin')
                        <!-- Admin Dropdown Menu -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-speedometer2 me-1"></i>Admin
                            </a>
                            <ul class="dropdown-menu">
                                <li>
                                    <a class="dropdown-item" href="/admin/dashboard">
                                        <i class="bi bi-graph-up me-2"></i>Dashboard
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="/admin/products">
                                        <i class="bi bi-box-seam me-2"></i>Manajemen Produk
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="/admin/expenses">
                                        <i class="bi bi-cash-stack me-2"></i>Biaya Produksi
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item" href="/catalog">
                                        <i class="bi bi-shop me-2"></i>Lihat Katalog
                                    </a>
                                </li>
                            </ul>
                        </li>
                    @endif

                    @if(session('user_role') === 'user')
                        <!-- User Menu Items -->
                        <li class="nav-item">
                            <a class="nav-link" href="/dashboard">
                                <i class="bi bi-house-door me-1"></i>Dashboard
                            </a>
                        </li>

                        <!-- CART ICON -->
                        <li class="nav-item">
                            <a class="nav-link position-relative" href="/cart">
                                <i class="bi bi-cart me-1"></i>Keranjang
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                                      style="font-size: 0.6rem; padding: 0.25rem 0.4rem;">
                                    3
                                </span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="/catalog">
                                <i class="bi bi-grid-3x3-gap me-1"></i>Katalog
                            </a>
                        </li>
                    @endif

                    @if(session('user_role'))
                        <!-- Logout -->
                        <li class="nav-item">
                            <form method="POST" action="/logout">
                                @csrf
                                <button type="submit" class="btn btn-link nav-link">
                                    <i class="bi bi-box-arrow-right me-1"></i>Logout
                                </button>
                            </form>
                        </li>
                    @else
                        <!-- Guest Menu -->
                        <li class="nav-item">
                            <a class="nav-link" href="/login">
                                <i class="bi bi-box-arrow-in-right me-1"></i>Login
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/register">
                                <i class="bi bi-person-plus me-1"></i>Registrasi
                            </a>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="main-content">
        @yield('content')
    </main>

    <!-- Footer dengan Kontak CS -->
    <footer class="footer-contact py-4 mt-auto">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8 mb-4 mb-lg-0">
                    <h4 class="mb-3">
                        <i class="bi bi-headset me-2"></i>Butuh Bantuan? Hubungi Customer Service
                    </h4>
                    <div class="row">
                        <div class="col-md-4 cs-contact">
                            <div class="d-flex align-items-center mb-3">
                                <i class="bi bi-telephone me-3"></i>
                                <div>
                                    <small>Telepon/WA</small>
                                    <div class="fw-bold">+0813-5746-2021</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 cs-contact">
                            <div class="d-flex align-items-center mb-3">
                                <i class="bi bi-instagram me-3"></i>
                                <div>
                                    <small>Instagram</small>
                                    <div class="fw-bold">@hmsi.store</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 cs-contact">
                            <div class="d-flex align-items-center mb-3">
                                <i class="bi bi-envelope me-3"></i>
                                <div>
                                    <small>Email</small>
                                    <div class="fw-bold">cs@kwuhmsi.telkomuniv.ac.id</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <h5 class="mb-3">SIM Kewirausahaan HMSI</h5>
                    <p class="mb-1 small">
                        Telkom University Surabaya
                    </p>
                    <p class="small opacity-75">
                        &copy; {{ date('Y') }} Kelompok 9 - Proyek Perangkat Lunak
                    </p>
                </div>
            </div>
        </div>
    </footer>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
