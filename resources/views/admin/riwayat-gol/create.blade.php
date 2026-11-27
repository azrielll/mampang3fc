@extends('layouts.admin')

@section('title', 'Tambah Riwayat Gol')
@section('page-title', 'Tambah Riwayat Gol')

@section('content')
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.riwayat-gol.store') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Pemain <span class="text-danger">*</span></label>
                    <select name="siswa_id" class="form-select" required>
                        @foreach($siswaList as $s)
                            <option value="{{ $s->id }}">{{ $s->nama }} ({{ $s->nis }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Event <span class="text-danger">*</span></label>
                    <input type="text" name="nama_event" class="form-control" required placeholder="Contoh: MLSC Tangerang Series 2 2024">
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kategori</label>
                        <input type="text" name="kategori" class="form-control" placeholder="Contoh: KU 12">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Jumlah Gol <span class="text-danger">*</span></label>
                        <input type="number" name="jumlah_gol" class="form-control" required min="0" value="0">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal</label>
                    <input type="date" name="tanggal" class="form-control">
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan
                    </button>
                    <a href="{{ route('admin.riwayat-gol.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection