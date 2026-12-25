<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class MahasiswaController extends Controller
{
    public function index()
    {
        $search = request('search');

        $data = Mahasiswa::when($search, function ($query, $search) {
            $query->where('nim', 'like', "%{$search}%")
                  ->orWhere('nama', 'like', "%{$search}%");
        })->latest()->paginate(5)->withQueryString();

        return view('mahasiswa', [
            'title' => 'Mahasiswa',
            'data'  => $data,
        ]);
    }

    public function tambahmahasiswa()
    {
        return view('tambahmahasiswa', [
            'title' => 'Tambah Mahasiswa',
        ]);
    }

    public function insertmahasiswa(Request $request)
    {
        $input = $request->except(['_token', 'foto']);

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $namaFile = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $namaFile);
            $input['foto'] = $namaFile;
        }

        Mahasiswa::create($input);

        return redirect()->route('mahasiswa.index')
            ->with('success', 'Data Berhasil Ditambahkan!');
    }

    // menampilkan form edit
    public function getMahasiswa($id)
    {
        return view('tampilmahasiswa', [
            'title' => 'Edit Mahasiswa',
            'data'  => Mahasiswa::findOrFail($id),
        ]);
    }

    // menyimpan hasil edit
    public function updatemahasiswa(Request $request, $id)
    {
        $data = Mahasiswa::findOrFail($id);
        $input = $request->except(['_token', '_method', 'foto']);

        if ($request->hasFile('foto')) {
            if ($data->foto && File::exists(public_path('images/' . $data->foto))) {
                File::delete(public_path('images/' . $data->foto));
            }

            $file = $request->file('foto');
            $namaFile = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $namaFile);
            $input['foto'] = $namaFile;
        }

        $data->update($input);

        return redirect()->route('mahasiswa.index')
            ->with('success', 'Data Berhasil Diubah!');
    }

    public function hapusmahasiswa($id)
    {
        $data = Mahasiswa::findOrFail($id);

        if ($data->foto && File::exists(public_path('images/' . $data->foto))) {
            File::delete(public_path('images/' . $data->foto));
        }

        $data->delete();

        return redirect()->route('mahasiswa.index')
            ->with('success', 'Data Berhasil Dihapus!');
    }
}