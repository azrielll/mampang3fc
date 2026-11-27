@extends('layouts.pelatih')

@section('title', 'Jadwal Latihan')
@section('page-title', 'Jadwal Latihan')

@section('content')
    <div class="table-container">
        <div class="table-header">
            <h5 class="mb-0">Jadwal Latihan Kelompok Anda</h5>
        </div>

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
                    @forelse($jadwal as $j)
                        <tr>
                            <td>{{ $j->tanggal->format('d M Y') }}</td>
                            <td>{{ $j->waktu_mulai }} - {{ $j->waktu_selesai }}</td>
                            <td>{{ $j->lokasi }}</td>
                            <td>{{ $j->materi ?? '-' }}</td>
                            <td>
                                <span class="badge badge-{{ 
                                    $j->status === 'selesai' ? 'success' : 
                                    ($j->status === 'berlangsung' ? 'warning' : 
                                    ($j->status === 'dibatalkan' ? 'danger' : 'info')) 
                                }}">
                                    {{ ucfirst($j->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">Tidak ada jadwal latihan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-3">
            {{ $jadwal->links() }}
        </div>
    </div>
@endsection