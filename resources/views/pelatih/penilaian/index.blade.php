@extends('layouts.pelatih')

@section('title', 'Penilaian Keterampilan')
@section('page-title', 'Penilaian Keterampilan')

@section('content')
    <div class="table-container">
        <div class="table-header">
            <h5 class="mb-0">Daftar Penilaian</h5>
            <a href="{{ route('pelatih.penilaian.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah Penilaian
            </a>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Siswa</th>
                        <th>Passing</th>
                        <th>Dribbling</th>
                        <th>Shooting</th>
                        <th>Ball Control</th>
                        <th>Rata-rata</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($penilaian as $p)
                        <tr>
                            <td>{{ $p->tanggal->format('d M Y') }}</td>
                            <td>{{ $p->siswa->nama }}</td>
                            <td>{{ $p->passing }}</td>
                            <td>{{ $p->dribbling }}</td>
                            <td>{{ $p->shooting }}</td>
                            <td>{{ $p->ball_control }}</td>
                            <td><strong>{{ number_format($p->rataRata(), 1) }}</strong></td>
                            <td>
                                <a href="{{ route('pelatih.penilaian.show', $p->id) }}" class="btn btn-sm btn-primary btn-icon" title="Lihat">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted">Belum ada penilaian.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-3">
            {{ $penilaian->links() }}
        </div>
    </div>
@endsection