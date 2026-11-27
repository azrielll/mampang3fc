@extends('layouts.admin')

@section('title', 'Edit Jadwal Latihan')
@section('page-title', 'Edit Jadwal Latihan')

@section('content')
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.jadwal.update', $jadwal->id) }}">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kelompok Usia <span class="text-danger">*</span></label>
                        <select name="kelompok_usia_id" class="form-select" required>
                            @foreach($kelompokList as $k)
                                <option value="{{ $k->id }}" {{ old('kelompok_usia_id', $jadwal->kelompok_usia_id) == $k->id ? 'selected' : '' }}>{{ $k->nama }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tanggal <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', $jadwal->tanggal->format('Y-m-d')) }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Waktu Mulai <span class="text-danger">*</span></label>
                        <input type="time" name="waktu_mulai" class="form-control" value="{{ old('waktu_mulai', $jadwal->waktu_mulai) }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Waktu Selesai <span class="text-danger">*</span></label>
                        <input type="time" name="waktu_selesai" class="form-control" value="{{ old('waktu_selesai', $jadwal->waktu_selesai) }}" required>
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label">Lokasi <span class="text-danger">*</span></label>
                        <input type="text" name="lokasi" class="form-control" value="{{ old('lokasi', $jadwal->lokasi) }}" required>
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label">Materi Latihan</label>
                        <textarea name="materi" class="form-control" rows="3">{{ old('materi', $jadwal->materi) }}</textarea>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-select" required>
                            <option value="terjadwal" {{ old('status', $jadwal->status) === 'terjadwal' ? 'selected' : '' }}>Terjadwal</option>
                            <option value="berlangsung" {{ old('status', $jadwal->status) === 'berlangsung' ? 'selected' : '' }}>Berlangsung</option>
                            <option value="selesai" {{ old('status', $jadwal->status) === 'selesai' ? 'selected' : '' }}>Selesai</option>
                            <option value="dibatalkan" {{ old('status', $jadwal->status) === 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                        </select>
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label">Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="2">{{ old('keterangan', $jadwal->keterangan) }}</textarea>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update
                    </button>
                    <a href="{{ route('admin.jadwal.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection