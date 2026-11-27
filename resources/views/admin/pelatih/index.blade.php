@extends('layouts.admin')

@section('title', 'Data Pelatih')
@section('page-title', 'Data Pelatih')

@section('content')
    <div class="table-container">
        <div class="table-header">
            <h5 class="mb-0">Daftar Pelatih</h5>
            <a href="{{ route('admin.pelatih.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah Pelatih
            </a>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Posisi</th>
                        <th>Kelompok</th>
                        <th>Lisensi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pelatih as $p)
                        <tr>
                            <td>
                                <div class="user-info">
                                    <div class="user-avatar">
                                        {{ substr($p->user->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="user-name">{{ $p->user->name }}</p>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $p->user->email }}</td>
                            <td>{{ $p->posisi }}</td>
                            <td>{{ $p->kelompokUsia->nama }}</td>
                            <td>{{ $p->lisensi ?? '-' }}</td>
                            <td>
                                <span class="badge badge-{{ $p->user->is_active ? 'success' : 'danger' }}">
                                    {{ $p->user->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td>
                                <div class="table-actions">
                                    <a href="{{ route('admin.pelatih.edit', $p->id) }}" class="btn btn-sm btn-warning btn-icon" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.pelatih.destroy', $p->id) }}" style="display: inline;" onsubmit="return confirm('Yakin hapus pelatih?');">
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
                            <td colspan="7" class="text-center text-muted">Tidak ada data pelatih.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection