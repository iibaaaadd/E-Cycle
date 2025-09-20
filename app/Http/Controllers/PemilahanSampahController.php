<?php

namespace App\Http\Controllers;

use App\Models\PemilahanSampah;
use App\Models\JenisSampah;
use Illuminate\Http\Request;

class PemilahanSampahController extends Controller
{
    public function index()
    {
        $pemilahanSampah = PemilahanSampah::all();
        $jenisSampah = JenisSampah::all();

        return view('pemilahan-sampah.index', compact('pemilahanSampah', 'jenisSampah'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'jenis_sampah_id' => 'required|exists:jenis_sampah,id',
            'kategori' => 'required|array',
            'jumlah_sampah' => 'required|numeric',
            'tanggal' => 'required|date',
        ]);

        $pemilahanSampah = new PemilahanSampah();
        $pemilahanSampah->jenis_sampah_id = $request->jenis_sampah_id;
        $pemilahanSampah->kategori = implode(',', $request->kategori);
        $pemilahanSampah->jumlah_sampah = $request->jumlah_sampah;
        $pemilahanSampah->tanggal = $request->tanggal;
        $pemilahanSampah->save();

        return redirect()->route('pemilahan-sampah.index')->with('success', 'Data pemilahan sampah berhasil disimpan!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'jenis_sampah_id' => 'required|exists:jenis_sampah,id',
            'kategori' => 'required|array',
            'jumlah_sampah' => 'required|numeric',
            'tanggal' => 'required|date',
        ]);

        $pemilahanSampah = PemilahanSampah::findOrFail($id);
        $pemilahanSampah->jenis_sampah_id = $request->jenis_sampah_id;
        $pemilahanSampah->kategori = implode(',', $request->kategori);
        $pemilahanSampah->jumlah_sampah = $request->jumlah_sampah;
        $pemilahanSampah->tanggal = $request->tanggal;
        $pemilahanSampah->save();

        return redirect()->route('pemilahan-sampah.index')->with('success', 'Data pemilahan sampah berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $pemilahanSampah = PemilahanSampah::findOrFail($id);
        $pemilahanSampah->delete();

        return redirect()->route('pemilahan-sampah.index')->with('success', 'Data pemilahan sampah berhasil dihapus!');
    }
}
