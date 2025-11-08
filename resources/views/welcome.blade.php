<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang di Aplikasi Kelola</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Poppins', sans-serif;
        }
        .navbar {
            background-color: #0d6efd;
        }
        .navbar-brand, .nav-link {
            color: white !important;
        }
        .hero {
            background: linear-gradient(135deg, #0d6efd, #6610f2);
            color: white;
            text-align: center;
            padding: 100px 20px;
            border-radius: 15px;
            margin-top: 30px;
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: 0.3s;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        footer {
            margin-top: 60px;
            background-color: #212529;
            color: white;
            padding: 20px 0;
        }
    </style>
</head>
<body>

    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">Aplikasi Kelola</a>
            <div class="ms-auto">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/home') }}" class="btn btn-light">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-light me-2">Login</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-outline-light">Register</a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    {{-- Hero Section --}}
    <div class="container">
        <div class="hero">
            <h1 class="fw-bold mb-3">Selamat Datang di Aplikasi Kelola</h1>
            <p class="lead">Kelola produk, kategori, dan data lainnya dengan mudah melalui sistem ini.</p>
            <div class="mt-4">
                <a href="{{ route('login') }}" class="btn btn-light btn-lg me-2">Login Sekarang</a>
                <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg">Daftar Akun</a>
            </div>
        </div>

        {{-- Fitur Section --}}
        <div class="row mt-5">
            <div class="col-md-4">
                <div class="card p-4 text-center">
                    <h4 class="fw-bold">Kelola Produk</h4>
                    <p>Tambah, ubah, hapus, dan ekspor data produk Anda dengan mudah.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4 text-center">
                    <h4 class="fw-bold">Kelola Kategori</h4>
                    <p>Atur kategori produk untuk memudahkan pencarian dan pengelompokan data.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4 text-center">
                    <h4 class="fw-bold">Laporan & Statistik</h4>
                    <p>Lihat laporan penjualan dan grafik analisis secara real-time.</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Footer --}}
    <footer class="text-center mt-5">
        <div class="container">
            <small>© {{ date('Y') }} Aplikasi Kelola — Semua Hak Dilindungi</small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
