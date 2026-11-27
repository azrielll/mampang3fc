@extends('layouts.app')

@section('title', 'Cari Pemain - Mampang 3 FC')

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
                    <li class="nav-item"><a class="nav-link" href="{{ route('public.jadwal') }}">Jadwal</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('public.pertandingan') }}">Pertandingan</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('public.berita') }}">Berita</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('public.prestasi') }}">Prestasi</a></li>
                    <li class="nav-item"><a class="btn btn-login ms-2" href="{{ route('login') }}">Masuk</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <h1 class="page-title">Cari Pemain</h1>

        <form method="GET" action="{{ route('public.pemain.search') }}" class="mb-4">
            <div class="input-group">
                <input type="text" name="q" class="form-control" placeholder="Ketik nama pemain..." value="{{ $query }}" autofocus>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search"></i> Cari
                </button>
            </div>
        </form>

        @if(strlen($query) >= 2)
            <p class="text-muted">Hasil pencarian untuk: <strong>{{ $query }}</strong> ({{ $siswa->count() }} pemain)</p>

            <div class="row">
                @forelse($siswa as $s)
                    <div class="col-md-4 mb-4">
                        <div class="card text-center">
                            <div class="card-body">
                                <div class="user-avatar mx-auto mb-3" style="width: 80px; height: 80px; font-size: 2rem;">
                                    {{ substr($s->nama, 0, 1) }}
                                </div>
                                <h5>{{ $s->nama }}</h5>
                                <p class="text-muted small mb-2">{{ $s->kelompokUsia->nama }} | No. {{ $s->nomor_punggung ?? '-' }}</p>
                                <p class="text-muted small mb-3">{{ $s->posisi ?? '-' }}</p>
                                <a href="{{ route('public.pemain.profil', $s->id) }}" class="btn btn-sm btn-primary">
                                    <i class="fas fa-eye"></i> Lihat Profil
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <p class="text-muted text-center">Tidak ada pemain dengan nama "{{ $query }}".</p>
                    </div>
                @endforelse
            </div>
        @else
            <p class="text-muted text-center">Ketik minimal 2 karakter untuk mencari pemain.</p>
        @endif
    </div>

    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container text-center">
            <p class="mb-0">&copy; {{ date('Y') }} Mampang 3 FC - Ekskul Sepak Bola SDN Mampang 3</p>
        </div>
    </footer>
@endsection