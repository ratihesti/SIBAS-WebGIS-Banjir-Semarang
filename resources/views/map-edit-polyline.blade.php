@extends('layouts.template')

@section('styles')
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <!-- Leaflet Draw CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
        }

        #map {
            height: 90vh;
            width: 100%;
        }
    </style>
@endsection

@section('content')
    <div id="map"></div>

    <!-- Modal Form Edit Polyline -->
    <div class="modal" tabindex="-1" id="modalEdit">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Jalur Evakuasi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form action="{{ route('polyline.update', $id) }}" method="post" enctype="multipart/form-data">
                    @csrf
                    @method('PATCH')

                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Jalur</label>
                            <input type="text" class="form-control" id="name" name="name"
                                placeholder="Contoh: Jalur Evakuasi Kaligawe - Posko Gayamsari">
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Deskripsi</label>
                            <textarea class="form-control" id="description" name="description" rows="3"
                                placeholder="Masukkan keterangan jalur evakuasi"></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="status_jalur" class="form-label">Status Jalur</label>
                            <select class="form-control" id="status_jalur" name="status_jalur">
                                <option value="">-- Pilih Status Jalur --</option>
                                <option value="Aman">Aman</option>
                                <option value="Alternatif">Alternatif</option>
                                <option value="Rawan">Rawan</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="estimasi_waktu" class="form-label">Estimasi Waktu</label>
                            <input type="text" class="form-control" id="estimasi_waktu" name="estimasi_waktu"
                                placeholder="Contoh: 10 menit">
                        </div>

                        <div class="mb-3">
                            <label for="geometry" class="form-label">Geometry</label>
                            <textarea class="form-control" id="geometry" name="geometry" rows="3" readonly></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="image" class="form-label">Image</label>
                            <input class="form-control" type="file" id="image" name="image"
                                onchange="document.getElementById('preview-image').src = window.URL.createObjectURL(this.files[0])">
                        </div>

                        <div class="mb-3">
                            <img src="" alt="" id="preview-image" class="img-thumbnail" width="400">
                        </div>
                    </div>

                    <div class="modal-footer">
                        <a href="{{ route('peta') }}" class="btn btn-secondary">Back</a>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <!-- Leaflet Draw JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.js"></script>

    <!-- Terraformer JS -->
    <script src="https://unpkg.com/@terraformer/wkt"></script>

    <!-- jQuery JS -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script>
        var map = L.map('map').setView([-6.9667, 110.4167], 12);

        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap'
        }).addTo(map);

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

        function setImagePreview(image) {
            if (image === null || image === '' || image === 'null' || image === undefined) {
                $('#preview-image').attr('src', '');
            } else {
                $('#preview-image').attr('src', "{{ asset('storage/images/') }}/" + image);
            }
        }

        function openEditModal(properties, objectGeometry) {
            $('#name').val(properties.name);
            $('#description').val(properties.description);
            $('#status_jalur').val(properties.status_jalur);
            $('#estimasi_waktu').val(properties.estimasi_waktu);
            $('#geometry').val(objectGeometry);
            setImagePreview(properties.image);
            $('#modalEdit').modal('show');
        }

        var drawnItems = new L.FeatureGroup();
        map.addLayer(drawnItems);

        var drawControl = new L.Control.Draw({
            draw: false,
            edit: {
                featureGroup: drawnItems,
                edit: true,
                remove: false
            }
        });

        map.addControl(drawControl);

        map.on('draw:edited', function(e) {
            var layers = e.layers;

            layers.eachLayer(function(layer) {
                var drawnJSONObject = layer.toGeoJSON();
                var objectGeometry = Terraformer.geojsonToWKT(drawnJSONObject.geometry);

                var properties = layer.feature.properties;

                $('#geometry').val(objectGeometry);
                openEditModal(properties, objectGeometry);
            });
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
                drawnItems.addLayer(layer);

                layer.on({
                    click: function(e) {
                        var currentGeoJSON = layer.toGeoJSON();
                        var currentGeometry = Terraformer.geojsonToWKT(currentGeoJSON.geometry);

                        openEditModal(feature.properties, currentGeometry);
                    },
                });
            },
        });

        $.getJSON("{{ route('geojson_polyline', $id) }}", function(data) {
            polylines.addData(data);
            map.addLayer(polylines);

            if (polylines.getBounds().isValid()) {
                map.fitBounds(polylines.getBounds(), {
                    maxZoom: 16
                });
            }
        });
    </script>
@endsection
