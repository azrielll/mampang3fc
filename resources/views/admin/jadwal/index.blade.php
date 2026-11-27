@extends('layouts.admin')

@section('title', 'Jadwal Latihan')
@section('page-title', 'Jadwal Latihan')

@section('content')
    <div class="table-container">
        <div class="table-header">
            <h5 class="mb-0">Daftar Jadwal Latihan</h5>
            <a href="{{ route('admin.jadwal.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah Jadwal
            </a>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Waktu</th>
                        <th>Kelompok</th>
                        <th>Lokasi</th>
                        <th>Materi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jadwal as $j)
                        <tr>
                            <td>{{ $j->tanggal->format('d M Y') }}</td>
                            <td>{{ $j->waktu_mulai }} - {{ $j->waktu_selesai }}</td>
                            <td>{{ $j->kelompokUsia->nama }}</td>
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
                            <td>
                                <div class="table-actions">
                                    <a href="{{ route('admin.jadwal.edit', $j->id) }}" class="btn btn-sm btn-warning btn-icon" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.jadwal.destroy', $j->id) }}" style="display: inline;" onsubmit="return confirm('Yakin hapus jadwal?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger btn-icon" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">Tidak ada jadwal latihan.</td>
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