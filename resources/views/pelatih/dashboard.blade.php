@extends('layouts.pelatih')

@section('title', 'Dashboard Pelatih')
@section('page-title', 'Dashboard')

@section('content')
    <div class="row mb-4">
        <div class="col-md-4 col-sm-6 mb-3">
            <div class="stat-card">
                <div class="stat-icon primary">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-label">Siswa Kelompok {{ $pelatih->kelompokUsia->nama }}</div>
                    <div class="stat-value">{{ $totalSiswa }}</div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 col-sm-6 mb-3">
            <div class="stat-card">
                <div class="stat-icon info">
                    <i class="fas fa-calendar-day"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-label">Jadwal Hari Ini</div>
                    <div class="stat-value">{{ $jadwalHariIni }}</div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 col-sm-6 mb-3">
            <div class="stat-card">
                <div class="stat-icon success">
                    <i class="fas fa-user-tie"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-label">Posisi</div>
                    <div class="stat-value" style="font-size: 1.25rem;">{{ $pelatih->posisi }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <i class="fas fa-calendar-alt"></i> Jadwal Latihan Mendatang
        </div>
        <div class="card-body">
            @if($jadwalMendatang->count() > 0)
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Waktu</th>
                                <th>Lokasi</th>
                                <th>Materi</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($jadwalMendatang as $jadwal)
                                <tr>
                                    <td>{{ $jadwal->tanggal->format('d M Y') }}</td>
                                    <td>{{ $jadwal->waktu_mulai }} - {{ $jadwal->waktu_selesai }}</td>
                                    <td>{{ $jadwal->lokasi }}</td>
                                    <td>{{ $jadwal->materi ?? '-' }}</td>
                                    <td>
                                        <span class="badge badge-info">{{ ucfirst($jadwal->status) }}</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-muted text-center">Tidak ada jadwal mendatang.</p>
            @endif
        </div>
    </div>
@endsection