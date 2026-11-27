@extends('layouts.pelatih')

@section('title', 'Data Siswa')
@section('page-title', 'Data Siswa Kelompok')

@section('content')
    <div class="table-container">
        <div class="table-header">
            <h5 class="mb-0">Daftar Siswa Kelompok Anda</h5>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>NIS</th>
                        <th>Kelas</th>
                        <th>Posisi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($siswa as $s)
                        <tr>
                            <td>
                                <div class="user-info">
                                    <div class="user-avatar">
                                        {{ substr($s->nama, 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="user-name">{{ $s->nama }}</p>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $s->nis }}</td>
                            <td>{{ $s->kelas }}</td>
                            <td>{{ $s->posisi ?? '-' }}</td>
                            <td>
                                <a href="{{ route('pelatih.siswa.show', $s->id) }}" class="btn btn-sm btn-primary">
                                    <i class="fas fa-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">Tidak ada siswa.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection