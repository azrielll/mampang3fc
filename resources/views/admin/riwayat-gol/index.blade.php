@extends('layouts.admin')

@section('title', 'Riwayat Gol')
@section('page-title', 'Riwayat Gol')

@section('content')
    <div class="table-container">
        <div class="table-header">
            <h5 class="mb-0">Daftar Riwayat Gol</h5>
            <a href="{{ route('admin.riwayat-gol.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah
            </a>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Pemain</th>
                        <th>Event</th>
                        <th>Kategori</th>
                        <th class="text-center">Jumlah Gol</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($riwayat as $r)
                        <tr>
                            <td>{{ $r->siswa->nama }}</td>
                            <td>{{ $r->nama_event }}</td>
                            <td>{{ $r->kategori ?? '-' }}</td>
                            <td class="text-center"><strong>{{ $r->jumlah_gol }}</strong></td>
                            <td>{{ $r->tanggal ? $r->tanggal->format('d M Y') : '-' }}</td>
                            <td>
                                <div class="table-actions">
                                    <a href="{{ route('admin.riwayat-gol.edit', $r->id) }}" class="btn btn-sm btn-warning btn-icon" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.riwayat-gol.destroy', $r->id) }}" style="display: inline;" onsubmit="return confirm('Yakin hapus?');">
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
                            <td colspan="6" class="text-center text-muted">Tidak ada data.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-3">
            {{ $riwayat->links() }}
        </div>
    </div>
@endsection