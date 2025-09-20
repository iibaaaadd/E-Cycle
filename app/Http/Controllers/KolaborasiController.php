<?php

namespace App\Http\Controllers;

use App\Models\Kolaborasi;
use Illuminate\Http\Request;

class KolaborasiController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'nama_kolaborator' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'nama_acara' => 'required|string|max:255',
        ]);

        Kolaborasi::create($request->all());
        return redirect()->back()->with('success', 'Pendaftaran kolaborasi berhasil!');
    }

    public function index()
    {
        $pendingCount = Kolaborasi::where('status', 'pending')->count();
        $rejectedCount = Kolaborasi::where('status', 'rejected')->count();
        $acceptedCount = Kolaborasi::where('status', 'accepted')->count();

        $totalCount = Kolaborasi::count();

        $kolaborasi = Kolaborasi::all();

        return view('kolaborasi.index', compact('kolaborasi', 'pendingCount', 'rejectedCount', 'acceptedCount', 'totalCount'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,accepted,rejected',
        ]);

        $kolaborasi = Kolaborasi::findOrFail($id);
        $kolaborasi->update($request->only('status'));

        return redirect()->route('kolaborasi.index')->with('success', 'Status kolaborasi diperbarui!');
    }


    public function destroy($id)
    {
        $kolaborasi = Kolaborasi::findOrFail($id);
        $kolaborasi->delete();

        return redirect()->route('kolaborasi.index')->with('success', 'Data kolaborasi berhasil dihapus!');
    }
}
