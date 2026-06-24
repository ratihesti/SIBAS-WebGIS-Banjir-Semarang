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

    <!-- Modal Form Edit Point -->
    <div class="modal" tabindex="-1" id="modalEdit">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Titik Lokasi Kebencanaan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form action="{{ route('point.update', $id) }}" method="post" enctype="multipart/form-data">
                    @csrf
                    @method('PATCH')

                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Lokasi</label>
                            <input type="text" class="form-control" id="name" name="name"
                                placeholder="Contoh: Titik Banjir Kaligawe">
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Deskripsi</label>
                            <textarea class="form-control" id="description" name="description" rows="3"
                                placeholder="Masukkan keterangan lokasi"></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="kategori_lokasi" class="form-label">Kategori Lokasi</label>
                            <select class="form-control" id="kategori_lokasi" name="kategori_lokasi">
                                <option value="">-- Pilih Kategori Lokasi --</option>
                                <option value="Titik Banjir">Titik Banjir</option>
                                <option value="Posko Evakuasi">Posko Evakuasi</option>
                                <option value="Titik Kumpul">Titik Kumpul</option>
                                <option value="Rumah Sakit">Rumah Sakit</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="tingkat_risiko" class="form-label">Tingkat Risiko</label>
                            <select class="form-control" id="tingkat_risiko" name="tingkat_risiko">
                                <option value="">-- Pilih Tingkat Risiko --</option>
                                <option value="Rendah">Rendah</option>
                                <option value="Sedang">Sedang</option>
                                <option value="Tinggi">Tinggi</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="alamat" class="form-label">Alamat / Lokasi</label>
                            <input type="text" class="form-control" id="alamat" name="alamat"
                                placeholder="Contoh: Kelurahan Kaligawe, Kecamatan Gayamsari">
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
            $('#kategori_lokasi').val(properties.kategori_lokasi);
            $('#tingkat_risiko').val(properties.tingkat_risiko);
            $('#alamat').val(properties.alamat);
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

        var points = L.geoJSON(null, {
            pointToLayer: function(feature, latlng) {
                return L.marker(latlng);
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

        $.getJSON("{{ route('geojson_point', $id) }}", function(data) {
            points.addData(data);
            map.addLayer(points);

            if (points.getBounds().isValid()) {
                map.fitBounds(points.getBounds(), {
                    maxZoom: 16
                });
            }
        });
    </script>
@endsection
