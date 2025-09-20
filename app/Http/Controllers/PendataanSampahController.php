<?php

namespace App\Http\Controllers;

use App\Models\PendataanSampah;
use App\Models\JenisSampah;
use Illuminate\Http\Request;

class PendataanSampahController extends Controller
{
    // Menampilkan daftar pendataan sampah
    public function index()
    {
        $pendataanSampah = PendataanSampah::all(); // Ambil semua data pendataan sampah
        $jenisSampah = JenisSampah::all(); // Ambil data jenis sampah untuk dropdown

        return view('pendataan-sampah.index', compact('pendataanSampah', 'jenisSampah'));
    }

    // Menyimpan data pendataan sampah
    public function store(Request $request)
    {
        // Validasi data
        $request->validate([
            'jenis_sampah_id' => 'required|exists:jenis_sampah,id',
            'kategori' => 'required|array',
            'jumlah_sampah' => 'required|numeric',
        ]);

        // Simpan data pendataan sampah
        $pendataanSampah = new PendataanSampah();
        $pendataanSampah->jenis_sampah_id = $request->jenis_sampah_id;
        $pendataanSampah->kategori = implode(',', $request->kategori); // Menyimpan kategori sebagai string
        $pendataanSampah->jumlah_sampah = $request->jumlah_sampah;
        $pendataanSampah->save();

        return redirect()->route('pendataan-sampah.index')->with('success', 'Data berhasil disimpan!');
    }

    // Memperbarui data pendataan sampah
    public function update(Request $request, $id)
    {
        // Validasi data
        $request->validate([
            'jenis_sampah_id' => 'required|exists:jenis_sampah,id',
            'kategori' => 'required|array',
            'jumlah_sampah' => 'required|numeric',
        ]);

        // Mencari data pendataan sampah berdasarkan ID
        $pendataanSampah = PendataanSampah::findOrFail($id);
        $pendataanSampah->jenis_sampah_id = $request->jenis_sampah_id;
        $pendataanSampah->kategori = implode(',', $request->kategori); // Menyimpan kategori sebagai string
        $pendataanSampah->jumlah_sampah = $request->jumlah_sampah;
        $pendataanSampah->save();

        return redirect()->route('pendataan-sampah.index')->with('success', 'Data berhasil diperbarui!');
    }

    // Menghapus data pendataan sampah
    public function destroy($id)
    {
        // Mencari dan menghapus data pendataan sampah
        $pendataanSampah = PendataanSampah::findOrFail($id);
        $pendataanSampah->delete();

        return redirect()->route('pendataan-sampah.index')->with('success', 'Data berhasil dihapus!');
    }
}
