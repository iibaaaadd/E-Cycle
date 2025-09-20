<?php

namespace App\Http\Controllers;

use App\Models\JenisSampah;
use Illuminate\Http\Request;

class JenisSampahController extends Controller
{
    public function index()
    {
        $jenis_sampah = JenisSampah::all();
        return view('master/jenis-sampah.index', compact('jenis_sampah'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
        ]);

        JenisSampah::create($request->all());
        return redirect()->route('jenis_sampah.index')->with('success', 'Jenis Sampah berhasil ditambahkan.');
    }

    public function update(Request $request, JenisSampah $jenis_sampah)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
        ]);

        $jenis_sampah->update($request->all());
        return redirect()->route('jenis_sampah.index')->with('success', 'Jenis Sampah berhasil diperbarui.');
    }

    public function destroy(JenisSampah $jenis_sampah)
    {
        $jenis_sampah->delete();
        return redirect()->route('jenis_sampah.index')->with('success', 'Jenis Sampah berhasil dihapus.');
    }
}
