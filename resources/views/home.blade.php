@extends('layout.master')
@section('title', 'Dashboard')

@section('content')
<div class="container mt-4">
    <div class="text-center mb-4">
        <h2 class="fw-bold">Halo, {{ Auth::user()->name }} 👋</h2>
        <p class="text-muted">Selamat datang di Aplikasi Laravel</p>
    </div>

    @if (Auth::user()->usertype == 'admin')
        {{-- Dashboard Admin --}}
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body">
                <h4 class="card-title text-primary fw-bold">Dashboard Admin</h4>
                <p class="card-text">Kelola semua data penting dari aplikasi di sini:</p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('produk.index') }}" class="btn btn-outline-primary btn-sm">Kelola Produk</a>
                    <a href="{{ route('kategori.index') }}" class="btn btn-outline-success btn-sm">Kelola Kategori</a>
                    {{-- <a href="{{ route('user.index') }}" class="btn btn-outline-info btn-sm">Kelola User</a> --}}
                </div>
            </div>
        </div>

    @elseif (Auth::user()->usertype == 'kasir')
        {{-- Dashboard Kasir --}}
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body">
                <h4 class="card-title text-success fw-bold">Dashboard Kasir</h4>
                <p class="card-text">Kelola transaksi dan penjualan di sini:</p>
                <a href="#" class="btn btn-outline-success btn-sm">Buka Laporan</a>
            </div>
        </div>

    @else
        {{-- Dashboard User Biasa --}}
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body">
                <h4 class="card-title text-secondary fw-bold">Dashboard Pengguna</h4>
                <p class="card-text">Terima kasih telah menggunakan aplikasi kami.</p>
                <a href="{{ url('/') }}" class="btn btn-outline-secondary btn-sm">Kembali ke Beranda</a>
            </div>
        </div>
    @endif
</div>
@endsection
