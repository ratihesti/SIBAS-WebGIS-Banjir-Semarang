@extends('layouts.template')

@section('styles')
    <style>
        .about-hero {
            background: linear-gradient(135deg, #0d6efd, #084298);
            border-radius: 22px;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .about-hero::after {
            content: "";
            position: absolute;
            width: 240px;
            height: 240px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.12);
            right: -70px;
            top: -80px;
        }

        .about-hero::before {
            content: "";
            position: absolute;
            width: 180px;
            height: 180px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.08);
            right: 90px;
            bottom: -80px;
        }

        .about-content {
            position: relative;
            z-index: 2;
        }

        .about-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.16);
            padding: 8px 14px;
            border-radius: 999px;
            font-size: 14px;
            margin-bottom: 18px;
        }

        .about-title {
            font-size: 36px;
            font-weight: 800;
            line-height: 1.15;
        }

        .about-subtitle {
            font-size: 16px;
            opacity: 0.95;
            max-width: 840px;
        }

        .section-card {
            border-radius: 18px;
            border: none;
        }

        .section-title {
            font-weight: 800;
            margin-bottom: 10px;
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

        .tech-badge {
            background-color: #eaf3ff;
            color: #0d6efd;
            border-radius: 999px;
            padding: 8px 14px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-weight: 600;
            margin: 4px;
        }

        .profile-box {
            background-color: #f8fbff;
            border: 1px solid #e6f0ff;
            border-radius: 16px;
            padding: 18px;
        }

        .info-table th {
            color: #374151;
            white-space: nowrap;
        }

        .info-note {
            border-left: 5px solid #0d6efd;
            background-color: #eaf3ff;
            border-radius: 12px;
            padding: 16px;
        }
    </style>
@endsection

@section('content')
    <div class="container mt-4 mb-5">

        {{-- Hero --}}
        <div class="about-hero shadow-sm mb-4">
            <div class="about-content p-4 p-md-5">
                <div class="about-badge">
                    <i class="fa-solid fa-circle-info"></i>
                    Tentang Aplikasi
                </div>

                <h1 class="about-title mb-3">Tentang SIBAS WebGIS</h1>

                <p class="about-subtitle mb-0">
                    SIBAS merupakan Sistem Informasi Banjir Semarang berbasis WebGIS yang dikembangkan untuk
                    mendukung pengelolaan, visualisasi, dan pemetaan data spasial kebencanaan banjir secara interaktif.
                </p>
            </div>
        </div>

        {{-- Deskripsi --}}
        <div class="card section-card shadow-sm mb-4">
            <div class="card-body p-4">
                <h4 class="section-title">Gambaran Umum</h4>

                <p>
                    <strong>SIBAS</strong> merupakan singkatan dari <strong>Sistem Informasi Banjir Semarang</strong>.
                    Aplikasi ini dikembangkan sebagai WebGIS untuk menampilkan dan mengelola informasi spasial terkait
                    kebencanaan banjir di Kota Semarang. Informasi yang ditampilkan meliputi titik lokasi kebencanaan,
                    jalur evakuasi, serta zona rawan banjir atau rob.
                </p>

                <p>
                    Data spasial pada aplikasi ini dapat ditambahkan secara langsung melalui proses digitasi pada peta.
                    Pengguna dapat membuat data berbentuk <em>point</em>, <em>polyline</em>, dan <em>polygon</em>,
                    kemudian melengkapi atribut seperti nama lokasi, kategori, tingkat risiko, status jalur, deskripsi,
                    serta foto pendukung.
                </p>

                <p class="mb-0">
                    SIBAS juga dilengkapi dengan fitur tabel data, filter peta, legenda, pilihan basemap, popup informasi,
                    serta dashboard ringkasan. Fitur tersebut dibuat agar data kebencanaan dapat dibaca dengan lebih mudah
                    dan terstruktur.
                </p>
            </div>
        </div>

        {{-- Jenis Data --}}
        <div class="mb-3">
            <h4 class="section-title">Jenis Data Spasial</h4>
            <p class="text-muted mb-0">
                Aplikasi ini mengelola tiga jenis data spasial utama yang digunakan dalam pemetaan kebencanaan banjir.
            </p>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card feature-card shadow-sm h-100">
                    <div class="card-body p-4">
                        <div class="feature-icon">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <h5 class="fw-bold">Titik Lokasi Kebencanaan</h5>
                        <p class="text-muted mb-0">
                            Digunakan untuk memetakan titik banjir, posko evakuasi, titik kumpul, dan fasilitas kesehatan
                            yang berkaitan dengan penanganan banjir.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card feature-card shadow-sm h-100">
                    <div class="card-body p-4">
                        <div class="feature-icon">
                            <i class="fa-solid fa-route"></i>
                        </div>
                        <h5 class="fw-bold">Jalur Evakuasi</h5>
                        <p class="text-muted mb-0">
                            Digunakan untuk menampilkan rute evakuasi menuju lokasi yang lebih aman, dengan status jalur
                            seperti aman, alternatif, atau rawan.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card feature-card shadow-sm h-100">
                    <div class="card-body p-4">
                        <div class="feature-icon">
                            <i class="fa-solid fa-draw-polygon"></i>
                        </div>
                        <h5 class="fw-bold">Zona Rawan Banjir</h5>
                        <p class="text-muted mb-0">
                            Digunakan untuk menggambarkan kawasan rawan banjir, zona rob, atau wilayah terdampak dalam
                            bentuk area/polygon.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Teknologi --}}
        <div class="card section-card shadow-sm mb-4">
            <div class="card-body p-4">
                <h4 class="section-title">Teknologi yang Digunakan</h4>

                <p class="text-muted">
                    SIBAS dikembangkan dengan beberapa teknologi utama yang mendukung pengelolaan data spasial berbasis web.
                </p>

                <div class="mt-3">
                    <span class="tech-badge">
                        <i class="fa-brands fa-laravel"></i>
                        Laravel
                    </span>

                    <span class="tech-badge">
                        <i class="fa-solid fa-database"></i>
                        PostgreSQL/PostGIS
                    </span>

                    <span class="tech-badge">
                        <i class="fa-solid fa-map"></i>
                        Leaflet
                    </span>

                    <span class="tech-badge">
                        <i class="fa-solid fa-pen-ruler"></i>
                        Leaflet Draw
                    </span>

                    <span class="tech-badge">
                        <i class="fa-solid fa-table"></i>
                        DataTables
                    </span>

                    <span class="tech-badge">
                        <i class="fa-brands fa-bootstrap"></i>
                        Bootstrap
                    </span>
                </div>
            </div>
        </div>

        {{-- Fitur --}}
        <div class="card section-card shadow-sm mb-4">
            <div class="card-body p-4">
                <h4 class="section-title">Fitur Aplikasi</h4>

                <div class="row g-3 mt-1">
                    <div class="col-md-6">
                        <div class="d-flex gap-3">
                            <div class="feature-icon flex-shrink-0">
                                <i class="fa-solid fa-map-location-dot"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Peta Interaktif</h6>
                                <p class="text-muted mb-0">
                                    Menampilkan data spasial dalam bentuk peta dengan pilihan basemap OpenStreetMap,
                                    satelit, dan topografi.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="d-flex gap-3">
                            <div class="feature-icon flex-shrink-0">
                                <i class="fa-solid fa-pen-ruler"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Digitasi Data</h6>
                                <p class="text-muted mb-0">
                                    Pengguna dapat menambahkan data point, polyline, dan polygon langsung pada halaman peta.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="d-flex gap-3">
                            <div class="feature-icon flex-shrink-0">
                                <i class="fa-solid fa-filter"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Filter dan Legenda</h6>
                                <p class="text-muted mb-0">
                                    Data dapat difilter berdasarkan kategori titik, tingkat risiko, status jalur, dan jenis zona.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="d-flex gap-3">
                            <div class="feature-icon flex-shrink-0">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">CRUD Data Spasial</h6>
                                <p class="text-muted mb-0">
                                    Data dapat ditambahkan, diedit, dihapus, dan ditampilkan dalam bentuk tabel maupun peta.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Informasi Pembuat --}}
        <div class="card section-card shadow-sm">
            <div class="card-body p-4">
                <h4 class="section-title">Informasi Pembuat</h4>

                <div class="row g-4 align-items-stretch">
                    <div class="col-md-7">
                        <div class="profile-box h-100">
                            <table class="table table-borderless info-table mb-0">
                                <tr>
                                    <th width="170">Nama</th>
                                    <td>: Ratih Esti Mutiarahati</td>
                                </tr>
                                <tr>
                                    <th>NIM</th>
                                    <td>: 24/535893/SV/24327</td>
                                </tr>
                                <tr>
                                    <th>Program Studi</th>
                                    <td>: Sistem Informasi Geografis</td>
                                </tr>
                                <tr>
                                    <th>Mata Kuliah</th>
                                    <td>: Pemrograman Geospasial Web Lanjut</td>
                                </tr>
                                <tr>
                                    <th>Judul Project</th>
                                    <td>: SIBAS WebGIS: Sistem Informasi Banjir Semarang</td>
                                </tr>
                                <tr>
                                    <th>Lokasi Kajian</th>
                                    <td>: Kota Semarang</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <div class="col-md-5">
                        <div class="info-note h-100">
                            <h6 class="fw-bold">
                                <i class="fa-solid fa-circle-check text-primary me-1"></i>
                                Tujuan Pengembangan
                            </h6>
                            <p class="mb-0">
                                Aplikasi ini dibuat untuk menunjukkan penerapan Laravel, PostgreSQL/PostGIS, Leaflet,
                                GeoJSON, digitasi data spasial, serta pengelolaan data kebencanaan banjir berbasis WebGIS.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
