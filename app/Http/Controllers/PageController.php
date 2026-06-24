<?php

namespace App\Http\Controllers;

use App\Models\pointsModel;
use App\Models\polygonsModel;
use App\Models\polylinesModel;
use App\Models\User;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function __construct()
    {
        $this->points = new pointsModel();
        $this->polylines = new polylinesModel();
        $this->polygons = new polygonsModel();
        $this->users = new User();
    }

    public function landingpage()
    {
        $data = [
            'title' => 'Beranda SIBAS',

            // Statistik utama
            'points_count' => $this->points->count(),
            'polylines_count' => $this->polylines->count(),
            'polygons_count' => $this->polygons->count(),
            'users_count' => $this->users->count(),

            // Statistik titik lokasi kebencanaan
            'titik_banjir_count' => $this->points->where('kategori_lokasi', 'Titik Banjir')->count(),
            'posko_evakuasi_count' => $this->points->where('kategori_lokasi', 'Posko Evakuasi')->count(),
            'titik_kumpul_count' => $this->points->where('kategori_lokasi', 'Titik Kumpul')->count(),
            'rumah_sakit_count' => $this->points->where('kategori_lokasi', 'Rumah Sakit')->count(),

            // Statistik risiko
            'risiko_tinggi_point_count' => $this->points->where('tingkat_risiko', 'Tinggi')->count(),
            'risiko_tinggi_polygon_count' => $this->polygons->where('tingkat_risiko', 'Tinggi')->count(),

            // Statistik jalur evakuasi
            'jalur_aman_count' => $this->polylines->where('status_jalur', 'Aman')->count(),
            'jalur_alternatif_count' => $this->polylines->where('status_jalur', 'Alternatif')->count(),
            'jalur_rawan_count' => $this->polylines->where('status_jalur', 'Rawan')->count(),

            // Statistik zona
            'zona_banjir_count' => $this->polygons->where('jenis_zona', 'Zona Banjir')->count(),
            'zona_rob_count' => $this->polygons->where('jenis_zona', 'Zona Rob')->count(),
            'wilayah_terdampak_count' => $this->polygons->where('jenis_zona', 'Wilayah Terdampak')->count(),
        ];

        return view('home', $data);
    }

    public function peta()
    {
        $data = [
            'title' => 'Peta SIBAS',
        ];

        return view('map', $data);
    }

    public function table()
    {
        $data = [
            'title' => 'Tabel Data SIBAS',
            'points' => $this->points->all(),
            'polylines' => $this->polylines->all(),
            'polygons' => $this->polygons->all(),
        ];

        return view('table', $data);
    }
}
