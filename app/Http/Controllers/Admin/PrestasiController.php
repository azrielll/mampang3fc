<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Prestasi;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PrestasiController extends Controller
{
    public function index(Request $request)
    {
        $prestasi = Prestasi::with(['siswa', 'creator'])
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_prestasi', 'like', "%{$search}%")
                      ->orWhere('penyelenggara', 'like', "%{$search}%")
                      ->orWhereHas('siswa', fn($sq) => $sq->where('nama', 'like', "%{$search}%"));
                });
            })
            ->when($request->tingkat, fn($query, $tingkat) => $query->where('tingkat', $tingkat))
            ->orderBy('tanggal', 'desc')
            ->paginate(15);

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
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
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
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            if ($prestasi->foto) {
                Storage::disk('public')->delete($prestasi->foto);
            }
            $validated['foto'] = $request->file('foto')->store('prestasi', 'public');
        }

        $prestasi->update($validated);

        return redirect()->route('admin.prestasi.index')->with('success', 'Prestasi berhasil diperbarui.');
    }

    public function destroy(Prestasi $prestasi)
    {
        if ($prestasi->foto) {
            Storage::disk('public')->delete($prestasi->foto);
        }
        $prestasi->delete();
        return redirect()->route('admin.prestasi.index')->with('success', 'Prestasi berhasil dihapus.');
    }
}