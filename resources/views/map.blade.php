@extends('layouts.template')

@section('styles')
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    {{-- Leaflet Draw CSS --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.css">

    <style>
        .map-page-header {
            background: linear-gradient(135deg, #0d6efd, #084298);
            color: white;
            border-radius: 12px;
            padding: 18px 22px;
            margin-bottom: 16px;
            position: relative;
            overflow: hidden;
        }

        .map-page-header::after {
            content: "";
            position: absolute;
            right: -80px;
            top: -90px;
            width: 180px;
            height: 180px;
            background: rgba(255, 255, 255, 0.08);
            border-radius: 50%;
        }

        .map-page-header h3 {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 4px;
            position: relative;
            z-index: 2;
        }

        .map-page-header p {
            font-size: 14px;
            margin-bottom: 0;
            opacity: 0.95;
            position: relative;
            z-index: 2;
        }

        #map {
            height: 88vh;
            min-height: 620px;
            width: 100%;
            border-radius: 10px;
            overflow: hidden;
            border: 1px solid #dfe5ee;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.12);
        }

        .leaflet-control-layers,
        .leaflet-bar,
        .leaflet-control-zoom {
            border: none !important;
            border-radius: 10px !important;
            overflow: hidden;
            box-shadow: 0 6px 16px rgba(15, 23, 42, 0.14) !important;
        }

        .leaflet-control-layers {
            padding: 8px;
            font-size: 13px;
        }

        .filter-box {
            background: white;
            padding: 14px;
            border-radius: 14px;
            box-shadow: 0 6px 18px rgba(15, 23, 42, 0.15);
            font-size: 13px;
            width: 235px;
            border: 1px solid #eef2f7;
        }

        .filter-box h6 {
            font-weight: 800;
            color: #0d6efd;
            margin-bottom: 10px;
        }

        .filter-box label {
            font-size: 12px;
            margin-bottom: 4px;
            font-weight: 700;
            color: #374151;
        }

        .filter-box select {
            font-size: 13px;
            border-radius: 10px;
            margin-bottom: 8px;
        }

        .filter-box button {
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
        }

        .legend {
            background: white;
            padding: 14px 16px;
            border-radius: 14px;
            box-shadow: 0 6px 18px rgba(15, 23, 42, 0.15);
            line-height: 1.6;
            font-size: 13px;
            border: 1px solid #eef2f7;
        }

        .legend h6 {
            margin-bottom: 8px;
            font-weight: 800;
            color: #0d6efd;
        }

        .legend i {
            width: 14px;
            height: 14px;
            float: left;
            margin-right: 8px;
            margin-top: 4px;
            opacity: 0.95;
            border-radius: 4px;
        }

        .coordinate-box {
            background: white;
            padding: 8px 12px;
            border-radius: 10px;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.13);
            font-size: 13px;
            border: 1px solid #eef2f7;
        }

        .leaflet-popup-content-wrapper {
            border-radius: 14px;
            box-shadow: 0 8px 22px rgba(15, 23, 42, 0.18);
        }

        .leaflet-popup-content {
            font-size: 13px;
            line-height: 1.5;
        }

        .leaflet-popup-content img {
            border-radius: 10px;
            margin-top: 8px;
        }

        .leaflet-popup-content-wrapper {
            border-radius: 10px;
        }

        .leaflet-popup-content {
            font-size: 13px;
            line-height: 1.6;
            min-width: 230px;
        }

        .leaflet-popup-content b {
            color: #333;
        }

        .leaflet-popup-content .img-thumbnail {
            width: 100%;
            max-height: 140px;
            object-fit: cover;
            border-radius: 8px;
            margin-top: 8px;
        }

        .leaflet-popup-content .d-flex {
            margin-top: 8px;
        }

        .leaflet-popup-content .btn-sm {
            font-size: 12px;
            padding: 4px 8px;
            border-radius: 6px;
        }

        .sibas-popup-simple {
            min-width: 260px;
            max-width: 330px;
        }

        .sibas-popup-title {
            font-size: 20px;
            font-weight: 700;
            color: #333;
            margin-bottom: 10px;
            text-transform: uppercase;
        }

        .sibas-popup-row {
            display: grid;
            grid-template-columns: 95px 1fr;
            gap: 8px;
            border-bottom: 1px solid #e5e7eb;
            padding: 6px 0;
            font-size: 13px;
        }

        .sibas-popup-row b {
            color: #333;
        }

        .sibas-popup-image {
            margin-top: 8px;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 8px;
        }

        .sibas-popup-image img {
            width: 100%;
            max-height: 140px;
            object-fit: cover;
            border-radius: 8px;
        }

        .sibas-popup-actions {
            display: flex;
            gap: 6px;
            margin-top: 10px;
        }

        .sibas-popup-actions .btn {
            font-size: 12px;
            padding: 4px 8px;
            border-radius: 6px;
        }

        .modal-content {
            border-radius: 16px;
            border: none;
            overflow: hidden;
        }

        .modal-header {
            background: linear-gradient(135deg, #0d6efd, #084298);
            color: white;
            border-bottom: none;
        }

        .modal-header .btn-close {
            filter: brightness(0) invert(1);
        }

        .modal-title {
            font-weight: 700;
        }

        .form-control,
        .form-select {
            border-radius: 10px;
        }

        .img-thumbnail {
            border-radius: 12px;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid px-3 mt-3 mb-4">

        <div class="map-page-header shadow-sm">
            <h3>
                <i class="fa-solid fa-map-location-dot me-1"></i>
                Peta Banjir SIBAS WebGIS
            </h3>
            <p>
                Pemetaan titik lokasi kebencanaan, jalur evakuasi, dan zona rawan banjir di Kota Semarang.
            </p>
        </div>

        <!-- Map -->
        <div id="map"></div>

    </div>

    {{-- Modal Form Input Untuk Point --}}
    <div class="modal" tabindex="-1" id="modalInputPoint">
        <div class="modal-dialog modal-lg">
            <div class="modal-content shadow">
                <div class="modal-header">
                    <h5 class="modal-title">Input Titik Lokasi Kebencanaan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form action="{{ route('points.store') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label for="point_name" class="form-label">Nama Lokasi</label>
                            <input type="text" class="form-control" id="point_name" name="name"
                                placeholder="Contoh: Titik Banjir Kaligawe" required>
                        </div>

                        <div class="mb-3">
                            <label for="point_description" class="form-label">Deskripsi</label>
                            <textarea class="form-control" id="point_description" name="description" rows="3"
                                placeholder="Masukkan keterangan lokasi" required></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="kategori_lokasi" class="form-label">Kategori Lokasi</label>
                            <select class="form-select" id="kategori_lokasi" name="kategori_lokasi" required>
                                <option value="">-- Pilih Kategori Lokasi --</option>
                                <option value="Titik Banjir">Titik Banjir</option>
                                <option value="Posko Evakuasi">Posko Evakuasi</option>
                                <option value="Titik Kumpul">Titik Kumpul</option>
                                <option value="Rumah Sakit">Rumah Sakit</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="tingkat_risiko_point" class="form-label">Tingkat Risiko</label>
                            <select class="form-select" id="tingkat_risiko_point" name="tingkat_risiko" required>
                                <option value="">-- Pilih Tingkat Risiko --</option>
                                <option value="Rendah">Rendah</option>
                                <option value="Sedang">Sedang</option>
                                <option value="Tinggi">Tinggi</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="alamat" class="form-label">Alamat / Lokasi</label>
                            <input type="text" class="form-control" id="alamat" name="alamat"
                                placeholder="Contoh: Kelurahan Kaligawe, Kecamatan Gayamsari" required>
                        </div>

                        <div class="mb-3">
                            <label for="geometry_point" class="form-label">Geometry</label>
                            <textarea class="form-control" id="geometry_point" name="geometry_point" rows="3" readonly required></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="image_point" class="form-label">Image</label>
                            <input type="file" class="form-control" id="image_point" name="image"
                                onchange="document.getElementById('preview-image-point').src = window.URL.createObjectURL(this.files[0])">
                        </div>

                        <div class="mb-3">
                            <img src="" alt="" id="preview-image-point" class="img-thumbnail"
                                width="400">
                        </div>
                    </div>

                    <div class="modal-footer px-4 pb-4">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Modal Form Input Untuk Polyline --}}
    <div class="modal" tabindex="-1" id="modalInputPolyline">
        <div class="modal-dialog modal-lg">
            <div class="modal-content shadow">
                <div class="modal-header">
                    <h5 class="modal-title">Input Jalur Evakuasi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form action="{{ route('polylines.store') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label for="polyline_name" class="form-label">Nama Jalur</label>
                            <input type="text" class="form-control" id="polyline_name" name="name"
                                placeholder="Contoh: Jalur Evakuasi Kaligawe - Posko Gayamsari" required>
                        </div>

                        <div class="mb-3">
                            <label for="polyline_description" class="form-label">Deskripsi</label>
                            <textarea class="form-control" id="polyline_description" name="description" rows="3"
                                placeholder="Masukkan keterangan jalur evakuasi" required></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="status_jalur" class="form-label">Status Jalur</label>
                            <select class="form-select" id="status_jalur" name="status_jalur" required>
                                <option value="">-- Pilih Status Jalur --</option>
                                <option value="Aman">Aman</option>
                                <option value="Alternatif">Alternatif</option>
                                <option value="Rawan">Rawan</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="estimasi_waktu" class="form-label">Estimasi Waktu</label>
                            <input type="text" class="form-control" id="estimasi_waktu" name="estimasi_waktu"
                                placeholder="Contoh: 10 menit" required>
                        </div>

                        <div class="mb-3">
                            <label for="geometry_polyline" class="form-label">Geometry</label>
                            <textarea class="form-control" id="geometry_polyline" name="geometry_polyline" rows="3" readonly required></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="image_polyline" class="form-label">Image</label>
                            <input type="file" class="form-control" id="image_polyline" name="image"
                                onchange="document.getElementById('preview-image-polyline').src = window.URL.createObjectURL(this.files[0])">
                        </div>

                        <div class="mb-3">
                            <img src="" alt="" id="preview-image-polyline" class="img-thumbnail"
                                width="400">
                        </div>
                    </div>

                    <div class="modal-footer px-4 pb-4">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Modal Form Input Untuk Polygon --}}
    <div class="modal" tabindex="-1" id="modalInputPolygon">
        <div class="modal-dialog modal-lg">
            <div class="modal-content shadow">
                <div class="modal-header">
                    <h5 class="modal-title">Input Zona Rawan Banjir</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form action="{{ route('polygons.store') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label for="polygon_name" class="form-label">Nama Zona</label>
                            <input type="text" class="form-control" id="polygon_name" name="name"
                                placeholder="Contoh: Zona Rawan Banjir Semarang Utara" required>
                        </div>

                        <div class="mb-3">
                            <label for="polygon_description" class="form-label">Deskripsi</label>
                            <textarea class="form-control" id="polygon_description" name="description" rows="3"
                                placeholder="Masukkan keterangan zona rawan" required></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="jenis_zona" class="form-label">Jenis Zona</label>
                            <select class="form-select" id="jenis_zona" name="jenis_zona" required>
                                <option value="">-- Pilih Jenis Zona --</option>
                                <option value="Zona Banjir">Zona Banjir</option>
                                <option value="Zona Rob">Zona Rob</option>
                                <option value="Wilayah Terdampak">Wilayah Terdampak</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="tingkat_risiko_polygon" class="form-label">Tingkat Risiko</label>
                            <select class="form-select" id="tingkat_risiko_polygon" name="tingkat_risiko" required>
                                <option value="">-- Pilih Tingkat Risiko --</option>
                                <option value="Rendah">Rendah</option>
                                <option value="Sedang">Sedang</option>
                                <option value="Tinggi">Tinggi</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="geometry_polygon" class="form-label">Geometry</label>
                            <textarea class="form-control" id="geometry_polygon" name="geometry_polygon" rows="3" readonly required></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="image_polygon" class="form-label">Image</label>
                            <input type="file" class="form-control" id="image_polygon" name="image"
                                onchange="document.getElementById('preview-image-polygon').src = window.URL.createObjectURL(this.files[0])">
                        </div>

                        <div class="mb-3">
                            <img src="" alt="" id="preview-image-polygon" class="img-thumbnail"
                                width="400">
                        </div>
                    </div>

                    <div class="modal-footer px-4 pb-4">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    {{-- Leaflet Draw JS --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.js"></script>

    {{-- Terraformer JS --}}
    <script src="https://unpkg.com/@terraformer/wkt"></script>

    {{-- JQuery JS --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script>
        var map = L.map('map').setView([-6.9667, 110.4167], 12);

        var osm = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap'
        });

        var esriSatellite = L.tileLayer(
            'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                maxZoom: 19,
                attribution: 'Tiles &copy; Esri'
            }
        );

        var openTopoMap = L.tileLayer(
            'https://{s}.tile.opentopomap.org/{z}/{x}/{y}.png', {
                maxZoom: 17,
                attribution: 'Map data &copy; OpenStreetMap contributors, SRTM | Map style &copy; OpenTopoMap'
            }
        );

        osm.addTo(map);

        L.control.scale({
            position: 'bottomleft',
            metric: true,
            imperial: false
        }).addTo(map);

        var coordinateControl = L.control({
            position: 'bottomleft'
        });

        coordinateControl.onAdd = function(map) {
            var div = L.DomUtil.create('div', 'coordinate-box');
            div.innerHTML = 'Lat: - | Lng: -';
            return div;
        };

        coordinateControl.addTo(map);

        map.on('mousemove', function(e) {
            $('.coordinate-box').html(
                'Lat: ' + e.latlng.lat.toFixed(5) + ' | Lng: ' + e.latlng.lng.toFixed(5)
            );
        });

        var filterControl = L.control({
            position: 'topleft'
        });

        filterControl.onAdd = function(map) {
            var div = L.DomUtil.create('div', 'filter-box');

            div.innerHTML = `
            <h6>
                <i class="fa-solid fa-filter me-1"></i>
                Filter Data SIBAS
            </h6>

            <div class="mb-2">
                <label>Tingkat Risiko</label>
                <select class="form-select form-select-sm" id="filterRisiko">
                    <option value="">Semua Risiko</option>
                    <option value="Rendah">Rendah</option>
                    <option value="Sedang">Sedang</option>
                    <option value="Tinggi">Tinggi</option>
                </select>
            </div>

            <div class="mb-2">
                <label>Kategori Titik</label>
                <select class="form-select form-select-sm" id="filterKategori">
                    <option value="">Semua Kategori</option>
                    <option value="Titik Banjir">Titik Banjir</option>
                    <option value="Posko Evakuasi">Posko Evakuasi</option>
                    <option value="Titik Kumpul">Titik Kumpul</option>
                    <option value="Rumah Sakit">Rumah Sakit</option>
                </select>
            </div>

            <div class="mb-2">
                <label>Status Jalur</label>
                <select class="form-select form-select-sm" id="filterStatus">
                    <option value="">Semua Jalur</option>
                    <option value="Aman">Aman</option>
                    <option value="Alternatif">Alternatif</option>
                    <option value="Rawan">Rawan</option>
                </select>
            </div>

            <div class="mb-2">
                <label>Jenis Zona</label>
                <select class="form-select form-select-sm" id="filterZona">
                    <option value="">Semua Zona</option>
                    <option value="Zona Banjir">Zona Banjir</option>
                    <option value="Zona Rob">Zona Rob</option>
                    <option value="Wilayah Terdampak">Wilayah Terdampak</option>
                </select>
            </div>

            <button type="button" class="btn btn-sm btn-outline-primary w-100" id="resetFilter">
                <i class="fa-solid fa-rotate-left me-1"></i>
                Reset Filter
            </button>
        `;

            L.DomEvent.disableClickPropagation(div);
            L.DomEvent.disableScrollPropagation(div);

            return div;
        };

        filterControl.addTo(map);

        function riskColor(risk) {
            if (risk === 'Tinggi') {
                return '#d73027';
            } else if (risk === 'Sedang') {
                return '#fdae61';
            } else if (risk === 'Rendah') {
                return '#1a9850';
            } else {
                return '#3388ff';
            }
        }

        function routeColor(status) {
            if (status === 'Aman') {
                return '#1a9850';
            } else if (status === 'Alternatif') {
                return '#fdae61';
            } else if (status === 'Rawan') {
                return '#d73027';
            } else {
                return '#3388ff';
            }
        }

        function imageContent(image) {
            if (image === null || image === '' || image === 'null') {
                return "<em>Tidak ada gambar</em>";
            }

            return "<img src='{{ asset('storage/images/') }}/" + image + "' alt='' class='img-thumbnail'>";
        }

        function popupTitlePoint(props) {
            return (props.kategori_lokasi || 'Titik Lokasi Kebencanaan').toUpperCase();
        }

        function popupTitlePolyline(props) {
            if (props.status_jalur) {
                return 'Jalur Evakuasi ' + props.status_jalur;
            }

            return 'Jalur Evakuasi';
        }

        function popupTitlePolygon(props) {
            return (props.jenis_zona || 'Zona Rawan Banjir').toUpperCase();
        }

        function applyFilter() {
            var risiko = $('#filterRisiko').val();
            var kategori = $('#filterKategori').val();
            var status = $('#filterStatus').val();
            var zona = $('#filterZona').val();

            if (dataPoints) {
                points.clearLayers();

                var filteredPoints = {
                    type: 'FeatureCollection',
                    features: dataPoints.features.filter(function(feature) {
                        var props = feature.properties;

                        var matchRisiko = risiko === '' || props.tingkat_risiko === risiko;
                        var matchKategori = kategori === '' || props.kategori_lokasi === kategori;

                        return matchRisiko && matchKategori;
                    })
                };

                points.addData(filteredPoints);
            }

            if (dataPolylines) {
                polylines.clearLayers();

                var filteredPolylines = {
                    type: 'FeatureCollection',
                    features: dataPolylines.features.filter(function(feature) {
                        var props = feature.properties;
                        var matchStatus = status === '' || props.status_jalur === status;

                        return matchStatus;
                    })
                };

                polylines.addData(filteredPolylines);
            }

            if (dataPolygons) {
                polygons.clearLayers();

                var filteredPolygons = {
                    type: 'FeatureCollection',
                    features: dataPolygons.features.filter(function(feature) {
                        var props = feature.properties;

                        var matchRisiko = risiko === '' || props.tingkat_risiko === risiko;
                        var matchZona = zona === '' || props.jenis_zona === zona;

                        return matchRisiko && matchZona;
                    })
                };

                polygons.addData(filteredPolygons);
            }
        }

        $(document).on('change', '#filterRisiko, #filterKategori, #filterStatus, #filterZona', function() {
            applyFilter();
        });

        $(document).on('click', '#resetFilter', function() {
            $('#filterRisiko').val('');
            $('#filterKategori').val('');
            $('#filterStatus').val('');
            $('#filterZona').val('');

            applyFilter();
        });

        var dataPoints = null;
        var dataPolylines = null;
        var dataPolygons = null;

        var drawnItems = new L.FeatureGroup();
        map.addLayer(drawnItems);

        var drawControl = new L.Control.Draw({
            draw: {
                position: 'topleft',
                polyline: true,
                polygon: true,
                rectangle: true,
                circle: false,
                marker: true,
                circlemarker: false
            },
            edit: false
        });

        map.addControl(drawControl);

        map.on('draw:created', function(e) {
            var type = e.layerType,
                layer = e.layer;

            var drawnJSONObject = layer.toGeoJSON();
            var objectGeometry = Terraformer.geojsonToWKT(drawnJSONObject.geometry);

            if (type === 'polyline') {
                $('#geometry_polyline').val(objectGeometry);
                $('#modalInputPolyline').modal('show');

                $('#modalInputPolyline').on('hidden.bs.modal', function() {
                    location.reload();
                });

            } else if (type === 'polygon' || type === 'rectangle') {
                $('#geometry_polygon').val(objectGeometry);
                $('#modalInputPolygon').modal('show');

                $('#modalInputPolygon').on('hidden.bs.modal', function() {
                    location.reload();
                });

            } else if (type === 'marker') {
                $('#geometry_point').val(objectGeometry);
                $('#modalInputPoint').modal('show');

                $('#modalInputPoint').on('hidden.bs.modal', function() {
                    location.reload();
                });

            } else {
                console.log('__undefined__');
            }

            drawnItems.addLayer(layer);
        });

        var points = L.geoJSON(null, {
            pointToLayer: function(feature, latlng) {
                return L.circleMarker(latlng, {
                    radius: 7,
                    fillColor: riskColor(feature.properties.tingkat_risiko),
                    color: '#ffffff',
                    weight: 2,
                    opacity: 1,
                    fillOpacity: 0.85
                });
            },

            onEachFeature: function(feature, layer) {
                var routedelete = "{{ route('points.delete', ':id') }}";
                routedelete = routedelete.replace(':id', feature.properties.id);

                var routeedit = "{{ route('point.edit', ':id') }}";
                routeedit = routeedit.replace(':id', feature.properties.id);

                var popup_content = `
                    <div class="sibas-popup-simple">
                        <div class="sibas-popup-title">
                            ${popupTitlePoint(feature.properties)}
                        </div>

                        <div class="sibas-popup-row">
                            <b>Judul</b>
                            <span>${feature.properties.name ?? '-'}</span>
                        </div>

                        <div class="sibas-popup-row">
                            <b>Risiko</b>
                            <span>${feature.properties.tingkat_risiko ?? '-'}</span>
                        </div>

                        <div class="sibas-popup-row">
                            <b>Alamat</b>
                            <span>${feature.properties.alamat ?? '-'}</span>
                        </div>

                        <div class="sibas-popup-row">
                            <b>Keterangan</b>
                            <span>${feature.properties.description ?? '-'}</span>
                        </div>

                        <div class="sibas-popup-image">
                            ${imageContent(feature.properties.image)}
                        </div>

                        <div class="sibas-popup-actions">
                            <a href="${routeedit}" class="btn btn-sm btn-warning text-white">
                                <i class="fas fa-edit"></i> Edit
                            </a>

                            <form action="${routedelete}" method="post" class="d-inline">
                                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                <input type="hidden" name="_method" value="DELETE">
                                <button class="btn btn-sm btn-danger"
                                    onclick="return confirm('Apakah Anda yakin ingin menghapus point ini?')">
                                    <i class="fa-solid fa-trash"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                `;

                layer.bindPopup(popup_content);
            },
        });

        $.getJSON("{{ route('geojson_points') }}", function(data) {
            dataPoints = data;
            points.addData(data);
            map.addLayer(points);
        });

        var polylines = L.geoJSON(null, {
            style: function(feature) {
                return {
                    color: routeColor(feature.properties.status_jalur),
                    weight: 4,
                    opacity: 0.9
                };
            },

            onEachFeature: function(feature, layer) {
                var routedelete = "{{ route('polylines.delete', ':id') }}";
                routedelete = routedelete.replace(':id', feature.properties.id);

                var routeedit = "{{ route('polyline.edit', ':id') }}";
                routeedit = routeedit.replace(':id', feature.properties.id);

                var popup_content = `
                    <div class="sibas-popup-simple">
                        <div class="sibas-popup-title">
                            ${popupTitlePolyline(feature.properties)}
                        </div>

                        <div class="sibas-popup-row">
                            <b>Judul</b>
                            <span>${feature.properties.name ?? '-'}</span>
                        </div>

                        <div class="sibas-popup-row">
                            <b>Status</b>
                            <span>${feature.properties.status_jalur ?? '-'}</span>
                        </div>

                        <div class="sibas-popup-row">
                            <b>Estimasi</b>
                            <span>${feature.properties.estimasi_waktu ?? '-'}</span>
                        </div>

                        <div class="sibas-popup-row">
                            <b>Keterangan</b>
                            <span>${feature.properties.description ?? '-'}</span>
                        </div>

                        <div class="sibas-popup-image">
                            ${imageContent(feature.properties.image)}
                        </div>

                        <div class="sibas-popup-actions">
                            <a href="${routeedit}" class="btn btn-sm btn-warning text-white">
                                <i class="fas fa-edit"></i> Edit
                            </a>

                            <form action="${routedelete}" method="post" class="d-inline">
                                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                <input type="hidden" name="_method" value="DELETE">
                                <button class="btn btn-sm btn-danger"
                                    onclick="return confirm('Apakah Anda yakin ingin menghapus polyline ini?')">
                                    <i class="fa-solid fa-trash"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                `;

                layer.bindPopup(popup_content);
            },
        });

        $.getJSON("{{ route('geojson_polylines') }}", function(data) {
            dataPolylines = data;
            polylines.addData(data);
            map.addLayer(polylines);
        });

        var polygons = L.geoJSON(null, {
            style: function(feature) {
                return {
                    color: riskColor(feature.properties.tingkat_risiko),
                    fillColor: riskColor(feature.properties.tingkat_risiko),
                    weight: 2,
                    opacity: 1,
                    fillOpacity: 0.35
                };
            },

            onEachFeature: function(feature, layer) {
                var routedelete = "{{ route('polygons.delete', ':id') }}";
                routedelete = routedelete.replace(':id', feature.properties.id);

                var routeedit = "{{ route('polygon.edit', ':id') }}";
                routeedit = routeedit.replace(':id', feature.properties.id);

                var popup_content = `
                    <div class="sibas-popup-simple">
                        <div class="sibas-popup-title">
                            ${popupTitlePolygon(feature.properties)}
                        </div>

                        <div class="sibas-popup-row">
                            <b>Judul</b>
                            <span>${feature.properties.name ?? '-'}</span>
                        </div>

                        <div class="sibas-popup-row">
                            <b>Risiko</b>
                            <span>${feature.properties.tingkat_risiko ?? '-'}</span>
                        </div>

                        <div class="sibas-popup-row">
                            <b>Jenis</b>
                            <span>${feature.properties.jenis_zona ?? '-'}</span>
                        </div>

                        <div class="sibas-popup-row">
                            <b>Keterangan</b>
                            <span>${feature.properties.description ?? '-'}</span>
                        </div>

                        <div class="sibas-popup-image">
                            ${imageContent(feature.properties.image)}
                        </div>

                        <div class="sibas-popup-actions">
                            <a href="${routeedit}" class="btn btn-sm btn-warning text-white">
                                <i class="fas fa-edit"></i> Edit
                            </a>

                            <form action="${routedelete}" method="post" class="d-inline">
                                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                <input type="hidden" name="_method" value="DELETE">
                                <button class="btn btn-sm btn-danger"
                                    onclick="return confirm('Apakah Anda yakin ingin menghapus polygon ini?')">
                                    <i class="fa-solid fa-trash"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                `;

                layer.bindPopup(popup_content);
            },
        });

        $.getJSON("{{ route('geojson_polygons') }}", function(data) {
            dataPolygons = data;
            polygons.addData(data);
            map.addLayer(polygons);
        });

        var baseMaps = {
            "OpenStreetMap": osm,
            "Satelit": esriSatellite,
            "Topografi": openTopoMap,
        };

        var overlayMaps = {
            "Titik Lokasi Kebencanaan": points,
            "Jalur Evakuasi": polylines,
            "Zona Rawan Banjir": polygons,
        };

        var controllayer = L.control.layers(baseMaps, overlayMaps, {
            collapsed: true
        });

        controllayer.addTo(map);

        var legend = L.control({
            position: 'bottomright'
        });

        legend.onAdd = function(map) {
            var div = L.DomUtil.create('div', 'legend');

            div.innerHTML += "<h6><i class='fa-solid fa-layer-group me-1'></i> Legenda SIBAS</h6>";
            div.innerHTML += "<strong>Tingkat Risiko</strong><br>";
            div.innerHTML += "<i style='background:#1a9850'></i> Rendah<br>";
            div.innerHTML += "<i style='background:#fdae61'></i> Sedang<br>";
            div.innerHTML += "<i style='background:#d73027'></i> Tinggi<br>";
            div.innerHTML += "<hr style='margin:8px 0'>";
            div.innerHTML += "<strong>Status Jalur</strong><br>";
            div.innerHTML += "<i style='background:#1a9850'></i> Aman<br>";
            div.innerHTML += "<i style='background:#fdae61'></i> Alternatif<br>";
            div.innerHTML += "<i style='background:#d73027'></i> Rawan<br>";
            div.innerHTML += "<hr style='margin:8px 0'>";
            div.innerHTML += "<strong>Jenis Layer</strong><br>";
            div.innerHTML += "● Titik Lokasi Kebencanaan<br>";
            div.innerHTML += "━ Jalur Evakuasi<br>";
            div.innerHTML += "▰ Zona Rawan Banjir<br>";

            return div;
        };

        legend.addTo(map);
    </script>
@endsection
