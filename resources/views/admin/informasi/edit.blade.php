@extends('layouts.admin')

@section('title', 'Edit Informasi')
@section('page-title', 'Edit Informasi')

@section('content')
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.informasi.update', $informasi->id) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Judul <span class="text-danger">*</span></label>
                    <input type="text" name="judul" class="form-control" value="{{ old('judul', $informasi->judul) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kategori <span class="text-danger">*</span></label>
                    <select name="kategori" class="form-select" required>
                        <option value="umum" {{ old('kategori', $informasi->kategori) === 'umum' ? 'selected' : '' }}>Umum</option>
                        <option value="pertandingan" {{ old('kategori', $informasi->kategori) === 'pertandingan' ? 'selected' : '' }}>Pertandingan</option>
                        <option value="prestasi" {{ old('kategori', $informasi->kategori) === 'prestasi' ? 'selected' : '' }}>Prestasi</option>
                        <option value="pengumuman" {{ old('kategori', $informasi->kategori) === 'pengumuman' ? 'selected' : '' }}>Pengumuman</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Konten <span class="text-danger">*</span></label>
                    <textarea name="konten" class="form-control" rows="10" required>{{ old('konten', $informasi->konten) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Gambar</label>
                    <input type="file" name="gambar" class="form-control" accept="image/*">
                    @if($informasi->gambar)
                        <small class="text-muted">Gambar saat ini: {{ $informasi->gambar }}</small>
                    @endif
                </div>

                <div class="mb-3 form-check">
                    <input type="checkbox" name="is_published" class="form-check-input" id="is_published" value="1" {{ old('is_published', $informasi->is_published) ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_published">
                        Publish
                    </label>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update
                    </button>
                    <a href="{{ route('admin.informasi.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection