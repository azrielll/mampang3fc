<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pertandingan;
use App\Models\User;
use Illuminate\Http\Request;

class PertandinganController extends Controller
{
    public function index()
    {
        $pertandingan = Pertandingan::orderBy('tanggal', 'desc')->paginate(15);
        return view('admin.pertandingan.index', compact('pertandingan'));
    }

    public function create()
    {
        return view('admin.pertandingan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'waktu' => 'required',
            'lawan' => 'required',
            'lokasi' => 'required',
            'jenis' => 'required|in:friendly,liga,turnamen',
            'status' => 'required|in:terjadwal,berlangsung,selesai,dibatalkan',
            'skor_mampang3' => 'nullable|integer',
            'skor_lawan' => 'nullable|integer',
            'hasil' => 'nullable|in:menang,kalah,seri',
            'keterangan' => 'nullable',
        ]);

        $validated['created_by'] = auth()->id();

        Pertandingan::create($validated);

        return redirect()->route('admin.pertandingan.index')->with('success', 'Pertandingan berhasil ditambahkan.');
    }

    public function show(Pertandingan $pertandingan)
    {
        return view('admin.pertandingan.show', compact('pertandingan'));
    }

    public function edit(Pertandingan $pertandingan)
    {
        return view('admin.pertandingan.edit', compact('pertandingan'));
    }

    public function update(Request $request, Pertandingan $pertandingan)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'waktu' => 'required',
            'lawan' => 'required',
            'lokasi' => 'required',
            'jenis' => 'required|in:friendly,liga,turnamen',
            'status' => 'required|in:terjadwal,berlangsung,selesai,dibatalkan',
            'skor_mampang3' => 'nullable|integer',
            'skor_lawan' => 'nullable|integer',
            'hasil' => 'nullable|in:menang,kalah,seri',
            'keterangan' => 'nullable',
        ]);

        $pertandingan->update($validated);

        return redirect()->route('admin.pertandingan.index')->with('success', 'Pertandingan berhasil diperbarui.');
    }

    public function destroy(Pertandingan $pertandingan)
    {
        $pertandingan->delete();
        return redirect()->route('admin.pertandingan.index')->with('success', 'Pertandingan berhasil dihapus.');
    }
}