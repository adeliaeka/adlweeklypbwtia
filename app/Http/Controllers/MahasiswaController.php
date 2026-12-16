<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        return view('mahasiswa', [
            'title' => 'Mahasiswa',
            'data'  => Mahasiswa::all(),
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
        $validated = $request->validate([
            'nama'  => 'required|string|max:255',
            'nim'   => 'required|string|max:20|unique:mahasiswas,nim',
            'prodi' => 'required|string|max:255',
            'email' => 'required|email|unique:mahasiswas,email',
            'nohp'  => 'required|string|max:15',
            'foto'  => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $namaFile = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('fotomahasiswa'), $namaFile);
            $validated['foto'] = $namaFile;
        }

        Mahasiswa::create($validated);

        return redirect()->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil ditambahkan.');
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
        $mahasiswa = Mahasiswa::findOrFail($id);

        $validated = $request->validate([
            'nama'  => 'required|string|max:255',
            'nim'   => 'required|string|max:20|unique:mahasiswas,nim,' . $mahasiswa->id,
            'prodi' => 'required|string|max:255',
            'email' => 'required|email|unique:mahasiswas,email,' . $mahasiswa->id,
            'nohp'  => 'required|string|max:15',
            'foto'  => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            // hapus foto lama
            if ($mahasiswa->foto && file_exists(public_path('fotomahasiswa/' . $mahasiswa->foto))) {
                unlink(public_path('fotomahasiswa/' . $mahasiswa->foto));
            }

            $file = $request->file('foto');
            $namaFile = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('fotomahasiswa'), $namaFile);
            $validated['foto'] = $namaFile;
        }

        $mahasiswa->update($validated);

        return redirect()->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil diubah.');
    }

    public function hapusmahasiswa($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);

        if ($mahasiswa->foto && file_exists(public_path('fotomahasiswa/' . $mahasiswa->foto))) {
            unlink(public_path('fotomahasiswa/' . $mahasiswa->foto));
        }

        $mahasiswa->delete();

        return redirect()->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil dihapus.');
    }
}