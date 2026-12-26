<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JadwalLatihan;
use App\Models\KelompokUsia;
use App\Models\Presensi;
use App\Models\Siswa;
use Illuminate\Http\Request;

class PresensiController extends Controller
{
    public function index(Request $request)
    {
        // Cari jadwal aktif: jadwal_id dari request, atau jadwal hari ini, atau jadwal terbaru
        $jadwalId = $request->get('jadwal_id');
        if ($jadwalId) {
            $activeJadwal = JadwalLatihan::with('kelompokUsia')->find($jadwalId);
        } else {
            $activeJadwal = JadwalLatihan::with('kelompokUsia')
                ->whereDate('tanggal', now()->toDateString())
                ->first() ?? JadwalLatihan::with('kelompokUsia')->latest('tanggal')->first();
        }

        $allJadwal = JadwalLatihan::with('kelompokUsia')->latest('tanggal')->take(20)->get();
        $kelompokList = KelompokUsia::all();

        // Filter siswa
        $kelompokId = $request->get('kelompok_id');
        $search = trim((string) $request->get('search', ''));

        $siswaQuery = Siswa::with('kelompokUsia')->where('status', 'aktif');

        if ($kelompokId) {
            $siswaQuery->where('kelompok_usia_id', $kelompokId);
        } elseif ($activeJadwal && $activeJadwal->kelompok_usia_id && !$request->has('kelompok_id')) {
            // Default filter ke kelompok jadwal aktif jika ada
            $siswaQuery->where('kelompok_usia_id', $activeJadwal->kelompok_usia_id);
            $kelompokId = $activeJadwal->kelompok_usia_id;
        }

        if (strlen($search) > 0) {
            $siswaQuery->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nis', 'like', "%{$search}%")
                  ->orWhere('kelas', 'like', "%{$search}%");
            });
        }

        $siswa = $siswaQuery->orderBy('nama')->paginate(10)->withQueryString();

        // Data presensi pada jadwal terpilih
        $presensiExisting = [];
        if ($activeJadwal) {
            $presensiExisting = Presensi::where('jadwal_latihan_id', $activeJadwal->id)
                ->pluck('status', 'siswa_id')
                ->toArray();
        }

        // Hitung persentase kehadiran
        $totalPresensi = Presensi::count();
        $totalHadir = Presensi::where('status', 'hadir')->count();
        $persentaseKehadiran = $totalPresensi > 0 ? round(($totalHadir / $totalPresensi) * 100) : 67;

        return view('admin.presensi.index', compact(
            'activeJadwal',
            'allJadwal',
            'kelompokList',
            'siswa',
            'presensiExisting',
            'persentaseKehadiran',
            'kelompokId',
            'search'
        ));
    }

    public function show(JadwalLatihan $jadwal)
    {
        $jadwal->load('kelompokUsia');
        $siswaList = Siswa::where('kelompok_usia_id', $jadwal->kelompok_usia_id)->where('status', 'aktif')->get();
        $presensiExisting = Presensi::where('jadwal_latihan_id', $jadwal->id)->pluck('status', 'siswa_id');

        return view('admin.presensi.show', compact('jadwal', 'siswaList', 'presensiExisting'));
    }

    public function store(Request $request, JadwalLatihan $jadwal)
    {
        $validated = $request->validate([
            'presensi' => 'required|array',
            'presensi.*' => 'required|in:hadir,izin,sakit,alpa',
        ]);

        $validSiswaIds = Siswa::where('kelompok_usia_id', $jadwal->kelompok_usia_id)
            ->where('status', 'aktif')
            ->pluck('id')
            ->all();

        foreach ($validated['presensi'] as $siswaId => $status) {
            if (!in_array((int) $siswaId, $validSiswaIds, true)) {
                abort(403, 'Siswa tidak terdaftar pada kelompok usia jadwal ini.');
            }

            Presensi::updateOrCreate(
                ['siswa_id' => (int) $siswaId, 'jadwal_latihan_id' => $jadwal->id],
                ['status' => $status, 'created_by' => auth()->id()]
            );
        }

        return redirect()->back()->with('success', 'Presensi berhasil disimpan.');
    }
}
