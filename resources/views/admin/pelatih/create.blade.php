@extends('layouts.admin')

@section('title', 'Tambah Pelatih')
@section('page-title', 'Tambah Pelatih')

@section('content')
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.pelatih.store') }}">
                @csrf

                <h5 class="mb-3">Data Akun</h5>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Password <span class="text-danger">*</span></label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <h5 class="mb-3 mt-4">Data Pelatih</h5>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kelompok Usia yang Ditangani <span class="text-danger">*</span></label>
                        <select name="kelompok_usia_id" class="form-select" required>
                            @foreach($kelompokList as $k)
                                <option value="{{ $k->id }}" {{ old('kelompok_usia_id') == $k->id ? 'selected' : '' }}>{{ $k->nama }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Posisi <span class="text-danger">*</span></label>
                        <input type="text" name="posisi" class="form-control" value="{{ old('posisi') }}" placeholder="Contoh: Pelatih Kepala" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Lisensi</label>
                        <input type="text" name="lisensi" class="form-control" value="{{ old('lisensi') }}" placeholder="Contoh: Lisensi C">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tahun Mulai</label>
                        <input type="number" name="tahun_mulai" class="form-control" value="{{ old('tahun_mulai') }}" placeholder="Contoh: 2023">
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan
                    </button>
                    <a href="{{ route('admin.pelatih.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection