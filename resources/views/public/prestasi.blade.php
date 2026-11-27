@extends('layouts.app')

@section('title', 'Prestasi - Mampang 3 FC')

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
                    <li class="nav-item"><a class="nav-link active" href="{{ route('public.prestasi') }}">Prestasi</a></li>
                    <li class="nav-item"><a class="btn btn-login ms-2" href="{{ route('login') }}">Masuk</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <h1 class="page-title">Prestasi</h1>
        
        <div class="row">
            @forelse($prestasi as $p)
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <div class="card-body text-center">
                            <i class="fas fa-trophy fa-3x text-warning mb-3"></i>
                            <h5>{{ $p->nama_prestasi }}</h5>
                            <p class="text-muted mb-2">
                                {{ $p->siswa ? $p->siswa->nama : 'Tim Mampang 3 FC' }}
                            </p>
                            <span class="badge badge-warning mb-2">{{ ucfirst($p->tingkat) }}</span>
                            <p class="text-muted small mb-0">{{ $p->tanggal->format('d M Y') }}</p>
                            @if($p->penyelenggara)
                                <p class="text-muted small">{{ $p->penyelenggara }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <p class="text-muted text-center">Belum ada prestasi.</p>
                </div>
            @endforelse
        </div>
    </div>

    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container text-center">
            <p class="mb-0">&copy; {{ date('Y') }} Mampang 3 FC - Ekskul Sepak Bola SDN Mampang 3</p>
        </div>
    </footer>
@endsection