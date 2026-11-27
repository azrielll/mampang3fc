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
        return view('public.berita-detail', compact('informasi'));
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
        $query = $request->get('q', '');
        $siswa = collect();
        if (strlen($query) >= 2) {
            $siswa = Siswa::with('kelompokUsia', 'riwayatGol')
                ->where('status', 'aktif')
                ->where('nama', 'like', "%{$query}%")
                ->orderBy('nama')
                ->take(20)
                ->get();
        }
        return view('public.cari-siswa', compact('siswa', 'query'));
    }

    public function profilSiswa($id)
    {
        $siswa = Siswa::with('kelompokUsia', 'riwayatGol')->findOrFail($id);
        return view('public.profil-siswa', compact('siswa'));
    }
}