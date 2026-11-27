<?php

namespace App\Http\Controllers\Pelatih;

use App\Http\Controllers\Controller;
use App\Models\Penilaian;
use App\Models\Pelatih;
use App\Models\Siswa;
use Illuminate\Http\Request;

class PenilaianController extends Controller
{
    public function index()
    {
        $pelatih = auth()->user()->pelatih;
        $penilaian = Penilaian::where('pelatih_id', $pelatih->id)
            ->with(['siswa', 'pelatih.user'])
            ->orderBy('tanggal', 'desc')
            ->paginate(15);
        return view('pelatih.penilaian.index', compact('penilaian'));
    }

    public function create()
    {
        $pelatih = auth()->user()->pelatih;
        $siswaList = Siswa::where('kelompok_usia_id', $pelatih->kelompok_usia_id)
            ->where('status', 'aktif')
            ->get();
        return view('pelatih.penilaian.create', compact('siswaList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'tanggal' => 'required|date',
            'passing' => 'required|integer|min:1|max:5',
            'dribbling' => 'required|integer|min:1|max:5',
            'shooting' => 'required|integer|min:1|max:5',
            'ball_control' => 'required|integer|min:1|max:5',
            'keterangan' => 'nullable',
        ]);

        $pelatih = auth()->user()->pelatih;
        $validated['pelatih_id'] = $pelatih->id;

        Penilaian::create($validated);

        return redirect()->route('pelatih.penilaian.index')->with('success', 'Penilaian berhasil disimpan.');
    }

    public function show($id)
    {
        $penilaian = Penilaian::with(['siswa', 'pelatih.user'])->findOrFail($id);
        return view('pelatih.penilaian.show', compact('penilaian'));
    }
}