@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page-title', 'DASHBOARD')

@section('content')
    {{-- Page Heading --}}
    <div class="mb-6 px-2">
        <p class="text-[10px] font-bold uppercase tracking-[2.16px] text-[#f28c28]">
            {{ now()->locale('id')->translatedFormat('l, d F Y') }}
        </p>
        <h2 class="mt-1 font-display text-4xl font-bold leading-tight text-black">
            Dashboard Administrator
        </h2>
        <p class="mt-1 text-[13px] font-bold text-[#6e6e6e]">
            Pantau data siswa, pelatih, dan aktivitas latihan hari ini.
        </p>
    </div>

    {{-- Main White Container --}}
    <div class="rounded-t-[15px] rounded-b-[15px] bg-white p-6 sm:p-8 shadow-sm">
        {{-- 4 Stat Cards --}}
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
            {{-- Total Siswa --}}
            <div class="flex h-[84px] items-center justify-between rounded-[15px] bg-[#1c211e] px-5">
                <div class="flex items-center gap-4">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-[5px] bg-[#f0c396] shadow-[inset_4px_0px_4px_rgba(0,0,0,0.25)]">
                        <svg class="h-6 w-6 text-[#1c211e]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <span class="font-display text-4xl font-bold leading-none text-white">{{ $totalSiswa }}</span>
                </div>
                <span class="font-display text-sm font-normal text-white/90">Total Siswa</span>
            </div>

            {{-- Pelatih/Pembina --}}
            <div class="flex h-[84px] items-center justify-between rounded-[15px] bg-[#1c211e] px-5">
                <div class="flex items-center gap-4">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-[5px] bg-[#ffc8c9] shadow-[inset_4px_0px_4px_rgba(0,0,0,0.25)]">
                        <svg class="h-6 w-6 text-[#1c211e]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <span class="font-display text-4xl font-bold leading-none text-white">{{ $totalPelatih }}</span>
                </div>
                <span class="font-display text-sm font-normal text-white/90">Pelatih/Pembina</span>
            </div>

            {{-- Jadwal Hari Ini --}}
            <div class="flex h-[84px] items-center justify-between rounded-[15px] bg-[#1c211e] px-5">
                <div class="flex items-center gap-4">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-[5px] bg-[#c6d5f5] shadow-[inset_4px_0px_4px_rgba(0,0,0,0.25)]">
                        <svg class="h-5 w-5 text-[#1c211e]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <span class="font-display text-4xl font-bold leading-none text-white">{{ $jadwalHariIni }}</span>
                </div>
                <span class="font-display text-sm font-normal text-white/90">Jadwal Hari Ini</span>
            </div>

            {{-- Kehadiran --}}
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
        </div>

        {{-- Middle Row: Activity & Clock/Calendar --}}
        <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-12">
            {{-- Activity / Jadwal Mendatang --}}
            <div class="lg:col-span-7 rounded-[15px] bg-[#1c211e] p-6 text-white">
                <div class="flex items-baseline gap-3 border-b border-white/20 pb-3">
                    <h3 class="font-display text-2xl font-bold tracking-wide uppercase">ACTIVITY</h3>
                    <span class="text-[11px] text-[#dadada]">Jadwal latihan &amp; pembaruan sistem</span>
                </div>

                <div class="mt-3 divide-y divide-white/10">
                    @forelse($jadwalMendatang->take(4) as $jadwal)
                        <a href="{{ route('admin.jadwal.index') }}" class="flex items-center justify-between py-3 hover:bg-white/5 px-2 -mx-2 rounded-lg transition-colors group">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-white/5 text-[#f28c28]">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-xs font-bold text-white truncate">
                                        Latihan {{ $jadwal->kelompokUsia->nama ?? 'Semua Kelompok' }} &bull; {{ $jadwal->lokasi }}
                                    </p>
                                    <p class="mt-0.5 text-[11px] text-[#dadada]">
                                        {{ $jadwal->tanggal->format('d M Y') }} ({{ $jadwal->waktu_mulai }} - {{ $jadwal->waktu_selesai }})
                                    </p>
                                </div>
                            </div>
                            <svg class="h-4 w-4 shrink-0 text-[#dadada] group-hover:text-[#f28c28] group-hover:translate-x-0.5 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </a>
                    @empty
                        <div class="py-8 text-center text-xs text-[#dadada]">
                            Belum ada jadwal latihan mendatang.
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Clock & Mini Calendar --}}
            <div
                class="lg:col-span-5 overflow-hidden rounded-[15px] bg-[#1c211e] text-white"
                x-data="{
                    hours: '00',
                    minutes: '00',
                    seconds: '00',
                    init() {
                        const update = () => {
                            const now = new Date();
                            this.hours = String(now.getHours()).padStart(2, '0');
                            this.minutes = String(now.getMinutes()).padStart(2, '0');
                            this.seconds = String(now.getSeconds()).padStart(2, '0');
                        };
                        update();
                        setInterval(update, 1000);
                    }
                }"
            >
                {{-- Clock Header --}}
                <div class="relative flex h-[92px] items-center justify-between border-b border-white/15 px-6">
                    <img src="{{ asset('images/home/hero-1.png') }}" alt="" class="absolute right-0 top-0 h-full w-40 object-cover opacity-40">
                    <div class="absolute inset-0 bg-gradient-to-r from-[#1c211e] via-[#1c211e]/95 to-transparent"></div>

                    <div class="relative z-10">
                        <div class="flex items-center gap-1.5 text-xs text-white/80">
                            <svg class="h-4 w-4 text-[#f28c28]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span class="font-display text-sm">Waktu Saat Ini</span>
                        </div>
                        <div class="mt-0.5 font-display text-4xl font-bold tracking-wider">
                            <span class="text-[#f28c28]" x-text="hours + ' : '"></span>
                            <span class="text-white" x-text="minutes + ' : ' + seconds"></span>
                        </div>
                    </div>
                </div>

                {{-- Mini Calendar --}}
                <div class="p-5">
                    @php
                        $today = now();
                        $daysInMonth = $today->daysInMonth;
                        $currentDay = $today->day;
                    @endphp
                    <div class="flex items-center gap-5 rounded-[5px] border border-[#555] p-4" style="background: linear-gradient(90deg, rgba(242, 140, 40, 0.05) 0%, rgba(28, 33, 30, 0.2) 100%);">
                        {{-- Date Badge --}}
                        <div class="w-14 shrink-0 overflow-hidden rounded-[5px] text-center shadow">
                            <div class="bg-[#f28c28] py-0.5 font-display text-xs font-semibold text-black uppercase">
                                {{ $today->locale('id')->translatedFormat('D') }}
                            </div>
                            <div class="bg-[#d9d9d9] py-1 text-black">
                                <div class="font-display text-2xl font-bold leading-none">{{ $today->format('d') }}</div>
                                <div class="font-display text-xs font-semibold uppercase">{{ $today->locale('id')->translatedFormat('M') }}</div>
                            </div>
                        </div>

                        {{-- Month Grid --}}
                        <div class="grid flex-1 grid-cols-9 gap-y-1.5 text-center font-display text-xs font-semibold">
                            @for($d = 1; $d <= $daysInMonth; $d++)
                                <span class="{{ $d === $currentDay ? 'text-[#f28c28] font-bold underline' : 'text-white/85' }}">
                                    {{ $d }}
                                </span>
                            @endfor
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Bottom Row: Kehadiran Graph --}}
        <div class="mt-6 rounded-[15px] bg-[#1c211e] p-6 text-white">
            <div class="flex items-center justify-between border-b border-white/20 pb-3">
                <h3 class="font-display text-xl font-bold tracking-wide uppercase">GRAFIK KEHADIRAN</h3>
                <span class="text-xs font-semibold text-[#f28c28]">Rata-rata: {{ $persentaseKehadiran }}%</span>
            </div>

            <div class="mt-5 space-y-5">
                @foreach([100, 75, 50, 25, 0] as $mark)
                    <div class="flex items-center gap-4">
                        <span class="w-8 text-right text-[10px] text-[#777]">{{ $mark }}%</span>
                        <div class="h-px flex-1 bg-white/10"></div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
