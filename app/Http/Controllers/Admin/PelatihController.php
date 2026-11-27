<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KelompokUsia;
use App\Models\Pelatih;
use App\Models\User;
use Illuminate\Http\Request;

class PelatihController extends Controller
{
    public function index()
    {
        $pelatih = Pelatih::with(['user', 'kelompokUsia'])->get();
        return view('admin.pelatih.index', compact('pelatih'));
    }

    public function create()
    {
        $kelompokList = KelompokUsia::all();
        return view('admin.pelatih.create', compact('kelompokList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'kelompok_usia_id' => 'required|exists:kelompok_usia,id',
            'posisi' => 'required',
            'lisensi' => 'nullable',
            'tahun_mulai' => 'nullable|integer',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']),
            'role' => 'pelatih',
            'is_active' => true,
        ]);

        Pelatih::create([
            'user_id' => $user->id,
            'kelompok_usia_id' => $validated['kelompok_usia_id'],
            'posisi' => $validated['posisi'],
            'lisensi' => $validated['lisensi'],
            'tahun_mulai' => $validated['tahun_mulai'],
        ]);

        return redirect()->route('admin.pelatih.index')->with('success', 'Data pelatih berhasil ditambahkan.');
    }

    public function show(Pelatih $pelatih)
    {
        $pelatih->load(['user', 'kelompokUsia', 'penilaian']);
        return view('admin.pelatih.show', compact('pelatih'));
    }

    public function edit(Pelatih $pelatih)
    {
        $pelatih->load('user');
        $kelompokList = KelompokUsia::all();
        return view('admin.pelatih.edit', compact('pelatih', 'kelompokList'));
    }

    public function update(Request $request, Pelatih $pelatih)
    {
        $validated = $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $pelatih->user_id,
            'kelompok_usia_id' => 'required|exists:kelompok_usia,id',
            'posisi' => 'required',
            'lisensi' => 'nullable',
            'tahun_mulai' => 'nullable|integer',
            'is_active' => 'required|boolean',
        ]);

        $pelatih->user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'is_active' => $validated['is_active'],
        ]);

        $pelatih->update([
            'kelompok_usia_id' => $validated['kelompok_usia_id'],
            'posisi' => $validated['posisi'],
            'lisensi' => $validated['lisensi'],
            'tahun_mulai' => $validated['tahun_mulai'],
        ]);

        return redirect()->route('admin.pelatih.index')->with('success', 'Data pelatih berhasil diperbarui.');
    }

    public function destroy(Pelatih $pelatih)
    {
        $pelatih->user->delete();
        return redirect()->route('admin.pelatih.index')->with('success', 'Data pelatih berhasil dihapus.');
    }
}