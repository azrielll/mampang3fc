@extends('layouts.app')

@section('title', $informasi->judul . ' - Mampang 3 FC')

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
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <article>
                    <span class="badge badge-primary mb-3">{{ ucfirst($informasi->kategori) }}</span>
                    <h1 class="page-title">{{ $informasi->judul }}</h1>
                    <p class="text-muted mb-4">
                        <i class="fas fa-calendar"></i> {{ $informasi->published_at->format('d F Y') }} | 
                        <i class="fas fa-user"></i> {{ $informasi->creator->name ?? 'Admin' }}
                    </p>
                    
                    @if($informasi->gambar)
                        <img src="{{ asset('storage/' . $informasi->gambar) }}" class="img-fluid mb-4" alt="{{ $informasi->judul }}">
                    @endif

                    <div class="content">
                        {!! nl2br(e($informasi->konten)) !!}
                    </div>
                </article>

                <div class="mt-5">
                    <a href="{{ route('public.berita') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali ke Berita
                    </a>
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