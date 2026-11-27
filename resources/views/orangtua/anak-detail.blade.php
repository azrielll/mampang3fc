@extends('layouts.orangtua')

@section('title', 'Detail Anak')
@section('page-title', 'Detail Anak')

@section('content')
    <div class="mb-3">
        <a href="{{ route('orangtua.dashboard') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-user"></i> Profil Anak
                </div>
                <div class="card-body text-center">
                    <div class="user-avatar mx-auto mb-3" style="width: 80px; height: 80px; font-size: 2rem;">
                        {{ substr($anak->nama, 0, 1) }}
                    </div>
                    <h4>{{ $anak->nama }}</h4>
                    <p class="text-muted">NIS: {{ $anak->nis }}</p>
                    <hr>
                    <div class="text-start">
                        <p><strong>Kelas:</strong> {{ $anak->kelas }}</p>
                        <p><strong>Kelompok:</strong> {{ $anak->kelompokUsia->nama }}</p>
                        <p><strong>Posisi:</strong> {{ $anak->posisi ?? '-' }}</p>
                        <p><strong>No. Punggung:</strong> {{ $anak->nomor_punggung ?? '-' }}</p>
                        <p><strong>Status:</strong> 
                            <span class="badge badge-{{ $anak->status === 'aktif' ? 'success' : 'danger' }}">
                                {{ ucfirst($anak->status) }}
                            </span>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-clipboard-check"></i> Riwayat Absensi
                </div>
                <div class="card-body">
                    @if($presensi->count() > 0)
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Status</th>
                                        <th>Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($presensi as $p)
                                        <tr>
                                            <td>{{ $p->jadwalLatihan->tanggal->format('d M Y') }}</td>
                                            <td>
                                                <span class="badge status-badge status-{{ $p->status }}">
                                                    {{ ucfirst($p->status) }}
                                                </span>
                                            </td>
                                            <td>{{ $p->keterangan ?? '-' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted text-center">Belum ada data absensi.</p>
                    @endif
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-star"></i> Penilaian Keterampilan
                </div>
                <div class="card-body">
                    @if($penilaian->count() > 0)
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Passing</th>
                                        <th>Dribbling</th>
                                        <th>Shooting</th>
                                        <th>Ball Control</th>
                                        <th>Rata-rata</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($penilaian as $p)
                                        <tr>
                                            <td>{{ $p->tanggal->format('d M Y') }}</td>
                                            <td>{{ $p->passing }}</td>
                                            <td>{{ $p->dribbling }}</td>
                                            <td>{{ $p->shooting }}</td>
                                            <td>{{ $p->ball_control }}</td>
                                            <td><strong>{{ number_format($p->rataRata(), 1) }}</strong></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted text-center">Belum ada penilaian.</p>
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <i class="fas fa-trophy"></i> Prestasi
                </div>
                <div class="card-body">
                    @if($prestasi->count() > 0)
                        <ul class="list-group">
                            @foreach($prestasi as $p)
                                <li class="list-group-item">
                                    <strong>{{ $p->nama_prestasi }}</strong>
                                    <br>
                                    <small class="text-muted">
                                        {{ ucfirst($p->tingkat) }} | {{ $p->tanggal->format('d M Y') }}
                                    </small>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-muted text-center">Belum ada prestasi.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection