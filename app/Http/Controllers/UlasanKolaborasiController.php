<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UlasanKolaborasi;

class UlasanKolaborasiController extends Controller
{
    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'asal' => 'required|string',
            'rating' => 'required|numeric|min:0|max:5',
            'ulasan' => 'required|string',
            'kritik_saran' => 'nullable|string',
            'nilai_kolab' => 'required|numeric|min:1|max:10',
            'nilai_interak' => 'required|numeric|min:1|max:10',
            'nilai_acara' => 'required|numeric|min:1|max:10',
        ]);

        // Simpan data ulasan
        UlasanKolaborasi::create($validated);

        return redirect()->back()->with('success', 'Ulasan berhasil disimpan!');
    }
}
