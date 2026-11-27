@extends('layouts.admin')

@section('title', 'Edit Pelatih')
@section('page-title', 'Edit Pelatih')

@section('content')
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.pelatih.update', $pelatih->id) }}">
                @csrf
                @method('PUT')

                <h5 class="mb-3">Data Akun</h5>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $pelatih->user->name) }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $pelatih->user->email) }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Status <span class="text-danger">*</span></label>
                        <select name="is_active" class="form-select" required>
                            <option value="1" {{ old('is_active', $pelatih->user->is_active) ? 'selected' : '' }}>Aktif</option>
                            <option value="0" {{ !old('is_active', $pelatih->user->is_active) ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                    </div>
                </div>

                <h5 class="mb-3 mt-4">Data Pelatih</h5>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kelompok Usia <span class="text-danger">*</span></label>
                        <select name="kelompok_usia_id" class="form-select" required>
                            @foreach($kelompokList as $k)
                                <option value="{{ $k->id }}" {{ old('kelompok_usia_id', $pelatih->kelompok_usia_id) == $k->id ? 'selected' : '' }}>{{ $k->nama }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Posisi <span class="text-danger">*</span></label>
                        <input type="text" name="posisi" class="form-control" value="{{ old('posisi', $pelatih->posisi) }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Lisensi</label>
                        <input type="text" name="lisensi" class="form-control" value="{{ old('lisensi', $pelatih->lisensi) }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tahun Mulai</label>
                        <input type="number" name="tahun_mulai" class="form-control" value="{{ old('tahun_mulai', $pelatih->tahun_mulai) }}">
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update
                    </button>
                    <a href="{{ route('admin.pelatih.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection