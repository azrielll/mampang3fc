@extends('layouts.admin')

@section('title', 'Presensi')
@section('page-title', 'Presensi')

@section('content')
    <div class="table-container">
        <div class="table-header">
            <h5 class="mb-0">Daftar Jadwal Latihan</h5>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Waktu</th>
                        <th>Kelompok</th>
                        <th>Lokasi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jadwalList as $jadwal)
                        <tr>
                            <td>{{ $jadwal->tanggal->format('d M Y') }}</td>
                            <td>{{ $jadwal->waktu_mulai }} - {{ $jadwal->waktu_selesai }}</td>
                            <td>{{ $jadwal->kelompokUsia->nama }}</td>
                            <td>{{ $jadwal->lokasi }}</td>
                            <td>
                                <span class="badge badge-{{ 
                                    $jadwal->status === 'selesai' ? 'success' : 
                                    ($jadwal->status === 'berlangsung' ? 'warning' : 
                                    ($jadwal->status === 'dibatalkan' ? 'danger' : 'info')) 
                                }}">
                                    {{ ucfirst($jadwal->status) }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.presensi.show', $jadwal->id) }}" class="btn btn-sm btn-primary">
                                    <i class="fas fa-clipboard-check"></i> Input Presensi
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">Tidak ada jadwal latihan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-3">
            {{ $jadwalList->links() }}
        </div>
    </div>
@endsection