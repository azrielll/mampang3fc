@extends('layouts.app')

@section('title', $siswa->nama . ' - Mampang 3 FC')

@section('content')
    <nav class="navbar navbar-expand-lg navbar-public">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">MAMPANG 3 FC</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('public.pemain.search') }}">Cari Pemain</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('public.jadwal') }}">Jadwal</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('public.pertandingan') }}">Pertandingan</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('public.berita') }}">Berita</a></li>
                    <li class="nav-item"><a class="btn btn-login ms-2" href="{{ route('login') }}">Masuk</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container my-4">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card">
                    <div class="card-body text-center p-4">
                        <div class="user-avatar mx-auto mb-3" style="width: 120px; height: 120px; font-size: 3rem; background: #FF8C42;">
                            {{ substr($siswa->nama, 0, 1) }}
                        </div>
                        <h3 class="mb-1">{{ $siswa->nama }}</h3>
                        <p class="text-muted mb-4">Sekolah: SDN MAMPANG 3</p>

                        <div class="text-start mb-4">
                            <div class="d-flex justify-content-between py-2 border-bottom">
                                <span class="text-muted">Kategori</span>
                                <strong>{{ $siswa->kelompokUsia->nama }}</strong>
                            </div>
                            <div class="d-flex justify-content-between py-2 border-bottom">
                                <span class="text-muted">Nomor punggung</span>
                                <strong>{{ $siswa->nomor_punggung ?? '-' }}</strong>
                            </div>
                            <div class="d-flex justify-content-between py-2 border-bottom">
                                <span class="text-muted">Posisi</span>
                                <strong>{{ $siswa->posisi ?? '-' }}</strong>
                            </div>
                        </div>

                        <h5 class="text-start mb-3">RIWAYAT JUMLAH GOL</h5>
                        @if($siswa->riwayatGol->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Event</th>
                                            <th>Kategori</th>
                                            <th class="text-center">Jumlah Gol</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($siswa->riwayatGol as $rg)
                                            <tr>
                                                <td>{{ $rg->nama_event }}</td>
                                                <td>{{ $rg->kategori ?? $siswa->kelompokUsia->nama }}</td>
                                                <td class="text-center"><strong>{{ $rg->jumlah_gol }}</strong></td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="text-muted">Belum ada riwayat gol.</p>
                        @endif

                        <div class="mt-4">
                            <a href="{{ route('public.pemain.search') }}" class="btn btn-secondary btn-sm">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container text-center">
            <p class="mb-0">&copy; {{ date('Y') }} Mampang 3 FC - Ekskul Sepak Bola SDN Mampang 3</p>
        </div>
    </footer>
@endsection