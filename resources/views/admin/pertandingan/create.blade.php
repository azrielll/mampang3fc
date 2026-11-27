@extends('layouts.admin')

@section('title', 'Tambah Pertandingan')
@section('page-title', 'Tambah Pertandingan')

@section('content')
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.pertandingan.store') }}">
                @csrf

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tanggal <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Waktu <span class="text-danger">*</span></label>
                        <input type="time" name="waktu" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Lawan <span class="text-danger">*</span></label>
                        <input type="text" name="lawan" class="form-control" required placeholder="Nama tim lawan">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Lokasi <span class="text-danger">*</span></label>
                        <input type="text" name="lokasi" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Jenis <span class="text-danger">*</span></label>
                        <select name="jenis" class="form-select" required>
                            <option value="friendly">Friendly Match</option>
                            <option value="liga">Liga</option>
                            <option value="turnamen">Turnamen</option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-select" required>
                            <option value="terjadwal">Terjadwal</option>
                            <option value="berlangsung">Berlangsung</option>
                            <option value="selesai">Selesai</option>
                            <option value="dibatalkan">Dibatalkan</option>
                        </select>
                    </div>
                </div>

                <h5 class="mb-3 mt-3">Hasil Pertandingan (isi setelah selesai)</h5>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Skor Mampang 3 FC</label>
                        <input type="number" name="skor_mampang3" class="form-control" min="0">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Skor Lawan</label>
                        <input type="number" name="skor_lawan" class="form-control" min="0">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Hasil</label>
                        <select name="hasil" class="form-select">
                            <option value="">-</option>
                            <option value="menang">Menang</option>
                            <option value="kalah">Kalah</option>
                            <option value="seri">Seri</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Keterangan</label>
                    <textarea name="keterangan" class="form-control" rows="3"></textarea>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan
                    </button>
                    <a href="{{ route('admin.pertandingan.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection