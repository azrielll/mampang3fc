@extends('layouts.app')

@section('title', 'Berita - Mampang 3 FC')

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
                    <li class="nav-item"><a class="nav-link active" href="{{ route('public.berita') }}">Berita</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('public.prestasi') }}">Prestasi</a></li>
                    <li class="nav-item"><a class="btn btn-login ms-2" href="{{ route('login') }}">Masuk</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <h1 class="page-title">Berita & Informasi</h1>
        
        <div class="row">
            @forelse($informasi as $info)
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <span class="badge badge-primary mb-2">{{ ucfirst($info->kategori) }}</span>
                            <h5 class="card-title">{{ $info->judul }}</h5>
                            <p class="card-text text-muted">{{ Str::limit(strip_tags($info->konten), 150) }}</p>
                            <a href="{{ route('public.berita.detail', $info->slug) }}" class="btn btn-sm btn-primary">Baca Selengkapnya</a>
                        </div>
                        <div class="card-footer">
                            <small class="text-muted">{{ $info->published_at->format('d M Y') }}</small>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <p class="text-muted text-center">Belum ada berita.</p>
                </div>
            @endforelse
        </div>

        <div class="d-flex justify-content-center mt-4">
            {{ $informasi->links() }}
        </div>
    </div>

    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container text-center">
            <p class="mb-0">&copy; {{ date('Y') }} Mampang 3 FC - Ekskul Sepak Bola SDN Mampang 3</p>
        </div>
    </footer>
@endsection