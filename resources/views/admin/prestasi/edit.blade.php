@extends('layouts.admin')

@section('title', 'Edit Prestasi')
@section('page-title', 'Edit Prestasi')

@section('content')
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.prestasi.update', $prestasi->id) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Prestasi <span class="text-danger">*</span></label>
                    <input type="text" name="nama_prestasi" class="form-control" value="{{ old('nama_prestasi', $prestasi->nama_prestasi) }}" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Siswa (kosongkan jika prestasi tim)</label>
                        <select name="siswa_id" class="form-select">
                            <option value="">-- Prestasi Tim --</option>
                            @foreach($siswaList as $siswa)
                                <option value="{{ $siswa->id }}" {{ old('siswa_id', $prestasi->siswa_id) == $siswa->id ? 'selected' : '' }}>{{ $siswa->nama }} ({{ $siswa->nis }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tingkat <span class="text-danger">*</span></label>
                        <select name="tingkat" class="form-select" required>
                            <option value="sekolah" {{ old('tingkat', $prestasi->tingkat) === 'sekolah' ? 'selected' : '' }}>Sekolah</option>
                            <option value="kecamatan" {{ old('tingkat', $prestasi->tingkat) === 'kecamatan' ? 'selected' : '' }}>Kecamatan</option>
                            <option value="kota" {{ old('tingkat', $prestasi->tingkat) === 'kota' ? 'selected' : '' }}>Kota</option>
                            <option value="provinsi" {{ old('tingkat', $prestasi->tingkat) === 'provinsi' ? 'selected' : '' }}>Provinsi</option>
                            <option value="nasional" {{ old('tingkat', $prestasi->tingkat) === 'nasional' ? 'selected' : '' }}>Nasional</option>
                            <option value="internasional" {{ old('tingkat', $prestasi->tingkat) === 'internasional' ? 'selected' : '' }}>Internasional</option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tanggal <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', $prestasi->tanggal->format('Y-m-d')) }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Penyelenggara</label>
                        <input type="text" name="penyelenggara" class="form-control" value="{{ old('penyelenggara', $prestasi->penyelenggara) }}">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Keterangan</label>
                    <textarea name="keterangan" class="form-control" rows="3">{{ old('keterangan', $prestasi->keterangan) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Foto/Sertifikat</label>
                    <input type="file" name="foto" class="form-control" accept="image/*">
                    @if($prestasi->foto)
                        <small class="text-muted">Foto saat ini: {{ $prestasi->foto }}</small>
                    @endif
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update
                    </button>
                    <a href="{{ route('admin.prestasi.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection