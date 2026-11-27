@extends('layouts.orangtua')

@section('title', 'Dashboard Orang Tua')
@section('page-title', 'Dashboard')

@section('content')
    <h2 class="mb-4">Data Anak Anda</h2>

    <div class="row">
        @forelse($anakSiswa as $anak)
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="user-avatar me-3" style="width: 60px; height: 60px; font-size: 1.5rem;">
                                {{ substr($anak->nama, 0, 1) }}
                            </div>
                            <div>
                                <h4 class="mb-0">{{ $anak->nama }}</h4>
                                <p class="text-muted mb-0">Kelas {{ $anak->kelas }} | {{ $anak->kelompokUsia->nama }}</p>
                            </div>
                        </div>
                        
                        <div class="row text-center">
                            <div class="col-4">
                                <div class="mb-2">
                                    <i class="fas fa-clipboard-check fa-2x text-primary"></i>
                                </div>
                                <small class="text-muted">Kehadiran</small>
                            </div>
                            <div class="col-4">
                                <div class="mb-2">
                                    <i class="fas fa-star fa-2x text-warning"></i>
                                </div>
                                <small class="text-muted">Penilaian</small>
                            </div>
                            <div class="col-4">
                                <div class="mb-2">
                                    <i class="fas fa-trophy fa-2x text-success"></i>
                                </div>
                                <small class="text-muted">Prestasi</small>
                            </div>
                        </div>
                        
                        <div class="mt-3">
                            <a href="{{ route('orangtua.anak.show', $anak->id) }}" class="btn btn-primary w-100">
                                <i class="fas fa-eye"></i> Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card">
                    <div class="card-body text-center">
                        <p class="text-muted">Belum ada data anak yang terdaftar.</p>
                    </div>
                </div>
            </div>
        @endforelse
    </div>
@endsection