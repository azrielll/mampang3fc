@extends('layouts.pelatih')

@section('title', 'Detail Penilaian')
@section('page-title', 'Detail Penilaian')

@section('content')
    <div class="mb-3">
        <a href="{{ route('pelatih.penilaian.index') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-user"></i> Informasi
                </div>
                <div class="card-body">
                    <p><strong>Siswa:</strong> {{ $penilaian->siswa->nama }}</p>
                    <p><strong>Tanggal:</strong> {{ $penilaian->tanggal->format('d M Y') }}</p>
                    <p><strong>Pelatih:</strong> {{ $penilaian->pelatih->user->name }}</p>
                    @if($penilaian->keterangan)
                        <p><strong>Keterangan:</strong> {{ $penilaian->keterangan }}</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-star"></i> Nilai Keterampilan
                </div>
                <div class="card-body">
                    <div class="row text-center mb-4">
                        <div class="col-3">
                            <div class="stat-card">
                                <div class="stat-content">
                                    <div class="stat-label">Passing</div>
                                    <div class="stat-value">{{ $penilaian->passing }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="stat-card">
                                <div class="stat-content">
                                    <div class="stat-label">Dribbling</div>
                                    <div class="stat-value">{{ $penilaian->dribbling }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="stat-card">
                                <div class="stat-content">
                                    <div class="stat-label">Shooting</div>
                                    <div class="stat-value">{{ $penilaian->shooting }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="stat-card">
                                <div class="stat-content">
                                    <div class="stat-label">Ball Control</div>
                                    <div class="stat-value">{{ $penilaian->ball_control }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="text-center">
                        <h3>Rata-rata: <span class="text-primary">{{ number_format($penilaian->rataRata(), 1) }}</span></h3>
                        <p class="text-muted">dari skala 5</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection