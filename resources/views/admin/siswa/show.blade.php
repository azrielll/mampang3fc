@extends('layouts.admin')

@section('title', 'Detail Siswa')
@section('page-title', 'Detail Siswa')

@section('content')
    <div class="mb-3">
        <a href="{{ route('admin.siswa.index') }}" class="btn btn-secondary btn-sm">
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
                        <p><strong>Kelompok:</strong> {{ $siswa->kelompokUsia->nama }}</p>
                        <p><strong>Jenis Kelamin:</strong> {{ $siswa->jenis_kelamin === 'laki-laki' ? 'Laki-laki' : 'Perempuan' }}</p>
                        <p><strong>Posisi:</strong> {{ $siswa->posisi ?? '-' }}</p>
                        <p><strong>No. Punggung:</strong> {{ $siswa->nomor_punggung ?? '-' }}</p>
                        <p><strong>Tinggi/Berat:</strong> {{ $siswa->tinggi_badan ?? '-' }} cm / {{ $siswa->berat_badan ?? '-' }} kg</p>
                        <p><strong>Status:</strong> 
                            <span class="badge status-siswa {{ $siswa->status }}">
                                {{ ucfirst(str_replace('_', ' ', $siswa->status)) }}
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
                    @if($siswa->presensi->count() > 0)
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($siswa->presensi->take(10) as $p)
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
                        <p class="text-muted text-center">Belum ada data absensi.</p>
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <i class="fas fa-star"></i> Penilaian Terakhir
                </div>
                <div class="card-body">
                    @if($siswa->penilaian->count() > 0)
                        @php $lastPenilaian = $siswa->penilaian->last(); @endphp
                        <div class="row text-center">
                            <div class="col-3">
                                <h5>{{ $lastPenilaian->passing }}</h5>
                                <small class="text-muted">Passing</small>
                            </div>
                            <div class="col-3">
                                <h5>{{ $lastPenilaian->dribbling }}</h5>
                                <small class="text-muted">Dribbling</small>
                            </div>
                            <div class="col-3">
                                <h5>{{ $lastPenilaian->shooting }}</h5>
                                <small class="text-muted">Shooting</small>
                            </div>
                            <div class="col-3">
                                <h5>{{ $lastPenilaian->ball_control }}</h5>
                                <small class="text-muted">Ball Control</small>
                            </div>
                        </div>
                        <p class="text-center mt-3 mb-0">
                            <strong>Rata-rata: {{ number_format($lastPenilaian->rataRata(), 1) }}</strong>
                        </p>
                    @else
                        <p class="text-muted text-center">Belum ada penilaian.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection