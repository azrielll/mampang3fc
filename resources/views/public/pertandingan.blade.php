@extends('layouts.app')

@section('title', 'Pertandingan - Mampang 3 FC')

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
                    <li class="nav-item"><a class="nav-link active" href="{{ route('public.pertandingan') }}">Pertandingan</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('public.berita') }}">Berita</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('public.prestasi') }}">Prestasi</a></li>
                    <li class="nav-item"><a class="btn btn-login ms-2" href="{{ route('login') }}">Masuk</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <h1 class="page-title">Pertandingan</h1>
        
        <div class="card">
            <div class="card-body">
                @if($pertandingan->count() > 0)
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Lawan</th>
                                    <th>Skor</th>
                                    <th>Lokasi</th>
                                    <th>Jenis</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pertandingan as $p)
                                    <tr>
                                        <td>{{ $p->tanggal->format('d M Y') }}</td>
                                        <td>vs {{ $p->lawan }}</td>
                                        <td>
                                            @if($p->status === 'selesai')
                                                <strong>{{ $p->skor_mampang3 }} - {{ $p->skor_lawan }}</strong>
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>{{ $p->lokasi }}</td>
                                        <td>
                                            <span class="badge badge-light">{{ ucfirst($p->jenis) }}</span>
                                        </td>
                                        <td>
                                            <span class="badge badge-{{ 
                                                $p->status === 'selesai' ? 'success' : 
                                                ($p->status === 'berlangsung' ? 'warning' : 
                                                ($p->status === 'dibatalkan' ? 'danger' : 'info')) 
                                            }}">
                                                {{ ucfirst($p->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted text-center">Tidak ada pertandingan.</p>
                @endif
            </div>
        </div>
    </div>

    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container text-center">
            <p class="mb-0">&copy; {{ date('Y') }} Mampang 3 FC - Ekskul Sepak Bola SDN Mampang 3</p>
        </div>
    </footer>
@endsection