@extends('layouts.admin')

@section('title', 'Pertandingan')
@section('page-title', 'Pertandingan')

@section('content')
    <div class="table-container">
        <div class="table-header">
            <h5 class="mb-0">Daftar Pertandingan</h5>
            <a href="{{ route('admin.pertandingan.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah Pertandingan
            </a>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Lawan</th>
                        <th>Skor</th>
                        <th>Lokasi</th>
                        <th>Jenis</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pertandingan as $p)
                        <tr>
                            <td>{{ $p->tanggal->format('d M Y') }}</td>
                            <td>vs {{ $p->lawan }}</td>
                            <td>
                                @if($p->status === 'selesai')
                                    <strong>{{ $p->skor_mampang3 }} - {{ $p->skor_lawan }}</strong>
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ $p->lokasi }}</td>
                            <td>
                                <span class="badge badge-light">{{ ucfirst($p->jenis) }}</span>
                            </td>
                            <td>
                                <span class="badge badge-{{ 
                                    $p->status === 'selesai' ? 'success' : 
                                    ($p->status === 'berlangsung' ? 'warning' : 
                                    ($p->status === 'dibatalkan' ? 'danger' : 'info')) 
                                }}">
                                    {{ ucfirst($p->status) }}
                                </span>
                            </td>
                            <td>
                                <div class="table-actions">
                                    <a href="{{ route('admin.pertandingan.edit', $p->id) }}" class="btn btn-sm btn-warning btn-icon" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.pertandingan.destroy', $p->id) }}" style="display: inline;" onsubmit="return confirm('Yakin hapus pertandingan?');">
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
                            <td colspan="7" class="text-center text-muted">Tidak ada pertandingan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-3">
            {{ $pertandingan->links() }}
        </div>
    </div>
@endsection