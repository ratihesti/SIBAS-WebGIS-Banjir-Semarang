@extends('layouts.template')

@section('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.8/css/dataTables.dataTables.css">
    <style>
        body {
            background-color: #f8f9fa;
        }

        .table-img {
            width: 180px;
            border-radius: 8px;
        }
    </style>
@endsection

@section('content')
    <div class="container mt-4">
        <div class="card shadow-sm">
            <div class="card-header">
                <h3 class="mb-0">Tabel Data Point</h3>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle" id="tabeldatapoints">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Deskripsi</th>
                                <th>Foto</th>
                                <th>Tanggal Dibuat</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $no = 1;
                            @endphp
                            @foreach ($points as $p)
                                <tr>
                                    <td>{{ $no++ }}</td>
                                    <td>{{ $p['name'] }}</td>
                                    <td>{{ $p['description'] }}</td>
                                    <td>
                                        <img src="{{ asset('storage/images/' . $p['image']) }}" alt=""
                                            class="table-img">
                                    </td>
                                    <td>
                                        {{ $p['created_at']->format('d M Y') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card shadow-sm mt-4">
            <div class="card-header">
                <h3 class="mb-0">Tabel Data Polyline</h3>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle" id="tabeldatapolylines">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Deskripsi</th>
                                <th>Foto</th>
                                <th>Tanggal Dibuat</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $no = 1;
                            @endphp
                            @foreach ($polylines as $p)
                                <tr>
                                    <td>{{ $no++ }}</td>
                                    <td>{{ $p['name'] }}</td>
                                    <td>{{ $p['description'] }}</td>
                                    <td>
                                        <img src="{{ asset('storage/images/' . $p['image']) }}" alt=""
                                            class="table-img">
                                    </td>
                                    <td>
                                        {{ $p['created_at']->format('d M Y') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card shadow-sm mt-4">
            <div class="card-header">
                <h3 class="mb-0">Tabel Data Polygon</h3>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle" id="tabeldatapolygons">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Deskripsi</th>
                                <th>Foto</th>
                                <th>Tanggal Dibuat</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $no = 1;
                            @endphp
                            @foreach ($polygons as $p)
                                <tr>
                                    <td>{{ $no++ }}</td>
                                    <td>{{ $p['name'] }}</td>
                                    <td>{{ $p['description'] }}</td>
                                    <td>
                                        <img src="{{ asset('storage/images/' . $p['image']) }}" alt=""
                                            class="table-img">
                                    </td>
                                    <td>
                                        {{ $p['created_at'] }}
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
