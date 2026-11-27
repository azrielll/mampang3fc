<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mampang 3 FC - Ekskul Sepak Bola SDN Mampang 3</title>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-public">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                MAMPANG 3 FC
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('public.jadwal') }}">Jadwal</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('public.pertandingan') }}">Pertandingan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('public.berita') }}">Berita</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('public.prestasi') }}">Prestasi</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-login ms-2" href="{{ route('login') }}">Masuk</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="hero-section" style="background: linear-gradient(135deg, #1A1A1A 0%, #2D2D2D 100%); color: white; padding: 5rem 0;">
        <div class="container text-center">
            <h1 class="display-4 mb-3" style="font-family: 'Bebas Neue', sans-serif;">MAMPANG 3 FC</h1>
            <p class="lead">Ekskul Sepak Bola SDN Mampang 3</p>
            <p class="mb-4">Mencetak pemain muda berbakat dan berkarakter</p>

            <div class="row justify-content-center mt-4">
                <div class="col-md-6">
                    <form method="GET" action="{{ route('public.pemain.search') }}" class="d-flex">
                        <input type="text" name="q" class="form-control form-control-lg me-2" placeholder="Cari nama pemain..." required>
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-search"></i>
                        </button>
                    </form>
                    <small class="text-white-50 mt-2 d-block">Cari profil pemain berdasarkan nama</small>
                </div>
            </div>
        </div>
    </div>

    <div class="container my-5">
        <!-- Berita Terbaru -->
        <section class="mb-5">
            <h2 class="section-title">Berita Terbaru</h2>
            <div class="row">
                @forelse($informasi as $info)
                    <div class="col-md-4 mb-4">
                        <div class="card">
                            <div class="card-body">
                                <span class="badge badge-primary mb-2">{{ ucfirst($info->kategori) }}</span>
                                <h5 class="card-title">{{ $info->judul }}</h5>
                                <p class="card-text text-muted">{{ Str::limit(strip_tags($info->konten), 100) }}</p>
                                <a href="{{ route('public.berita.detail', $info->slug) }}" class="btn btn-sm btn-primary">Baca Selengkapnya</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <p class="text-muted text-center">Belum ada berita.</p>
                    </div>
                @endforelse
            </div>
            <div class="text-center mt-3">
                <a href="{{ route('public.berita') }}" class="btn btn-secondary">Lihat Semua Berita</a>
            </div>
        </section>

        <!-- Jadwal Latihan -->
        <section class="mb-5">
            <h2 class="section-title">Jadwal Latihan Mendatang</h2>
            <div class="card">
                <div class="card-body">
                    @if($jadwal->count() > 0)
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Waktu</th>
                                        <th>Kelompok</th>
                                        <th>Lokasi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($jadwal as $j)
                                        <tr>
                                            <td>{{ $j->tanggal->format('d M Y') }}</td>
                                            <td>{{ $j->waktu_mulai }} - {{ $j->waktu_selesai }}</td>
                                            <td>{{ $j->kelompokUsia->nama }}</td>
                                            <td>{{ $j->lokasi }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted text-center">Tidak ada jadwal mendatang.</p>
                    @endif
                </div>
            </div>
        </section>

        <!-- Prestasi -->
        <section class="mb-5">
            <h2 class="section-title">Prestasi Terbaru</h2>
            <div class="row">
                @forelse($prestasi as $p)
                    <div class="col-md-3 mb-3">
                        <div class="card text-center">
                            <div class="card-body">
                                <i class="fas fa-trophy fa-3x text-warning mb-3"></i>
                                <h6>{{ $p->nama_prestasi }}</h6>
                                <p class="text-muted small mb-0">{{ ucfirst($p->tingkat) }}</p>
                                <p class="text-muted small">{{ $p->tanggal->format('M Y') }}</p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <p class="text-muted text-center">Belum ada prestasi.</p>
                    </div>
                @endforelse
            </div>
        </section>

        <!-- Pertandingan Mendatang -->
        <section>
            <h2 class="section-title">Pertandingan Mendatang</h2>
            <div class="card">
                <div class="card-body">
                    @if($pertandingan->count() > 0)
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Lawan</th>
                                        <th>Lokasi</th>
                                        <th>Jenis</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($pertandingan as $p)
                                        <tr>
                                            <td>{{ $p->tanggal->format('d M Y') }}</td>
                                            <td>vs {{ $p->lawan }}</td>
                                            <td>{{ $p->lokasi }}</td>
                                            <td>
                                                <span class="badge badge-light">{{ ucfirst($p->jenis) }}</span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted text-center">Tidak ada pertandingan mendatang.</p>
                    @endif
                </div>
            </div>
        </section>
    </div>

    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container text-center">
            <p class="mb-0">&copy; {{ date('Y') }} Mampang 3 FC - Ekskul Sepak Bola SDN Mampang 3</p>
        </div>
    </footer>
</body>
</html>