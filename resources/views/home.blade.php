@extends('layouts.template')

@section('styles')
    <style>
        .hero-section {
            background: linear-gradient(135deg, #0d6efd, #084298);
            border-radius: 22px;
            color: white;
            overflow: hidden;
            position: relative;
        }

        .hero-section::after {
            content: "";
            position: absolute;
            right: -80px;
            top: -80px;
            width: 260px;
            height: 260px;
            background: rgba(255, 255, 255, 0.12);
            border-radius: 50%;
        }

        .hero-section::before {
            content: "";
            position: absolute;
            right: 90px;
            bottom: -90px;
            width: 210px;
            height: 210px;
            background: rgba(255, 255, 255, 0.08);
            border-radius: 50%;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.16);
            padding: 8px 14px;
            border-radius: 999px;
            font-size: 14px;
            margin-bottom: 18px;
        }

        .hero-title {
            font-size: 38px;
            font-weight: 800;
            line-height: 1.15;
        }

        .hero-subtitle {
            font-size: 16px;
            opacity: 0.95;
            max-width: 820px;
        }

        .stat-card {
            border-radius: 18px;
            transition: 0.2s ease;
            border: none;
        }

        .stat-card:hover {
            transform: translateY(-4px);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            background-color: #eaf3ff;
            color: #0d6efd;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            margin: 0 auto 12px auto;
        }

        .stat-number {
            font-size: 34px;
            font-weight: 800;
            color: #0d6efd;
            margin-bottom: 2px;
        }

        .section-title {
            font-weight: 800;
            margin-bottom: 6px;
        }

        .summary-card {
            border-radius: 18px;
            border: none;
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 9px 0;
            border-bottom: 1px solid #eef2f7;
        }

        .summary-item:last-child {
            border-bottom: none;
        }

        .summary-number {
            font-weight: 800;
            color: #0d6efd;
        }

        .feature-card {
            border-radius: 18px;
            border: none;
            transition: 0.2s ease;
        }

        .feature-card:hover {
            transform: translateY(-4px);
        }

        .feature-icon {
            width: 50px;
            height: 50px;
            border-radius: 14px;
            background-color: #eaf3ff;
            color: #0d6efd;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            margin-bottom: 14px;
        }

        .quick-card {
            border-radius: 18px;
            background: white;
            border: none;
        }

        .quick-link {
            text-decoration: none;
            color: inherit;
        }

        .quick-box {
            border: 1px solid #eef2f7;
            border-radius: 16px;
            padding: 16px;
            transition: 0.2s ease;
            height: 100%;
        }

        .quick-box:hover {
            border-color: #0d6efd;
            background-color: #f8fbff;
        }
    </style>
@endsection

@section('content')
    <div class="container mt-4 mb-5">

        {{-- Hero --}}
        <div class="hero-section shadow-sm mb-4">
            <div class="hero-content p-4 p-md-5">
                <div class="hero-badge">
                    <i class="fa-solid fa-water"></i>
                    WebGIS Kebencanaan Banjir
                </div>

                <h1 class="hero-title mb-3">SIBAS WebGIS</h1>

                <p class="hero-subtitle mb-4">
                    Sistem Informasi Banjir Semarang berbasis WebGIS untuk memetakan titik lokasi kebencanaan,
                    jalur evakuasi, dan zona rawan banjir secara interaktif.
                </p>

                <div class="d-flex gap-2 flex-wrap">
                    <a href="{{ route('peta') }}" class="btn btn-light text-primary fw-semibold px-4">
                        <i class="fa-solid fa-map-location-dot me-1"></i>
                        Buka Peta
                    </a>

                    <a href="{{ route('table') }}" class="btn btn-outline-light fw-semibold px-4">
                        <i class="fa-solid fa-table me-1"></i>
                        Lihat Tabel
                    </a>

                    <a href="{{ route('tentang') }}" class="btn btn-outline-light fw-semibold px-4">
                        <i class="fa-solid fa-circle-info me-1"></i>
                        Tentang
                    </a>
                </div>
            </div>
        </div>

        {{-- Statistik Utama --}}
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="card stat-card shadow-sm h-100">
                    <div class="card-body text-center">
                        <div class="stat-icon">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <p class="stat-number">{{ $points_count }}</p>
                        <h6 class="fw-bold mb-1">Titik Lokasi</h6>
                        <small class="text-muted">Banjir, posko, titik kumpul, dan fasilitas kesehatan</small>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card stat-card shadow-sm h-100">
                    <div class="card-body text-center">
                        <div class="stat-icon">
                            <i class="fa-solid fa-route"></i>
                        </div>
                        <p class="stat-number">{{ $polylines_count }}</p>
                        <h6 class="fw-bold mb-1">Jalur Evakuasi</h6>
                        <small class="text-muted">Rute aman, alternatif, dan rawan</small>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card stat-card shadow-sm h-100">
                    <div class="card-body text-center">
                        <div class="stat-icon">
                            <i class="fa-solid fa-draw-polygon"></i>
                        </div>
                        <p class="stat-number">{{ $polygons_count }}</p>
                        <h6 class="fw-bold mb-1">Zona Rawan</h6>
                        <small class="text-muted">Zona banjir, rob, dan wilayah terdampak</small>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card stat-card shadow-sm h-100">
                    <div class="card-body text-center">
                        <div class="stat-icon">
                            <i class="fa-solid fa-users"></i>
                        </div>
                        <p class="stat-number">{{ $users_count }}</p>
                        <h6 class="fw-bold mb-1">User</h6>
                        <small class="text-muted">Pengguna yang terdaftar dalam sistem</small>
                    </div>
                </div>
            </div>
        </div>

        {{-- Ringkasan Dashboard --}}
        <div class="mb-3">
            <h4 class="section-title">Ringkasan Data Kebencanaan</h4>
            <p class="text-muted mb-0">
                Rekap data berdasarkan kategori titik, status jalur, jenis zona, dan tingkat risiko.
            </p>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card summary-card shadow-sm h-100">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3">
                            <i class="fa-solid fa-location-dot text-primary me-1"></i>
                            Titik Lokasi
                        </h5>

                        <div class="summary-item">
                            <span>Titik Banjir</span>
                            <span class="summary-number">{{ $titik_banjir_count }}</span>
                        </div>

                        <div class="summary-item">
                            <span>Posko Evakuasi</span>
                            <span class="summary-number">{{ $posko_evakuasi_count }}</span>
                        </div>

                        <div class="summary-item">
                            <span>Titik Kumpul</span>
                            <span class="summary-number">{{ $titik_kumpul_count }}</span>
                        </div>

                        <div class="summary-item">
                            <span>Rumah Sakit</span>
                            <span class="summary-number">{{ $rumah_sakit_count }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card summary-card shadow-sm h-100">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3">
                            <i class="fa-solid fa-route text-primary me-1"></i>
                            Jalur Evakuasi
                        </h5>

                        <div class="summary-item">
                            <span>Jalur Aman</span>
                            <span class="fw-bold text-success">{{ $jalur_aman_count }}</span>
                        </div>

                        <div class="summary-item">
                            <span>Jalur Alternatif</span>
                            <span class="fw-bold text-warning">{{ $jalur_alternatif_count }}</span>
                        </div>

                        <div class="summary-item">
                            <span>Jalur Rawan</span>
                            <span class="fw-bold text-danger">{{ $jalur_rawan_count }}</span>
                        </div>

                        <div class="summary-item">
                            <span>Risiko Tinggi Titik</span>
                            <span class="fw-bold text-danger">{{ $risiko_tinggi_point_count }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card summary-card shadow-sm h-100">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3">
                            <i class="fa-solid fa-draw-polygon text-primary me-1"></i>
                            Zona Rawan
                        </h5>

                        <div class="summary-item">
                            <span>Zona Banjir</span>
                            <span class="summary-number">{{ $zona_banjir_count }}</span>
                        </div>

                        <div class="summary-item">
                            <span>Zona Rob</span>
                            <span class="summary-number">{{ $zona_rob_count }}</span>
                        </div>

                        <div class="summary-item">
                            <span>Wilayah Terdampak</span>
                            <span class="summary-number">{{ $wilayah_terdampak_count }}</span>
                        </div>

                        <div class="summary-item">
                            <span>Risiko Tinggi Zona</span>
                            <span class="fw-bold text-danger">{{ $risiko_tinggi_polygon_count }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Akses Cepat --}}
        <div class="card quick-card shadow-sm mb-4">
            <div class="card-body p-4">
                <h4 class="section-title">Akses Cepat</h4>
                <p class="text-muted">
                    Gunakan menu berikut untuk mengakses fitur utama SIBAS WebGIS.
                </p>

                <div class="row g-3">
                    <div class="col-md-4">
                        <a href="{{ route('peta') }}" class="quick-link">
                            <div class="quick-box">
                                <i class="fa-solid fa-map-location-dot text-primary fs-3 mb-3"></i>
                                <h5 class="fw-bold">Kelola Peta</h5>
                                <p class="text-muted mb-0">
                                    Tambahkan dan lihat data spasial dalam bentuk point, polyline, dan polygon.
                                </p>
                            </div>
                        </a>
                    </div>

                    <div class="col-md-4">
                        <a href="{{ route('table') }}" class="quick-link">
                            <div class="quick-box">
                                <i class="fa-solid fa-table text-primary fs-3 mb-3"></i>
                                <h5 class="fw-bold">Tabel Data</h5>
                                <p class="text-muted mb-0">
                                    Lihat daftar data lengkap beserta atribut, foto, dan aksi edit atau hapus.
                                </p>
                            </div>
                        </a>
                    </div>

                    <div class="col-md-4">
                        <a href="{{ route('tentang') }}" class="quick-link">
                            <div class="quick-box">
                                <i class="fa-solid fa-circle-info text-primary fs-3 mb-3"></i>
                                <h5 class="fw-bold">Tentang Aplikasi</h5>
                                <p class="text-muted mb-0">
                                    Lihat informasi aplikasi, fitur, teknologi yang digunakan, dan informasi pembuat.
                                </p>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Fitur --}}
        <div class="mb-3">
            <h4 class="section-title">Fitur Utama</h4>
            <p class="text-muted mb-0">
                SIBAS dikembangkan untuk mendukung pengelolaan data spasial kebencanaan secara interaktif.
            </p>
        </div>

        <div class="row g-3">
            <div class="col-md-4">
                <div class="card feature-card shadow-sm h-100">
                    <div class="card-body p-4">
                        <div class="feature-icon">
                            <i class="fa-solid fa-map"></i>
                        </div>
                        <h5 class="fw-bold">Pemetaan Interaktif</h5>
                        <p class="text-muted mb-0">
                            Menampilkan titik banjir, jalur evakuasi, dan zona rawan dalam peta interaktif berbasis Leaflet.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card feature-card shadow-sm h-100">
                    <div class="card-body p-4">
                        <div class="feature-icon">
                            <i class="fa-solid fa-filter"></i>
                        </div>
                        <h5 class="fw-bold">Filter dan Legenda</h5>
                        <p class="text-muted mb-0">
                            Data dapat difilter berdasarkan kategori, tingkat risiko, status jalur, dan jenis zona.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card feature-card shadow-sm h-100">
                    <div class="card-body p-4">
                        <div class="feature-icon">
                            <i class="fa-solid fa-database"></i>
                        </div>
                        <h5 class="fw-bold">Pengelolaan Data</h5>
                        <p class="text-muted mb-0">
                            Data tersimpan dalam PostgreSQL/PostGIS dan dapat dikelola melalui fitur tambah, edit, hapus, dan tabel.
                        </p>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
