@extends('layouts.admin')

@section('title', 'Edit Pertandingan')
@section('page-title', 'Edit Pertandingan')

@section('content')
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.pertandingan.update', $pertandingan->id) }}">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tanggal <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', $pertandingan->tanggal->format('Y-m-d')) }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Waktu <span class="text-danger">*</span></label>
                        <input type="time" name="waktu" class="form-control" value="{{ old('waktu', $pertandingan->waktu) }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Lawan <span class="text-danger">*</span></label>
                        <input type="text" name="lawan" class="form-control" value="{{ old('lawan', $pertandingan->lawan) }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Lokasi <span class="text-danger">*</span></label>
                        <input type="text" name="lokasi" class="form-control" value="{{ old('lokasi', $pertandingan->lokasi) }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Jenis <span class="text-danger">*</span></label>
                        <select name="jenis" class="form-select" required>
                            <option value="friendly" {{ old('jenis', $pertandingan->jenis) === 'friendly' ? 'selected' : '' }}>Friendly Match</option>
                            <option value="liga" {{ old('jenis', $pertandingan->jenis) === 'liga' ? 'selected' : '' }}>Liga</option>
                            <option value="turnamen" {{ old('jenis', $pertandingan->jenis) === 'turnamen' ? 'selected' : '' }}>Turnamen</option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-select" required>
                            <option value="terjadwal" {{ old('status', $pertandingan->status) === 'terjadwal' ? 'selected' : '' }}>Terjadwal</option>
                            <option value="berlangsung" {{ old('status', $pertandingan->status) === 'berlangsung' ? 'selected' : '' }}>Berlangsung</option>
                            <option value="selesai" {{ old('status', $pertandingan->status) === 'selesai' ? 'selected' : '' }}>Selesai</option>
                            <option value="dibatalkan" {{ old('status', $pertandingan->status) === 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                        </select>
                    </div>
                </div>

                <h5 class="mb-3 mt-3">Hasil Pertandingan</h5>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Skor Mampang 3 FC</label>
                        <input type="number" name="skor_mampang3" class="form-control" value="{{ old('skor_mampang3', $pertandingan->skor_mampang3) }}" min="0">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Skor Lawan</label>
                        <input type="number" name="skor_lawan" class="form-control" value="{{ old('skor_lawan', $pertandingan->skor_lawan) }}" min="0">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Hasil</label>
                        <select name="hasil" class="form-select">
                            <option value="">-</option>
                            <option value="menang" {{ old('hasil', $pertandingan->hasil) === 'menang' ? 'selected' : '' }}>Menang</option>
                            <option value="kalah" {{ old('hasil', $pertandingan->hasil) === 'kalah' ? 'selected' : '' }}>Kalah</option>
                            <option value="seri" {{ old('hasil', $pertandingan->hasil) === 'seri' ? 'selected' : '' }}>Seri</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Keterangan</label>
                    <textarea name="keterangan" class="form-control" rows="3">{{ old('keterangan', $pertandingan->keterangan) }}</textarea>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update
                    </button>
                    <a href="{{ route('admin.pertandingan.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection