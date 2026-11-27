<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RiwayatGol;
use App\Models\Siswa;
use Illuminate\Http\Request;

class RiwayatGolController extends Controller
{
    public function index()
    {
        $riwayat = RiwayatGol::with('siswa')->orderBy('created_at', 'desc')->paginate(15);
        return view('admin.riwayat-gol.index', compact('riwayat'));
    }

    public function create()
    {
        $siswaList = Siswa::where('status', 'aktif')->orderBy('nama')->get();
        return view('admin.riwayat-gol.create', compact('siswaList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'nama_event' => 'required',
            'kategori' => 'nullable',
            'jumlah_gol' => 'required|integer|min:0',
            'tanggal' => 'nullable|date',
        ]);

        RiwayatGol::create($validated);

        return redirect()->route('admin.riwayat-gol.index')->with('success', 'Riwayat gol berhasil ditambahkan.');
    }

    public function edit(RiwayatGol $riwayatGol)
    {
        $siswaList = Siswa::where('status', 'aktif')->orderBy('nama')->get();
        return view('admin.riwayat-gol.edit', compact('riwayatGol', 'siswaList'));
    }

    public function update(Request $request, RiwayatGol $riwayatGol)
    {
        $validated = $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'nama_event' => 'required',
            'kategori' => 'nullable',
            'jumlah_gol' => 'required|integer|min:0',
            'tanggal' => 'nullable|date',
        ]);

        $riwayatGol->update($validated);

        return redirect()->route('admin.riwayat-gol.index')->with('success', 'Riwayat gol berhasil diperbarui.');
    }

    public function destroy(RiwayatGol $riwayatGol)
    {
        $riwayatGol->delete();
        return redirect()->route('admin.riwayat-gol.index')->with('success', 'Riwayat gol berhasil dihapus.');
    }
}