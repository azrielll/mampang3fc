<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JadwalRutin;
use Illuminate\Http\Request;

class JadwalRutinController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'hari' => ['required', 'string', 'max:30'],
            'waktu' => ['required', 'string', 'max:30'],
            'lokasi' => ['required', 'string', 'max:255'],
        ]);

        $validated['urutan'] = (int) JadwalRutin::max('urutan') + 1;

        JadwalRutin::create($validated);

        return redirect()
            ->route('admin.jadwal.index')
            ->with('success', 'Jadwal halaman utama berhasil ditambahkan.');
    }

    public function update(Request $request, JadwalRutin $jadwalRutin)
    {
        $validated = $request->validate([
            'hari' => ['required', 'string', 'max:30'],
            'waktu' => ['required', 'string', 'max:30'],
            'lokasi' => ['required', 'string', 'max:255'],
        ]);

        $jadwalRutin->update($validated);

        return redirect()
            ->route('admin.jadwal.index')
            ->with('success', 'Jadwal halaman utama berhasil diperbarui.');
    }

    public function destroy(JadwalRutin $jadwalRutin)
    {
        $jadwalRutin->delete();

        return redirect()
            ->route('admin.jadwal.index')
            ->with('success', 'Jadwal halaman utama berhasil dihapus.');
    }
}
