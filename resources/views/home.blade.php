@extends('layouts.template')

@section('styles')
    <style>
        body {
            background-color: #f8f9fa;
        }

        .hero-card {
            border-radius: 10px;
        }

        .stat-card {
            border-radius: 10px;
            transition: 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
        }

        .stat-number {
            font-size: 28px;
            font-weight: bold;
            color: #0d6efd;
        }
    </style>
@endsection

@section('content')
<div class="container mt-4">

    {{-- Header --}}
    <div class="card hero-card shadow-sm mb-4">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">WebGIS CRUD</h3>
        </div>

        <div class="card-body">
            <p>
                Aplikasi ini merupakan hasil dari Praktikum
                <strong>Pemrograman Geospasial Web Lanjut (PGWL)</strong>
                yang disusun oleh mahasiswi D4 SIG UGM bernama Ratih Esti M.
            </p>

            <p>
                Aplikasi ini bertujuan untuk memberikan pengalaman belajar
                yang interaktif dan menyenangkan dalam memahami konsep-konsep
                geospasial melalui penggunaan teknologi web.
            </p>

            <hr>

            <p class="mb-1">
                Selamat datang di halaman utama PGWL!
            </p>

            <p class="mb-1">
                Silakan jelajahi fitur-fitur yang tersedia dan nikmati pengalaman menggunakan aplikasi ini.
            </p>

            <p class="mb-0">
                Jika Anda memiliki pertanyaan atau masukan, jangan ragu untuk menghubungi kami.
            </p>
        </div>
    </div>

    {{-- Statistik --}}
    <div class="row g-3">

        <div class="col-md-3">
            <div class="card stat-card shadow-sm h-100">
                <div class="card-body text-center">
                    <h5 class="card-title">Jumlah Point</h5>
                    <p class="stat-number">{{ $points_count }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card stat-card shadow-sm h-100">
                <div class="card-body text-center">
                    <h5 class="card-title">Jumlah Polyline</h5>
                    <p class="stat-number">{{ $polylines_count }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card stat-card shadow-sm h-100">
                <div class="card-body text-center">
                    <h5 class="card-title">Jumlah Polygon</h5>
                    <p class="stat-number">{{ $polygons_count }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card stat-card shadow-sm h-100">
                <div class="card-body text-center">
                    <h5 class="card-title">Jumlah User</h5>
                    <p class="stat-number">{{ $users_count }}</p>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
