@extends('layouts.pelatih')

@section('title', 'Dashboard Pelatih')
@section('page-title', 'DASHBOARD')

@section('content')
    @php
        $kelompokNama = optional($pelatih->kelompokUsia)->nama ?? '-';
    @endphp

    {{-- Page Heading --}}
    <div class="mb-6 flex flex-col gap-3 px-2 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-[10px] font-bold uppercase tracking-[2.16px] text-[#f28c28]">
                {{ now()->locale('id')->translatedFormat('l, d F Y') }}
            </p>
            <h2 class="mt-1 font-display text-4xl font-bold leading-tight text-black">
                Dashboard Pelatih
            </h2>
            <p class="mt-1 text-[13px] font-bold text-[#6e6e6e]">
                Selamat datang, {{ auth()->user()->name }}. Pantau aktivitas latihan kelompok Anda.
            </p>
        </div>

        <div class="inline-flex items-center gap-2.5 self-start rounded-[12px] bg-[#1c211e] px-4 py-2.5 text-xs font-bold text-white shadow-sm sm:self-auto">
            <span class="h-2.5 w-2.5 rounded-full bg-[#f28c28]"></span>
            <span>Kelompok {{ $kelompokNama }} &bull; {{ $pelatih->posisi ?? 'Pelatih' }}</span>
        </div>
    </div>

    {{-- Main White Container --}}
    <div class="rounded-[15px] bg-white p-6 sm:p-8 shadow-sm">
        {{-- 4 Stat Cards --}}
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
            {{-- Siswa Aktif --}}
            <div class="flex h-[84px] items-center justify-between rounded-[15px] bg-[#1c211e] px-5">
                <div class="flex items-center gap-4">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-[5px] bg-[#f0c396] shadow-[inset_4px_0px_4px_rgba(0,0,0,0.25)]">
                        <svg class="h-6 w-6 text-[#1c211e]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <span class="font-display text-4xl font-bold leading-none text-white">{{ $totalSiswa }}</span>
                </div>
                <span class="font-display text-sm font-normal text-white/90 text-right">Siswa ({{ $kelompokNama }})</span>
            </div>

            {{-- Jadwal Hari Ini --}}
            <div class="flex h-[84px] items-center justify-between rounded-[15px] bg-[#1c211e] px-5">
                <div class="flex items-center gap-4">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-[5px] bg-[#c6d5f5] shadow-[inset_4px_0px_4px_rgba(0,0,0,0.25)]">
                        <svg class="h-5 w-5 text-[#1c211e]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <span class="font-display text-4xl font-bold leading-none text-white">{{ $jadwalHariIniList->count() }}</span>
                </div>
                <span class="font-display text-sm font-normal text-white/90">Jadwal Hari Ini</span>
            </div>

            {{-- Persentase Kehadiran --}}
            <div class="flex h-[84px] items-center justify-between rounded-[15px] bg-[#1c211e] px-5">
                <div class="flex items-center gap-4">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-[5px] bg-[#c8ffcc] shadow-[inset_4px_0px_4px_rgba(0,0,0,0.25)]">
                        <svg class="h-6 w-6 text-[#1c211e]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <span class="font-display text-4xl font-bold leading-none text-white">{{ $persentaseKehadiran }}%</span>
                </div>
                <span class="font-display text-sm font-normal text-white/90">Kehadiran</span>
            </div>

            {{-- Rata-rata Penilaian --}}
            <div class="flex h-[84px] items-center justify-between rounded-[15px] bg-[#1c211e] px-5">
                <div class="flex items-center gap-4">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-[5px] bg-[#ffc8c9] shadow-[inset_4px_0px_4px_rgba(0,0,0,0.25)]">
                        <svg class="h-5 w-5 text-[#1c211e]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                        </svg>
                    </div>
                    <span class="font-display text-4xl font-bold leading-none text-white">{{ $rataRataPenilaian }}<span class="text-base text-white/60">/5</span></span>
                </div>
                <span class="font-display text-sm font-normal text-white/90">Rata-rata Nilai</span>
            </div>
        </div>

        {{-- Quick Actions --}}
        <div class="mt-6 grid grid-cols-2 gap-3 sm:grid-cols-4">
            <a href="{{ route('pelatih.siswa.index') }}" class="flex items-center gap-3 rounded-[12px] border border-gray-200 bg-gray-50 px-4 py-3 text-xs font-bold text-[#1c211e] transition hover:border-[#f28c28] hover:bg-[#f28c28]/10">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-[#1c211e] text-[#f28c28]">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </span>
                <span>Data Siswa</span>
            </a>
            <a href="{{ route('pelatih.presensi.index') }}" class="flex items-center gap-3 rounded-[12px] border border-gray-200 bg-gray-50 px-4 py-3 text-xs font-bold text-[#1c211e] transition hover:border-[#f28c28] hover:bg-[#f28c28]/10">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-[#1c211e] text-[#f28c28]">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </span>
                <span>Input Presensi</span>
            </a>
            <a href="{{ route('pelatih.penilaian.create') }}" class="flex items-center gap-3 rounded-[12px] border border-gray-200 bg-gray-50 px-4 py-3 text-xs font-bold text-[#1c211e] transition hover:border-[#f28c28] hover:bg-[#f28c28]/10">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-[#1c211e] text-[#f28c28]">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                </span>
                <span>Tambah Penilaian</span>
            </a>
            <a href="{{ route('pelatih.jadwal.index') }}" class="flex items-center gap-3 rounded-[12px] border border-gray-200 bg-gray-50 px-4 py-3 text-xs font-bold text-[#1c211e] transition hover:border-[#f28c28] hover:bg-[#f28c28]/10">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-[#1c211e] text-[#f28c28]">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </span>
                <span>Jadwal Latihan</span>
            </a>
        </div>

        {{-- Main Grid --}}
        <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-12">
            {{-- Left: Jadwal Hari Ini & Mendatang --}}
            <div class="lg:col-span-7 space-y-6">
                @if($jadwalHariIniList->count() > 0)
                    <div class="rounded-[15px] bg-[#1c211e] p-6 text-white">
                        <div class="flex items-baseline justify-between border-b border-white/20 pb-3">
                            <h3 class="font-display text-2xl font-bold tracking-wide uppercase text-[#f28c28]">LATIHAN HARI INI</h3>
                            <span class="text-[11px] text-[#dadada]">{{ $jadwalHariIniList->count() }} Sesi</span>
                        </div>
                        <div class="mt-3 divide-y divide-white/10">
                            @foreach($jadwalHariIniList as $j)
                                <div class="flex items-center justify-between gap-4 py-3">
                                    <div>
                                        <p class="text-xs font-bold text-white">{{ $j->materi ?? 'Latihan Rutin' }}</p>
                                        <p class="mt-0.5 text-[11px] text-[#dadada]">
                                            {{ $j->waktu_mulai }} - {{ $j->waktu_selesai }} &bull; {{ $j->lokasi }}
                                        </p>
                                    </div>
                                    <a href="{{ route('pelatih.presensi.show', $j->id) }}" class="shrink-0 rounded-lg bg-[#f28c28] px-3 py-1.5 text-[11px] font-bold text-black transition hover:brightness-105">
                                        Isi Presensi
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="rounded-[15px] bg-[#1c211e] p-6 text-white">
                    <div class="flex items-center justify-between border-b border-white/20 pb-3">
                        <div class="flex items-baseline gap-3">
                            <h3 class="font-display text-2xl font-bold tracking-wide uppercase">JADWAL MENDATANG</h3>
                            <span class="text-[11px] text-[#dadada]">Kelompok {{ $kelompokNama }}</span>
                        </div>
                        <a href="{{ route('pelatih.jadwal.index') }}" class="text-xs font-semibold text-[#f28c28] hover:underline">
                            Lihat Semua &rarr;
                        </a>
                    </div>

                    <div class="mt-3 divide-y divide-white/10">
                        @forelse($jadwalMendatang as $jadwal)
                            <div class="flex items-center justify-between py-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-white/5 text-[#f28c28]">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-xs font-bold text-white truncate">
                                            {{ $jadwal->materi ?? 'Latihan Rutin' }} &bull; {{ $jadwal->lokasi }}
                                        </p>
                                        <p class="mt-0.5 text-[11px] text-[#dadada]">
                                            {{ $jadwal->tanggal->format('d M Y') }} ({{ $jadwal->waktu_mulai }} - {{ $jadwal->waktu_selesai }})
                                        </p>
                                    </div>
                                </div>
                                <span class="shrink-0 rounded-full bg-sky-500/20 px-2.5 py-0.5 text-[10px] font-bold uppercase text-sky-300">
                                    {{ ucfirst($jadwal->status) }}
                                </span>
                            </div>
                        @empty
                            <p class="py-8 text-center text-xs text-[#9a9a9a]">
                                Belum ada jadwal latihan mendatang untuk kelompok Anda.
                            </p>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- Right: Penilaian Terbaru & Profil Pelatih --}}
            <div class="lg:col-span-5 space-y-6">
                <div class="rounded-[15px] bg-[#1c211e] p-6 text-white">
                    <div class="flex items-center justify-between border-b border-white/20 pb-3">
                        <h3 class="font-display text-2xl font-bold tracking-wide uppercase">PENILAIAN TERBARU</h3>
                        <a href="{{ route('pelatih.penilaian.index') }}" class="text-xs font-semibold text-[#f28c28] hover:underline">
                            Lihat Semua &rarr;
                        </a>
                    </div>

                    <div class="mt-3 divide-y divide-white/10">
                        @forelse($penilaianTerbaru as $p)
                            <a href="{{ route('pelatih.penilaian.show', $p->id) }}" class="flex items-center justify-between py-3 px-2 -mx-2 rounded-lg hover:bg-white/5 transition-colors">
                                <div>
                                    <p class="text-xs font-bold text-white">{{ $p->siswa->nama ?? 'Siswa' }}</p>
                                    <p class="mt-0.5 text-[11px] text-[#dadada]">{{ $p->tanggal->format('d M Y') }}</p>
                                </div>
                                <span class="rounded-lg bg-[#f28c28] px-2.5 py-1 font-display text-sm font-bold text-black">
                                    {{ number_format($p->rataRata(), 1) }} / 5
                                </span>
                            </a>
                        @empty
                            <p class="py-8 text-center text-xs text-[#9a9a9a]">
                                Belum ada penilaian yang Anda buat.
                            </p>
                        @endforelse
                    </div>
                </div>

                <div class="rounded-[15px] border border-gray-200 bg-gray-50 p-6">
                    <h3 class="font-display text-xl font-bold tracking-wide uppercase text-black border-b border-gray-200 pb-2.5">
                        PROFIL PELATIH
                    </h3>
                    <div class="mt-3 divide-y divide-gray-200/70 text-xs">
                        <div class="flex justify-between py-2.5">
                            <span class="font-semibold text-[#6e6e6e]">Kelompok Usia</span>
                            <span class="font-bold text-[#1c211e]">{{ $kelompokNama }}</span>
                        </div>
                        <div class="flex justify-between py-2.5">
                            <span class="font-semibold text-[#6e6e6e]">Posisi</span>
                            <span class="font-bold text-[#1c211e]">{{ $pelatih->posisi ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between py-2.5">
                            <span class="font-semibold text-[#6e6e6e]">Lisensi</span>
                            <span class="font-bold text-[#1c211e]">{{ $pelatih->lisensi ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between py-2.5">
                            <span class="font-semibold text-[#6e6e6e]">Tahun Mulai</span>
                            <span class="font-bold text-[#1c211e]">{{ $pelatih->tahun_mulai ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between py-2.5">
                            <span class="font-semibold text-[#6e6e6e]">Total Penilaian</span>
                            <span class="font-bold text-[#f28c28]">{{ $totalPenilaian }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
