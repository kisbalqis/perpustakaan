<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Anggota;
use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    public function index()
    {
        return view('peminjaman.index', [
            'peminjaman' => Peminjaman::with(['anggota', 'buku'])->get(),
            'anggota' => Anggota::all(),
            'buku' => Buku::where('stock', '>', 0)->get()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'anggota_id' => 'required|exists:anggotas,id',
            'buku_id' => 'required|exists:bukus,id',
            'tanggal_pinjam' => 'required|date'
        ]);

        DB::transaction(function () use ($request) {

            // simpan peminjaman
            Peminjaman::create([
                'anggota_id' => $request->anggota_id,
                'buku_id' => $request->buku_id,
                'tanggal_pinjam' => $request->tanggal_pinjam
            ]);

            // kurangi stok buku
            Buku::where('id', $request->buku_id)->decrement('stock');
        });

        return redirect()
            ->route('peminjaman.index')
            ->with('success', 'Peminjaman berhasil ditambahkan');
    }

    public function destroy(Peminjaman $peminjaman)
    {
        DB::transaction(function () use ($peminjaman) {

            // tambah stok buku kembali
            $peminjaman->buku->increment('stock');

            $peminjaman->delete();
        });

        return back()->with('success', 'Data peminjaman berhasil dihapus');
    }

    public function kembalikan(Peminjaman $peminjaman)
    {
        DB::transaction(function () use ($peminjaman) {

            $peminjaman->update([
                'tanggal_kembali' => now()
            ]);

            $peminjaman->buku->increment('stock');
        });

        return back()->with('success', 'Buku berhasil dikembalikan');
    }
}

