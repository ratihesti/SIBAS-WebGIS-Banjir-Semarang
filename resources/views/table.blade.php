@extends('layouts.template')

@section('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.8/css/dataTables.dataTables.css">

    <style>
        .page-header {
            background: linear-gradient(135deg, #0d6efd, #084298);
            color: white;
            border-radius: 20px;
            padding: 28px;
            margin-bottom: 24px;
        }

        .page-header h2 {
            font-weight: 800;
            margin-bottom: 6px;
        }

        .data-card {
            border-radius: 18px;
            border: none;
            overflow: hidden;
        }

        .data-card .card-header {
            background: white;
            border-bottom: 1px solid #eef2f7;
            padding: 18px 22px;
        }

        .data-card .card-header h3 {
            font-size: 20px;
            font-weight: 800;
            margin-bottom: 3px;
        }

        .data-card .card-header p {
            font-size: 14px;
            margin-bottom: 0;
            color: #6c757d;
        }

        .table {
            font-size: 14px;
        }

        .table th {
            white-space: nowrap;
            font-weight: 700;
        }

        .table td {
            vertical-align: middle;
        }

        .table-img {
            width: 120px;
            height: 80px;
            object-fit: cover;
            border-radius: 12px;
            border: 1px solid #eef2f7;
        }

        .badge-rendah {
            background-color: #1a9850;
        }

        .badge-sedang {
            background-color: #fdae61;
            color: #212529;
        }

        .badge-tinggi {
            background-color: #d73027;
        }

        .action-btn {
            border-radius: 8px;
            font-size: 13px;
            padding: 5px 10px;
        }

        .empty-image {
            font-size: 13px;
            color: #6c757d;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid px-4 mt-4 mb-5">

        <div class="page-header shadow-sm">
            <h2>Tabel Data SIBAS WebGIS</h2>
            <p class="mb-0">
                Data titik lokasi kebencanaan, jalur evakuasi, dan zona rawan banjir yang tersimpan dalam database.
            </p>
        </div>

        {{-- Tabel Point --}}
        <div class="card data-card shadow-sm mb-4">
            <div class="card-header">
                <h3>
                    <i class="fa-solid fa-location-dot text-primary me-1"></i>
                    Titik Lokasi Kebencanaan
                </h3>
                <p>Memuat titik banjir, posko evakuasi, titik kumpul, dan fasilitas kesehatan.</p>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle" id="tabeldatapoints">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Nama Lokasi</th>
                                <th>Kategori</th>
                                <th>Risiko</th>
                                <th>Alamat</th>
                                <th>Deskripsi</th>
                                <th>Foto</th>
                                <th>Dibuat</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @php $no = 1; @endphp

                            @foreach ($points as $p)
                                <tr>
                                    <td>{{ $no++ }}</td>
                                    <td class="fw-semibold">{{ $p->name }}</td>
                                    <td>{{ $p->kategori_lokasi ?? '-' }}</td>

                                    <td>
                                        @if (($p->tingkat_risiko ?? '') == 'Rendah')
                                            <span class="badge badge-rendah">Rendah</span>
                                        @elseif (($p->tingkat_risiko ?? '') == 'Sedang')
                                            <span class="badge badge-sedang">Sedang</span>
                                        @elseif (($p->tingkat_risiko ?? '') == 'Tinggi')
                                            <span class="badge badge-tinggi">Tinggi</span>
                                        @else
                                            <span class="badge bg-secondary">-</span>
                                        @endif
                                    </td>

                                    <td>{{ $p->alamat ?? '-' }}</td>
                                    <td>{{ $p->description }}</td>

                                    <td>
                                        @if (!empty($p->image))
                                            <img src="{{ asset('storage/images/' . $p->image) }}" alt=""
                                                class="table-img">
                                        @else
                                            <span class="empty-image">Tidak ada foto</span>
                                        @endif
                                    </td>

                                    <td>
                                        {{ $p->created_at ? $p->created_at->format('d M Y') : '-' }}
                                    </td>

                                    <td>
                                        <div class="d-flex gap-2">
                                            <a href="{{ route('point.edit', $p->id) }}"
                                                class="btn btn-warning text-white action-btn">
                                                <i class="fa-solid fa-pen-to-square me-1"></i>
                                                Edit
                                            </a>

                                            <form action="{{ route('points.delete', $p->id) }}" method="post"
                                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus data point ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger action-btn">
                                                    <i class="fa-solid fa-trash me-1"></i>
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Tabel Polyline --}}
        <div class="card data-card shadow-sm mb-4">
            <div class="card-header">
                <h3>
                    <i class="fa-solid fa-route text-primary me-1"></i>
                    Jalur Evakuasi
                </h3>
                <p>Memuat jalur evakuasi dengan status aman, alternatif, atau rawan.</p>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle" id="tabeldatapolylines">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Nama Jalur</th>
                                <th>Status Jalur</th>
                                <th>Estimasi Waktu</th>
                                <th>Deskripsi</th>
                                <th>Foto</th>
                                <th>Dibuat</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @php $no = 1; @endphp

                            @foreach ($polylines as $p)
                                <tr>
                                    <td>{{ $no++ }}</td>
                                    <td class="fw-semibold">{{ $p->name }}</td>

                                    <td>
                                        @if (($p->status_jalur ?? '') == 'Aman')
                                            <span class="badge badge-rendah">Aman</span>
                                        @elseif (($p->status_jalur ?? '') == 'Alternatif')
                                            <span class="badge badge-sedang">Alternatif</span>
                                        @elseif (($p->status_jalur ?? '') == 'Rawan')
                                            <span class="badge badge-tinggi">Rawan</span>
                                        @else
                                            <span class="badge bg-secondary">-</span>
                                        @endif
                                    </td>

                                    <td>{{ $p->estimasi_waktu ?? '-' }}</td>
                                    <td>{{ $p->description }}</td>

                                    <td>
                                        @if (!empty($p->image))
                                            <img src="{{ asset('storage/images/' . $p->image) }}" alt=""
                                                class="table-img">
                                        @else
                                            <span class="empty-image">Tidak ada foto</span>
                                        @endif
                                    </td>

                                    <td>
                                        {{ $p->created_at ? $p->created_at->format('d M Y') : '-' }}
                                    </td>

                                    <td>
                                        <div class="d-flex gap-2">
                                            <a href="{{ route('polyline.edit', $p->id) }}"
                                                class="btn btn-warning text-white action-btn">
                                                <i class="fa-solid fa-pen-to-square me-1"></i>
                                                Edit
                                            </a>

                                            <form action="{{ route('polylines.delete', $p->id) }}" method="post"
                                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus data polyline ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger action-btn">
                                                    <i class="fa-solid fa-trash me-1"></i>
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Tabel Polygon --}}
        <div class="card data-card shadow-sm mb-4">
            <div class="card-header">
                <h3>
                    <i class="fa-solid fa-draw-polygon text-primary me-1"></i>
                    Zona Rawan Banjir
                </h3>
                <p>Memuat zona banjir, zona rob, dan wilayah terdampak.</p>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle" id="tabeldatapolygons">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Nama Zona</th>
                                <th>Jenis Zona</th>
                                <th>Risiko</th>
                                <th>Deskripsi</th>
                                <th>Foto</th>
                                <th>Dibuat</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @php $no = 1; @endphp

                            @foreach ($polygons as $p)
                                <tr>
                                    <td>{{ $no++ }}</td>
                                    <td class="fw-semibold">{{ $p->name }}</td>
                                    <td>{{ $p->jenis_zona ?? '-' }}</td>

                                    <td>
                                        @if (($p->tingkat_risiko ?? '') == 'Rendah')
                                            <span class="badge badge-rendah">Rendah</span>
                                        @elseif (($p->tingkat_risiko ?? '') == 'Sedang')
                                            <span class="badge badge-sedang">Sedang</span>
                                        @elseif (($p->tingkat_risiko ?? '') == 'Tinggi')
                                            <span class="badge badge-tinggi">Tinggi</span>
                                        @else
                                            <span class="badge bg-secondary">-</span>
                                        @endif
                                    </td>

                                    <td>{{ $p->description }}</td>

                                    <td>
                                        @if (!empty($p->image))
                                            <img src="{{ asset('storage/images/' . $p->image) }}" alt=""
                                                class="table-img">
                                        @else
                                            <span class="empty-image">Tidak ada foto</span>
                                        @endif
                                    </td>

                                    <td>
                                        {{ $p->created_at ? $p->created_at->format('d M Y') : '-' }}
                                    </td>

                                    <td>
                                        <div class="d-flex gap-2">
                                            <a href="{{ route('polygon.edit', $p->id) }}"
                                                class="btn btn-warning text-white action-btn">
                                                <i class="fa-solid fa-pen-to-square me-1"></i>
                                                Edit
                                            </a>

                                            <form action="{{ route('polygons.delete', $p->id) }}" method="post"
                                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus data polygon ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger action-btn">
                                                    <i class="fa-solid fa-trash me-1"></i>
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
@endsection

@section('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script src="https://cdn.datatables.net/2.3.8/js/dataTables.js"></script>

    <script>
        new DataTable('#tabeldatapoints');
        new DataTable('#tabeldatapolylines');
        new DataTable('#tabeldatapolygons');
    </script>
@endsection
