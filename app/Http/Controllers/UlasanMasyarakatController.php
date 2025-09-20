<?php

namespace App\Http\Controllers;

use App\Models\UlasanMasyarakat;
use Illuminate\Http\Request;

class UlasanMasyarakatController extends Controller
{
    // Tambahkan ulasan baru
    public function store(Request $request)
    {
        $request->validate([
            'asal' => 'required|string|max:255',
            'rating' => 'required|integer|min:1|max:5',
            'ulasan' => 'required|string',
        ]);

        $ulasan = UlasanMasyarakat::create([
            'asal' => $request->asal,
            'rating' => $request->rating,
            'ulasan' => $request->ulasan,
        ]);

        return redirect()->back()->with('success', 'Ulasan berhasil dikirim!');
    }
}
