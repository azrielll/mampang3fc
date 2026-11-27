<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Prestasi;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\Request;

class PrestasiController extends Controller
{
    public function index()
    {
        $prestasi = Prestasi::with(['siswa', 'creator'])->orderBy('tanggal', 'desc')->paginate(15);
        return view('admin.prestasi.index', compact('prestasi'));
    }

    public function create()
    {
        $siswaList = Siswa::where('status', 'aktif')->get();
        return view('admin.prestasi.create', compact('siswaList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'siswa_id' => 'nullable|exists:siswa,id',
            'nama_prestasi' => 'required',
            'tingkat' => 'required|in:sekolah,kecamatan,kota,provinsi,nasional,internasional',
            'tanggal' => 'required|date',
            'penyelenggara' => 'nullable',
            'keterangan' => 'nullable',
            'foto' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('prestasi', 'public');
        }

        $validated['created_by'] = auth()->id();

        Prestasi::create($validated);

        return redirect()->route('admin.prestasi.index')->with('success', 'Prestasi berhasil ditambahkan.');
    }

    public function show(Prestasi $prestasi)
    {
        $prestasi->load(['siswa', 'creator']);
        return view('admin.prestasi.show', compact('prestasi'));
    }

    public function edit(Prestasi $prestasi)
    {
        $siswaList = Siswa::where('status', 'aktif')->get();
        return view('admin.prestasi.edit', compact('prestasi', 'siswaList'));
    }

    public function update(Request $request, Prestasi $prestasi)
    {
        $validated = $request->validate([
            'siswa_id' => 'nullable|exists:siswa,id',
            'nama_prestasi' => 'required',
            'tingkat' => 'required|in:sekolah,kecamatan,kota,provinsi,nasional,internasional',
            'tanggal' => 'required|date',
            'penyelenggara' => 'nullable',
            'keterangan' => 'nullable',
            'foto' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('prestasi', 'public');
        }

        $prestasi->update($validated);

        return redirect()->route('admin.prestasi.index')->with('success', 'Prestasi berhasil diperbarui.');
    }

    public function destroy(Prestasi $prestasi)
    {
        $prestasi->delete();
        return redirect()->route('admin.prestasi.index')->with('success', 'Prestasi berhasil dihapus.');
    }
}