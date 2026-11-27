@extends('layouts.admin')

@section('title', 'Data Siswa')
@section('page-title', 'Data Siswa')

@section('content')
    <div class="table-container">
        <div class="table-header">
            <form method="GET" class="d-flex gap-2 flex-wrap">
                <input type="text" name="search" class="form-control" placeholder="Cari nama/NIS/kelas..." value="{{ request('search') }}">
                <select name="kelompok" class="form-select" style="width: 150px;">
                    <option value="">Semua Kelompok</option>
                    @foreach($kelompokList as $k)
                        <option value="{{ $k->id }}" {{ request('kelompok') == $k->id ? 'selected' : '' }}>{{ $k->nama }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary btn-sm">
                    <i class="fas fa-search"></i> Cari
                </button>
            </form>
            <a href="{{ route('admin.siswa.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah Siswa
            </a>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>NIS</th>
                        <th>Nama</th>
                        <th>Kelas</th>
                        <th>Kelompok</th>
                        <th>Posisi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($siswa as $s)
                        <tr>
                            <td>{{ $s->nis }}</td>
                            <td>
                                <div class="user-info">
                                    <div class="user-avatar">
                                        {{ substr($s->nama, 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="user-name">{{ $s->nama }}</p>
                                        <p class="user-meta">{{ $s->jenis_kelamin === 'laki-laki' ? 'L' : 'P' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $s->kelas }}</td>
                            <td>{{ $s->kelompokUsia->nama }}</td>
                            <td>{{ $s->posisi ?? '-' }}</td>
                            <td>
                                <span class="badge status-siswa {{ $s->status }}">
                                    {{ ucfirst(str_replace('_', ' ', $s->status)) }}
                                </span>
                            </td>
                            <td>
                                <div class="table-actions">
                                    <a href="{{ route('admin.siswa.show', $s->id) }}" class="btn btn-sm btn-primary btn-icon" title="Lihat">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.siswa.edit', $s->id) }}" class="btn btn-sm btn-warning btn-icon" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.siswa.destroy', $s->id) }}" style="display: inline;" onsubmit="return confirm('Yakin hapus data siswa?');">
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
                            <td colspan="7" class="text-center text-muted">Tidak ada data siswa.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-3">
            {{ $siswa->links() }}
        </div>
    </div>
@endsection