<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use Illuminate\Http\Request;

class AnggotaController extends Controller
{
    /**
     * Tampilkan daftar anggota
     */
    public function index()
    {
        $anggotas = Anggota::orderBy('created_at', 'desc')->get();
        return view('anggota.index', compact('anggotas'));
    }

    /**
     * Form tambah anggota
     */
    public function create()
    {
        return view('anggota.create');
    }

    /**
     * Simpan data anggota
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'no_anggota'     => 'required|string|max:50|unique:anggotas,no_anggota',
            'nama'           => 'required|string|max:100',
            'tanggal_lahir'  => 'required|date',
        ]);

        Anggota::create($validated);

        return redirect()
            ->route('anggota.index')
            ->with('success', 'Anggota berhasil ditambahkan');
    }

    /**
     * Form edit anggota
     */
    public function edit(Anggota $anggota)
    {
        return view('anggota.edit', [
            'anggota' => $anggota
        ]);
    }

    /**
     * Update data anggota
     */
    public function update(Request $request, Anggota $anggota)
    {
        $validated = $request->validate([
            'no_anggota'    => 'required|string|max:50|unique:anggotas,no_anggota,' . $anggota->id,
            'nama'          => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
        ]);

        $anggota->update($validated);

        return redirect()
            ->route('anggota.index')
            ->with('success', 'Anggota berhasil diperbarui');
    }



    /**
     * Hapus anggota
     */
    public function destroy(Anggota $anggota)
    {
        $anggota->delete();

        return redirect()
            ->route('anggota.index')
            ->with('success', 'Anggota berhasil dihapus');
    }
}
