@extends('layouts.pelatih')

@section('title', 'Input Presensi')
@section('page-title', 'Input Presensi')

@section('content')
    <div class="mb-3">
        <a href="{{ route('pelatih.presensi.index') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <h5>Kelompok {{ $jadwal->kelompokUsia->nama }} - {{ $jadwal->tanggal->format('d M Y') }}</h5>
            <p class="text-muted">{{ $jadwal->waktu_mulai }} - {{ $jadwal->waktu_selesai }} | {{ $jadwal->lokasi }}</p>
            @if($jadwal->materi)
                <p><strong>Materi:</strong> {{ $jadwal->materi }}</p>
            @endif
        </div>
    </div>

    <form method="POST" action="{{ route('pelatih.presensi.store', $jadwal->id) }}">
        @csrf
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Nama Siswa</th>
                                <th>Status Kehadiran</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($siswaList as $siswa)
                                <tr>
                                    <td>
                                        <div class="user-info">
                                            <div class="user-avatar">
                                                {{ substr($siswa->nama, 0, 1) }}
                                            </div>
                                            <div>
                                                <p class="user-name">{{ $siswa->nama }}</p>
                                                <p class="user-meta">NIS: {{ $siswa->nis }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <select name="presensi[{{ $siswa->id }}]" class="form-select" required>
                                            <option value="hadir" {{ ($presensiExisting[$siswa->id] ?? '') === 'hadir' ? 'selected' : '' }}>Hadir</option>
                                            <option value="izin" {{ ($presensiExisting[$siswa->id] ?? '') === 'izin' ? 'selected' : '' }}>Izin</option>
                                            <option value="sakit" {{ ($presensiExisting[$siswa->id] ?? '') === 'sakit' ? 'selected' : '' }}>Sakit</option>
                                            <option value="alpa" {{ ($presensiExisting[$siswa->id] ?? '') === 'alpa' ? 'selected' : '' }}>Alpa</option>
                                        </select>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan Presensi
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection