@extends('layouts.app') 

@section('title', 'Admin Dashboard')

@section('content')
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        
        <a class="navbar-brand" href="{{ route('admin.dashboard') }}">Admin Panel</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                       data-bs-toggle="dropdown" aria-expanded="false">
                        
                        {{ Auth::user()->name }} 
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                        <li>
                            <form id="logout-form" action="{{ route('admin.logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item">Logout</button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main class="container mt-4">
    <div class="row">
        <div class="col-12">
            <h1>Selamat Datang di Admin Dashboard</h1>
            <p class="lead">Ringkasan aktivitas dan data terkini.</p>
        </div>
    </div>

    <div class="row mt-4">
        <!-- Placeholder Card 1: Statistik Pengguna -->
        <div class="col-md-4 mb-4">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h5 class="card-title">Total Pengguna</h5>
                    <p class="card-text h2">1,234</p>
                    <a href="#" class="text-white small">Lihat Detail &raquo;</a>
                </div>
            </div>
        </div>

        <!-- Placeholder Card 2: Aktivitas Terbaru -->
        <div class="col-md-4 mb-4">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h5 class="card-title">Aktivitas Terbaru</h5>
                    <p class="card-text h2">58 Baru</p>
                    <a href="{{ route('aktivitas.index') }}" class="text-white small">Kelola Aktivitas &raquo;</a>
                </div>
            </div>
        </div>

        <!-- Placeholder Card 3: Pesan Kontak -->
        <div class="col-md-4 mb-4">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <h5 class="card-title">Pesan Belum Dibaca</h5>
                    <p class="card-text h2">7</p>
                    <a href="#" class="text-white small">Lihat Pesan &raquo;</a>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection

{{-- CATATAN: Karena menggunakan @extends('layouts.app'), Anda tidak perlu lagi menyertakan tag <head>, <body>, dan script Bootstrap di file ini. Asumsi Bootstrap sudah dimuat di layouts/app.blade.php --}}
