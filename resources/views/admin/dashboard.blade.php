@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard')

@section('content')
    <div class="row mb-4">
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="stat-card">
                <div class="stat-icon primary">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-label">Total Siswa Aktif</div>
                    <div class="stat-value">{{ $totalSiswa }}</div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="stat-card">
                <div class="stat-icon success">
                    <i class="fas fa-user-tie"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-label">Total Pelatih</div>
                    <div class="stat-value">{{ $totalPelatih }}</div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 col-sm-6 mb-3">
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
        
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="stat-card">
                <div class="stat-icon primary">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-label">% Kehadiran</div>
                    <div class="stat-value">{{ $persentaseKehadiran }}%</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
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
                                        <th>Kelompok</th>
                                        <th>Lokasi</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($jadwalMendatang as $jadwal)
                                        <tr>
                                            <td>{{ $jadwal->tanggal->format('d M Y') }}</td>
                                            <td>{{ $jadwal->waktu_mulai }} - {{ $jadwal->waktu_selesai }}</td>
                                            <td>{{ $jadwal->kelompokUsia->nama }}</td>
                                            <td>{{ $jadwal->lokasi }}</td>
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
        </div>
        
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-info-circle"></i> Informasi Cepat
                </div>
                <div class="card-body">
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <i class="fas fa-check text-success"></i> 
                            Sistem aktif dan berjalan
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-database text-primary"></i> 
                            Database terhubung
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-users text-info"></i> 
                            {{ $totalSiswa }} siswa terdaftar
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection