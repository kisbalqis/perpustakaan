<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Peminjaman;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Total anggota
        $totalAnggota = Anggota::count();

        // Total buku
        $totalBuku = Buku::count();

        // Peminjaman aktif (belum kembali)
        $peminjamanAktif = Peminjaman::whereNull('tanggal_kembali')->count();

        // Rekap peminjaman per minggu (Minggu ini)
        $rekapMingguan = [];
        for ($i = 0; $i < 4; $i++) {
            $startOfWeek = Carbon::now()->startOfWeek()->subWeeks(3 - $i);
            $endOfWeek = $startOfWeek->copy()->endOfWeek();

            $rekapMingguan[] = Peminjaman::whereBetween('tanggal_pinjam', [$startOfWeek, $endOfWeek])->count();
        }

        return view('dashboard', compact(
            'totalAnggota',
            'totalBuku',
            'peminjamanAktif',
            'rekapMingguan'
        ));
    }
}
