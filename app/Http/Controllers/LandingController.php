<?php

namespace App\Http\Controllers;

use App\Models\JenisSampah;
use App\Models\PemilahanSampah;
use App\Models\UlasanKolaborasi;
use App\Models\UlasanMasyarakat;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        // Ambil data ulasan masyarakat dan ulasan kolaborasi
        $ulasanMasyarakat = UlasanMasyarakat::all();
        $ulasanKolaborasi = UlasanKolaborasi::all();

        // Ambil data pemilahan sampah per tahun dan bulan
        $barChartData = PemilahanSampah::selectRaw('EXTRACT(YEAR FROM tanggal) as year, EXTRACT(MONTH FROM tanggal) as month, SUM(jumlah_sampah) as total_sampah')
            ->groupBy('year', 'month')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'asc')
            ->get();

        // Format data untuk digunakan di barchart
        $barChartDataByYear = [];
        foreach ($barChartData as $item) {
            $year = $item->year;
            $month = $item->month - 1; // Adjust for zero-indexed months in JavaScript
            $total = $item->total_sampah;

            if (!isset($barChartDataByYear[$year])) {
                $barChartDataByYear[$year] = array_fill(0, 12, 0); // Initialize months with 0
            }

            $barChartDataByYear[$year][$month] = $total;
        }

        // Ambil data pemilahan sampah per tahun dan jenis sampah
        $data = PemilahanSampah::selectRaw('EXTRACT(YEAR FROM tanggal) as year, jenis_sampah_id, SUM(jumlah_sampah) as total_sampah')
            ->groupBy('year', 'jenis_sampah_id')
            ->orderBy('year', 'desc')
            ->get();

        // Menyusun data per tahun dan jenis sampah
        $donutChartData = [];
        foreach ($data as $item) {
            $donutChartData[$item->year][$item->jenis_sampah_id] = $item->total_sampah;
        }

        // Ambil data jenis sampah untuk label
        $jenisSampah = JenisSampah::pluck('nama', 'id'); // Pastikan nama tabel dan kolom sesuai

        // Kirim data ke view
        return view('landing.index', compact('ulasanMasyarakat', 'ulasanKolaborasi', 'donutChartData', 'barChartDataByYear', 'jenisSampah'));
    }
}
