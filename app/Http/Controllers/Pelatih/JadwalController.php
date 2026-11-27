<?php

namespace App\Http\Controllers\Pelatih;

use App\Http\Controllers\Controller;
use App\Models\JadwalLatihan;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    public function index()
    {
        $pelatih = auth()->user()->pelatih;
        $jadwal = JadwalLatihan::where('kelompok_usia_id', $pelatih->kelompok_usia_id)
            ->orderBy('tanggal', 'desc')
            ->paginate(15);
        return view('pelatih.jadwal.index', compact('jadwal'));
    }
}