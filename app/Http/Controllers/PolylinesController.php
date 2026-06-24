<?php

namespace App\Http\Controllers;

use App\Models\polylinesModel;
use Illuminate\Http\Request;

class PolylinesController extends Controller
{
    protected $polylines; // deklarasi property

    public function __construct()
    {
        $this->polylines = new polylinesModel();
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
                'geometry_polyline' => 'required',
                'name' => 'required|string|max:255',
                'description' => 'required|string',
                'status_jalur' => 'required|string|max:255',
                'estimasi_waktu' => 'required|string|max:255',
                'image' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
            ],
            [
                'geometry_polyline.required' => 'Field geometry polyline harus diisi.',
                'name.required' => 'Field name harus diisi.',
                'name.string' => 'Field name harus berupa string.',
                'name.max' => 'Field name tidak boleh lebih dari 255 karakter.',
                'description.string' => 'Field description harus berupa string.',
                'description.required' => 'Field description harus diisi.',
                'status_jalur.string' => 'Field status jalur harus berupa string.',
                'estimasi_waktu.string' => 'Field estimasi waktu harus berupa string.',
                'image.image' => 'File yang diunggah harus berupa gambar.',
                'image.mimes' => 'Format gambar tidak valid. Harus berupa jpeg, png, jpg.',
                'image.max' => 'Ukuran gambar tidak boleh lebih dari 5MB.',
                'status_jalur.required' => 'Field status jalur harus dipilih.',
                'estimasi_waktu.required' => 'Field estimasi waktu harus diisi.',
            ]
        );

        // Cek apakah direktori storage/images sudah ada, jika belum buat direktori tersebut
        if (!is_dir('storage/images')) {
            mkdir('./storage/images', 0777);
        }

        // get the uploaded image and move it to the storage/images directory
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $name_image = time() . "_polyline." . strtolower($image->getClientOriginalExtension());
            $image->move('storage/images', $name_image);
        } else {
            $name_image = null;
        }

        $data = [
            'name' => $request->name,
            'description' => $request->description,
            'status_jalur' => $request->status_jalur,
            'estimasi_waktu' => $request->estimasi_waktu,
            'geom' => $request->geometry_polyline,
            'image' => $name_image,
        ];

        // Simpan data ke database
        if (!$this->polylines->create($data)) {
            return redirect()->route('peta')->with('error', 'Gagal menyimpan data polyline.');
        }

        // Kembali ke halaman peta
        return redirect()->route('peta')->with('success', 'Data polyline berhasil disimpan.');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $data = [
            'title' => 'Edit Polyline',
            'id' => $id,
        ];

        return view('map-edit-polyline', $data);
    }

    public function update(Request $request, string $id)
    {
        // Validasi input
        $request->validate(
            [
                'geometry' => 'required',
                'name' => 'required|string|max:255',
                'description' => 'required|string',
                'status_jalur' => 'required|string|max:255',
                'estimasi_waktu' => 'required|string|max:255',
                'image' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
            ],
            [
                'geometry.required' => 'Field geometry polyline harus diisi.',
                'name.required' => 'Field name harus diisi.',
                'name.string' => 'Field name harus berupa string.',
                'name.max' => 'Field name tidak boleh lebih dari 255 karakter.',
                'description.string' => 'Field description harus berupa string.',
                'description.required' => 'Field description harus diisi.',
                'status_jalur.string' => 'Field status jalur harus berupa string.',
                'estimasi_waktu.string' => 'Field estimasi waktu harus berupa string.',
                'image.image' => 'File yang diunggah harus berupa gambar.',
                'image.mimes' => 'Format gambar tidak valid. Harus berupa jpeg, png, jpg.',
                'image.max' => 'Ukuran gambar tidak boleh lebih dari 5MB.',
                'status_jalur.required' => 'Field status jalur harus dipilih.',
                'estimasi_waktu.required' => 'Field estimasi waktu harus diisi.',
            ]
        );

        // Cek apakah direktori storage/images sudah ada, jika belum buat direktori tersebut
        if (!is_dir('storage/images')) {
            mkdir('./storage/images', 0777);
        }

        $polyline = $this->polylines->find($id);
        $image_old = $polyline->image;

        // get the uploaded image and move it to the storage/images directory
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $name_image = time() . "_polyline." . strtolower($image->getClientOriginalExtension());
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
            'status_jalur' => $request->status_jalur,
            'estimasi_waktu' => $request->estimasi_waktu,
            'geom' => $request->geometry,
            'image' => $name_image,
        ];

        // Simpan update data ke database
        if (!$polyline->update($data)) {
            return redirect()->route('peta')->with('error', 'Gagal memperbarui data polyline.');
        }

        // Kembali ke halaman peta
        return redirect()->route('peta')->with('success', 'Data polyline berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $polyline = $this->polylines->find($id);

        // mencari nama file gambar berdasarkan id polyline
        $image = $polyline->image;

        // hapus file gambar dari storage/images
        if ($image != null) {
            if (file_exists('./storage/images/' . $image)) {
                unlink('./storage/images/' . $image);
            }
        }

        // Hapus data dari database
        if (!$this->polylines->destroy($id)) {
            return redirect()->route('peta')->with('error', 'Gagal menghapus data polyline.');
        }

        // Kembali ke halaman peta
        return redirect()->route('peta')->with('success', 'Data polyline berhasil dihapus.');
    }
}
