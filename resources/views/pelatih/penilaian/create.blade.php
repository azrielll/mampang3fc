@extends('layouts.pelatih')

@section('title', 'Tambah Penilaian')
@section('page-title', 'Tambah Penilaian')

@section('content')
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('pelatih.penilaian.store') }}">
                @csrf

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Siswa <span class="text-danger">*</span></label>
                        <select name="siswa_id" class="form-select" required>
                            @foreach($siswaList as $siswa)
                                <option value="{{ $siswa->id }}">{{ $siswa->nama }} ({{ $siswa->kelas }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tanggal <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                </div>

                <h5 class="mb-3 mt-3">Nilai Keterampilan (Skala 1-5)</h5>
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Passing <span class="text-danger">*</span></label>
                        <select name="passing" class="form-select" required>
                            @for($i = 1; $i <= 5; $i++)
                                <option value="{{ $i }}">{{ $i }}</option>
                            @endfor
                        </select>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label">Dribbling <span class="text-danger">*</span></label>
                        <select name="dribbling" class="form-select" required>
                            @for($i = 1; $i <= 5; $i++)
                                <option value="{{ $i }}">{{ $i }}</option>
                            @endfor
                        </select>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label">Shooting <span class="text-danger">*</span></label>
                        <select name="shooting" class="form-select" required>
                            @for($i = 1; $i <= 5; $i++)
                                <option value="{{ $i }}">{{ $i }}</option>
                            @endfor
                        </select>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label">Ball Control <span class="text-danger">*</span></label>
                        <select name="ball_control" class="form-select" required>
                            @for($i = 1; $i <= 5; $i++)
                                <option value="{{ $i }}">{{ $i }}</option>
                            @endfor
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Keterangan</label>
                    <textarea name="keterangan" class="form-control" rows="3" placeholder="Catatan tambahan..."></textarea>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan Penilaian
                    </button>
                    <a href="{{ route('pelatih.penilaian.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection