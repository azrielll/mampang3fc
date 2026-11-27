@extends('layouts.admin')

@section('title', 'Prestasi')
@section('page-title', 'Prestasi')

@section('content')
    <div class="table-container">
        <div class="table-header">
            <h5 class="mb-0">Daftar Prestasi</h5>
            <a href="{{ route('admin.prestasi.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah Prestasi
            </a>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nama Prestasi</th>
                        <th>Siswa/Tim</th>
                        <th>Tingkat</th>
                        <th>Tanggal</th>
                        <th>Penyelenggara</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($prestasi as $p)
                        <tr>
                            <td>{{ $p->nama_prestasi }}</td>
                            <td>{{ $p->siswa ? $p->siswa->nama : 'Tim' }}</td>
                            <td>
                                <span class="badge badge-warning">{{ ucfirst($p->tingkat) }}</span>
                            </td>
                            <td>{{ $p->tanggal->format('d M Y') }}</td>
                            <td>{{ $p->penyelenggara ?? '-' }}</td>
                            <td>
                                <div class="table-actions">
                                    <a href="{{ route('admin.prestasi.edit', $p->id) }}" class="btn btn-sm btn-warning btn-icon" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.prestasi.destroy', $p->id) }}" style="display: inline;" onsubmit="return confirm('Yakin hapus prestasi?');">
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
                            <td colspan="6" class="text-center text-muted">Tidak ada prestasi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-3">
            {{ $prestasi->links() }}
        </div>
    </div>
@endsection