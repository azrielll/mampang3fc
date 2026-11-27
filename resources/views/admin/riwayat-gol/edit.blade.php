@extends('layouts.admin')

@section('title', 'Edit Riwayat Gol')
@section('page-title', 'Edit Riwayat Gol')

@section('content')
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.riwayat-gol.update', $riwayatGol->id) }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Pemain <span class="text-danger">*</span></label>
                    <select name="siswa_id" class="form-select" required>
                        @foreach($siswaList as $s)
                            <option value="{{ $s->id }}" {{ old('siswa_id', $riwayatGol->siswa_id) == $s->id ? 'selected' : '' }}>{{ $s->nama }} ({{ $s->nis }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Event <span class="text-danger">*</span></label>
                    <input type="text" name="nama_event" class="form-control" value="{{ old('nama_event', $riwayatGol->nama_event) }}" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kategori</label>
                        <input type="text" name="kategori" class="form-control" value="{{ old('kategori', $riwayatGol->kategori) }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Jumlah Gol <span class="text-danger">*</span></label>
                        <input type="number" name="jumlah_gol" class="form-control" value="{{ old('jumlah_gol', $riwayatGol->jumlah_gol) }}" required min="0">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal</label>
                    <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', $riwayatGol->tanggal?->format('Y-m-d')) }}">
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update
                    </button>
                    <a href="{{ route('admin.riwayat-gol.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection