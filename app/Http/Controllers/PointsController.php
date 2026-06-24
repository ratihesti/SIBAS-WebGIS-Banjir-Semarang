<?php

namespace App\Http\Controllers;

use App\Models\pointsModel;
use Illuminate\Http\Request;

class PointsController extends Controller
{
    protected $points; // deklarasi property

    public function __construct()
    {
        $this->points = new pointsModel();
    }

    public function index()
    {
        //
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        // Validasi input
        $request->validate(
            [
                'geometry_point' => 'required',
                'name' => 'required|string|max:255',
                'description' => 'required|string',
                'kategori_lokasi' => 'required|string|max:255',
                'tingkat_risiko' => 'required|string|max:255',
                'alamat' => 'required|string|max:255',
                'image' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
            ],
            [
                'geometry_point.required' => 'Field geometry point harus diisi.',
                'name.required' => 'Field name harus diisi.',
                'name.string' => 'Field name harus berupa string.',
                'name.max' => 'Field name tidak boleh lebih dari 255 karakter.',
                'description.string' => 'Field description harus berupa string.',
                'description.required' => 'Field description harus diisi.',
                'kategori_lokasi.string' => 'Field kategori lokasi harus berupa string.',
                'tingkat_risiko.string' => 'Field tingkat risiko harus berupa string.',
                'alamat.string' => 'Field alamat harus berupa string.',
                'image.image' => 'File yang diunggah harus berupa gambar.',
                'image.mimes' => 'Format gambar tidak valid. Harus berupa jpeg, png, jpg.',
                'image.max' => 'Ukuran gambar tidak boleh lebih dari 5MB.',
                'kategori_lokasi.required' => 'Field kategori lokasi harus dipilih.',
                'tingkat_risiko.required' => 'Field tingkat risiko harus dipilih.',
                'alamat.required' => 'Field alamat harus diisi.',
            ]
        );

        // Cek apakah direktori storage/images sudah ada, jika belum buat direktori tersebut
        if (!is_dir('storage/images')) {
            mkdir('./storage/images', 0777);
        }

        // get the uploaded image and move it to the storage/images directory
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $name_image = time() . "_point." . strtolower($image->getClientOriginalExtension());
            $image->move('storage/images', $name_image);
        } else {
            $name_image = null;
        }

        $data = [
            'name' => $request->name,
            'description' => $request->description,
            'kategori_lokasi' => $request->kategori_lokasi,
            'tingkat_risiko' => $request->tingkat_risiko,
            'alamat' => $request->alamat,
            'geom' => $request->geometry_point,
            'image' => $name_image,
        ];

        // Simpan data ke database
        if (!$this->points->create($data)) {
            return redirect()->route('peta')->with('error', 'Gagal menyimpan data point.');
        }

        // Kembali ke halaman peta
        return redirect()->route('peta')->with('success', 'Data point berhasil disimpan.');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $data = [
            'title' => 'Edit Point',
            'id' => $id,
        ];

        return view('map-edit-point', $data);
    }

    public function update(Request $request, string $id)
    {
        // Validasi input
        $request->validate(
            [
                'geometry' => 'required',
                'name' => 'required|string|max:255',
                'description' => 'required|string',
                'kategori_lokasi' => 'required|string|max:255',
                'tingkat_risiko' => 'required|string|max:255',
                'alamat' => 'required|string|max:255',
                'image' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
            ],
            [
                'geometry.required' => 'Field geometry point harus diisi.',
                'name.required' => 'Field name harus diisi.',
                'name.string' => 'Field name harus berupa string.',
                'name.max' => 'Field name tidak boleh lebih dari 255 karakter.',
                'description.string' => 'Field description harus berupa string.',
                'description.required' => 'Field description harus diisi.',
                'kategori_lokasi.string' => 'Field kategori lokasi harus berupa string.',
                'tingkat_risiko.string' => 'Field tingkat risiko harus berupa string.',
                'alamat.string' => 'Field alamat harus berupa string.',
                'image.image' => 'File yang diunggah harus berupa gambar.',
                'image.mimes' => 'Format gambar tidak valid. Harus berupa jpeg, png, jpg.',
                'image.max' => 'Ukuran gambar tidak boleh lebih dari 5MB.',
                'kategori_lokasi.required' => 'Field kategori lokasi harus dipilih.',
                'tingkat_risiko.required' => 'Field tingkat risiko harus dipilih.',
                'alamat.required' => 'Field alamat harus diisi.',
            ]
        );

        // Cek apakah direktori storage/images sudah ada, jika belum buat direktori tersebut
        if (!is_dir('storage/images')) {
            mkdir('./storage/images', 0777);
        }

        $point = $this->points->find($id);
        $image_old = $point->image;

        // get the uploaded image and move it to the storage/images directory
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $name_image = time() . "_point." . strtolower($image->getClientOriginalExtension());
            $image->move('storage/images', $name_image);

            // hapus file gambar lama jika ada
            if ($image_old != null) {
                if (file_exists('./storage/images/' . $image_old)) {
                    unlink('./storage/images/' . $image_old);
                }
            }
        } else {
            $name_image = $image_old;
        }

        $data = [
            'name' => $request->name,
            'description' => $request->description,
            'kategori_lokasi' => $request->kategori_lokasi,
            'tingkat_risiko' => $request->tingkat_risiko,
            'alamat' => $request->alamat,
            'geom' => $request->geometry,
            'image' => $name_image,
        ];

        // Simpan update data ke database
        if (!$point->update($data)) {
            return redirect()->route('peta')->with('error', 'Gagal memperbarui data point.');
        }

        // Kembali ke halaman peta
        return redirect()->route('peta')->with('success', 'Data point berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $point = $this->points->find($id);

        // mencari nama file gambar berdasarkan id point
        $image = $point->image;

        // hapus file gambar dari storage/images
        if ($image != null) {
            if (file_exists('./storage/images/' . $image)) {
                unlink('./storage/images/' . $image);
            }
        }

        // Hapus data dari database
        if (!$this->points->destroy($id)) {
            return redirect()->route('peta')->with('error', 'Gagal menghapus data point.');
        }

        // Kembali ke halaman peta
        return redirect()->route('peta')->with('success', 'Data point berhasil dihapus.');
    }
}
