<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pelatih;
use App\Models\Penilaian;
use App\Models\Siswa;
use Illuminate\Http\Request;

class PenilaianController extends Controller
{
    public function create(Request $request)
    {
        $siswaList = Siswa::where('status', 'aktif')->orderBy('nama')->get();
        $selectedSiswa = $request->siswa_id ? Siswa::find($request->siswa_id) : null;
        $pelatihList = Pelatih::with('user')->get();

        return view('admin.penilaian.create', compact('siswaList', 'selectedSiswa', 'pelatihList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'siswa_id' => 'required|exists:siswa,id',
            'pelatih_id' => 'nullable|exists:pelatih,id',
            'tanggal' => 'required|date',
            'passing' => 'required|integer|min:1|max:5',
            'dribbling' => 'required|integer|min:1|max:5',
            'shooting' => 'required|integer|min:1|max:5',
            'ball_control' => 'required|integer|min:1|max:5',
            'defending' => 'nullable|integer|min:1|max:5',
            'keterangan' => 'nullable|string',
        ]);

        if (empty($validated['pelatih_id'])) {
            $defaultPelatih = Pelatih::first()?->id;
            if (! $defaultPelatih) {
                return back()->withErrors([
                    'pelatih_id' => 'Belum ada data pelatih. Tambahkan pelatih terlebih dahulu sebelum menilai siswa.',
                ])->withInput();
            }
            $validated['pelatih_id'] = $defaultPelatih;
        }

        Penilaian::create($validated);

        return redirect()
            ->route('admin.siswa.show', $validated['siswa_id'])
            ->with('success', 'Nilai siswa berhasil disimpan.');
    }
}