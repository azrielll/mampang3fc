@extends('layouts.admin')

@section('title', 'Informasi')
@section('page-title', 'Informasi & Berita')

@section('content')
    <div class="table-container">
        <div class="table-header">
            <h5 class="mb-0">Daftar Informasi & Berita</h5>
            <a href="{{ route('admin.informasi.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah Informasi
            </a>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th>Penulis</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($informasi as $info)
                        <tr>
                            <td>{{ $info->judul }}</td>
                            <td>
                                <span class="badge badge-light">{{ ucfirst($info->kategori) }}</span>
                            </td>
                            <td>
                                <span class="badge badge-{{ $info->is_published ? 'success' : 'warning' }}">
                                    {{ $info->is_published ? 'Published' : 'Draft' }}
                                </span>
                            </td>
                            <td>{{ $info->creator->name ?? '-' }}</td>
                            <td>{{ $info->created_at->format('d M Y') }}</td>
                            <td>
                                <div class="table-actions">
                                    <a href="{{ route('admin.informasi.edit', $info->id) }}" class="btn btn-sm btn-warning btn-icon" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.informasi.destroy', $info->id) }}" style="display: inline;" onsubmit="return confirm('Yakin hapus informasi?');">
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
                            <td colspan="6" class="text-center text-muted">Tidak ada informasi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-3">
            {{ $informasi->links() }}
        </div>
    </div>
@endsection