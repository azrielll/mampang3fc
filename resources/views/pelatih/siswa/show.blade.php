@extends('layouts.pelatih')

@section('title', 'Detail Siswa')
@section('page-title', 'Detail Siswa')

@section('content')
    <div class="mb-3">
        <a href="{{ route('pelatih.siswa.index') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-user"></i> Profil Siswa
                </div>
                <div class="card-body text-center">
                    <div class="user-avatar mx-auto mb-3" style="width: 80px; height: 80px; font-size: 2rem;">
                        {{ substr($siswa->nama, 0, 1) }}
                    </div>
                    <h4>{{ $siswa->nama }}</h4>
                    <p class="text-muted">NIS: {{ $siswa->nis }}</p>
                    <hr>
                    <div class="text-start">
                        <p><strong>Kelas:</strong> {{ $siswa->kelas }}</p>
                        <p><strong>Posisi:</strong> {{ $siswa->posisi ?? '-' }}</p>
                        <p><strong>No. Punggung:</strong> {{ $siswa->nomor_punggung ?? '-' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-star"></i> Riwayat Penilaian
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
                    <i class="fas fa-clipboard-check"></i> Riwayat Presensi
                </div>
                <div class="card-body">
                    @if($presensi->count() > 0)
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Status</th>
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
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted text-center">Belum ada presensi.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection