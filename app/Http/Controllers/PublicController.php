<?php

namespace App\Http\Controllers;

use App\Models\Informasi;
use App\Models\Pertandingan;
use App\Models\Prestasi;
use App\Models\JadwalLatihan;
use App\Models\Siswa;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function home()
    {
        $informasi = Informasi::published()->latest()->take(3)->get();
        $jadwal = JadwalLatihan::where('status', 'terjadwal')
            ->where('tanggal', '>=', now())
            ->orderBy('tanggal')
            ->take(3)
            ->get();
        $prestasi = Prestasi::orderBy('tanggal', 'desc')->take(4)->get();
        $pertandingan = Pertandingan::where('status', 'terjadwal')
            ->orderBy('tanggal')
            ->take(3)
            ->get();

        return view('public.home', compact('informasi', 'jadwal', 'prestasi', 'pertandingan'));
    }

    public function berita()
    {
        $informasi = Informasi::published()->orderBy('published_at', 'desc')->paginate(9);
        return view('public.berita', compact('informasi'));
    }

    public function beritaDetail($slug)
    {
        $informasi = Informasi::published()->where('slug', $slug)->firstOrFail();
        $allInformasi = Informasi::published()->latest()->take(12)->get();
        return view('public.berita-detail', compact('informasi', 'allInformasi'));
    }

    public function jadwal()
    {
        $jadwal = JadwalLatihan::with('kelompokUsia')
            ->where('tanggal', '>=', now())
            ->orderBy('tanggal')
            ->get();
        return view('public.jadwal', compact('jadwal'));
    }

    public function pertandingan()
    {
        $pertandingan = Pertandingan::orderBy('tanggal', 'desc')->get();
        return view('public.pertandingan', compact('pertandingan'));
    }

    public function searchSiswa(Request $request)
    {
        $query = trim((string) $request->get('q', ''));
        $siswaQuery = Siswa::with('kelompokUsia', 'riwayatGol')
            ->where('status', 'aktif')
            ->orderBy('nama');

        if (strlen($query) >= 1) {
            $siswaQuery->where(function ($q) use ($query) {
                $q->where('nama', 'like', "%{$query}%")
                  ->orWhere('nis', 'like', "%{$query}%");
            });
        }

        $siswa = $siswaQuery->get();
        $informasi = Informasi::published()->latest()->take(10)->get();

        return view('public.cari-siswa', compact('siswa', 'query', 'informasi'));
    }

    public function profilSiswa($id)
    {
        $siswa = Siswa::where('status', 'aktif')
            ->with('kelompokUsia', 'riwayatGol', 'prestasi', 'penilaian')
            ->findOrFail($id);
        return view('public.profil-siswa', compact('siswa'));
    }

    public function prestasi()
    {
        $prestasi = Prestasi::with('siswa')->orderBy('tanggal', 'desc')->get();
        return view('public.prestasi', compact('prestasi'));
    }
}