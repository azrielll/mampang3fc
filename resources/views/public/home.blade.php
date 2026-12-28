<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mampang 3 FC - Ekskul Sepak Bola SDN Mampang 3</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700;800&family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/public.js'])
</head>
<body class="bg-brand-canvas font-sans text-black antialiased selection:bg-brand-orange selection:text-black">

    {{-- Hero & Topbar --}}
    <header
        x-data="{
            activeSlide: 0,
            mobileMenu: false,
            slides: [
                { src: '{{ asset('images/home/hero-1.png') }}', position: 'object-[50%_75%]' },
                { src: '{{ asset('images/home/program-3.png') }}', position: 'object-[50%_58%]' },
                { src: '{{ asset('images/home/doc-6.png') }}', position: 'object-[50%_62%]' },
                { src: '{{ asset('images/home/doc-7.png') }}', position: 'object-[50%_75%]' }
            ],
            init() {
                setInterval(() => {
                    this.activeSlide = (this.activeSlide + 1) % this.slides.length;
                }, 5000);
            }
        }"
        class="relative h-[520px] md:h-[638px] w-full overflow-hidden bg-brand-dark"
    >
        {{-- Carousel Slides --}}
        <template x-for="(slide, index) in slides" :key="index">
            <div
                x-show="activeSlide === index"
                x-transition:enter="transition ease-out duration-700"
                x-transition:enter-start="opacity-0 scale-105"
                x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-500"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                class="absolute inset-0"
            >
                <img :src="slide.src" :class="slide.position" alt="Mampang 3 FC" class="h-full w-full object-cover">
            </div>
        </template>

        {{-- Dark Overlay --}}
        <div class="pointer-events-none absolute inset-0 bg-gradient-to-b from-black/55 via-black/25 to-black/45"></div>

        {{-- Top Navigation --}}
        <nav class="relative z-20 mx-auto flex max-w-[1440px] items-center justify-between px-5 pt-4 md:px-8">
            {{-- Brand --}}
            <a href="{{ route('home') }}" class="flex items-center gap-4 group">
                <img src="{{ asset('images/home/logo.png') }}" alt="Logo Mampang 3 FC" class="h-14 w-14 md:h-[74px] md:w-[74px] object-contain">
                <div>
                    <div class="font-display text-xl md:text-2xl font-bold leading-none text-white tracking-wide">
                        MAMPANG 3
                    </div>
                    <div class="mt-0.5 text-[10px] font-bold text-[#e9e9e9]">
                        Football Academy
                    </div>
                    <div class="mt-1 h-[1px] w-[101px] bg-white/60"></div>
                </div>
            </a>

            {{-- Desktop Links --}}
            <div class="hidden lg:flex items-center gap-12">
                <a href="#program" class="group relative py-1 text-base font-bold text-white transition hover:text-brand-orange">
                    Program
                    <span class="absolute bottom-0 left-1/2 h-[2px] w-0 -translate-x-1/2 bg-brand-orange transition-all duration-300 group-hover:w-10"></span>
                </a>
                <a href="#keunggulan" class="group relative py-1 text-base font-bold text-white transition hover:text-brand-orange">
                    Keunggulan
                    <span class="absolute bottom-0 left-1/2 h-[2px] w-0 -translate-x-1/2 bg-brand-orange transition-all duration-300 group-hover:w-14"></span>
                </a>
                <a href="#jadwal" class="group relative py-1 text-base font-bold text-white transition hover:text-brand-orange">
                    Jadwal
                    <span class="absolute bottom-0 left-1/2 h-[2px] w-0 -translate-x-1/2 bg-brand-orange transition-all duration-300 group-hover:w-8"></span>
                </a>
                <a href="{{ route('public.berita') }}" class="group relative py-1 text-base font-bold text-white transition hover:text-brand-orange">
                    Berita
                    <span class="absolute bottom-0 left-1/2 h-[2px] w-0 -translate-x-1/2 bg-brand-orange transition-all duration-300 group-hover:w-8"></span>
                </a>
            </div>

            {{-- Desktop Action Buttons --}}
            <div class="hidden lg:flex items-center gap-4">
                <a href="{{ route('public.pemain.search') }}"
                   class="inline-flex h-[39px] items-center gap-1.5 rounded-[10px] bg-white px-3 shadow-[2px_7px_13.9px_-2px_rgba(0,0,0,0.85),inset_0px_0px_4px_1px_rgba(0,0,0,0.75)] transition hover:scale-[1.03]">
                    <img src="{{ asset('images/home/icon-lihat-murid.svg') }}" alt="" class="h-3.5 w-3.5">
                    <span class="font-display text-xs font-bold tracking-[-0.24px] text-[#00b2ff]">Lihat Murid</span>
                </a>

                <a href="#daftar"
                   class="inline-flex h-[39px] items-center gap-2 rounded-[10px] bg-brand-orange px-4 text-[11px] font-bold text-black shadow-[0_4px_4px_rgba(0,0,0,0.25),0_4px_2px_rgba(255,255,255,0.25)] transition hover:brightness-105">
                    <span>Daftar Ekstrakulikuler</span>
                    <span class="relative inline-flex h-4 w-4 items-center justify-center">
                        <img src="{{ asset('images/home/icon-bracket-1.svg') }}" alt="" class="absolute right-0 h-3.5 w-1.5">
                        <img src="{{ asset('images/home/icon-bracket-2.svg') }}" alt="" class="absolute left-0 h-2.5 w-2.5">
                    </span>
                </a>
            </div>

            {{-- Mobile Menu Toggle --}}
            <button
                @click="mobileMenu = !mobileMenu"
                type="button"
                aria-label="Toggle Menu"
                class="lg:hidden rounded-lg bg-black/50 p-2.5 text-white backdrop-blur-sm"
            >
                <svg x-show="!mobileMenu" class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                <svg x-show="mobileMenu" x-cloak class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </nav>

        {{-- Mobile Drawer --}}
        <div
            x-show="mobileMenu"
            x-transition
            x-cloak
            class="relative z-20 mx-5 mt-3 rounded-2xl bg-brand-dark/95 p-5 text-white shadow-xl backdrop-blur-md lg:hidden"
        >
            <div class="flex flex-col gap-3 text-sm font-bold">
                <a @click="mobileMenu = false" href="#program" class="py-1.5 hover:text-brand-orange">Program</a>
                <a @click="mobileMenu = false" href="#keunggulan" class="py-1.5 hover:text-brand-orange">Keunggulan</a>
                <a @click="mobileMenu = false" href="#jadwal" class="py-1.5 hover:text-brand-orange">Jadwal</a>
                <a href="{{ route('public.berita') }}" class="py-1.5 hover:text-brand-orange">Berita</a>
                <hr class="border-white/10 my-1">
                <div class="flex flex-wrap gap-3 pt-1">
                    <a href="{{ route('public.pemain.search') }}" class="inline-flex h-9 items-center gap-1.5 rounded-[10px] bg-white px-3 font-display text-xs font-bold text-[#00b2ff]">
                        <img src="{{ asset('images/home/icon-lihat-murid.svg') }}" alt="" class="h-3.5 w-3.5">
                        Lihat Murid
                    </a>
                    <a @click="mobileMenu = false" href="#daftar" class="inline-flex h-9 items-center gap-2 rounded-[10px] bg-brand-orange px-4 text-[11px] font-bold text-black">
                        Daftar Ekstrakulikuler
                    </a>
                </div>
            </div>
        </div>

        {{-- Carousel Pagination Dots --}}
        <div class="absolute bottom-14 left-1/2 z-10 flex -translate-x-1/2 items-center gap-2">
            <template x-for="(slide, index) in slides" :key="index">
                <button
                    @click="activeSlide = index"
                    type="button"
                    :aria-label="'Slide ' + (index + 1)"
                    :class="activeSlide === index ? 'w-7 bg-white' : 'w-2.5 bg-[#acacac] hover:bg-white/70'"
                    class="h-[9px] rounded-full transition-all duration-300 cursor-pointer"
                ></button>
            </template>
        </div>
    </header>

    {{-- Stats Bar --}}
    <section class="bg-brand-dark py-4 md:py-5">
        <div class="mx-auto grid max-w-[1040px] grid-cols-1 divide-y divide-white/20 px-6 md:grid-cols-3 md:divide-x md:divide-y-0">
            <div class="flex items-baseline justify-center gap-3 py-3 md:py-0">
                <span class="font-display text-5xl md:text-[64px] font-bold leading-none text-brand-orange">86+</span>
                <span class="text-base md:text-[20px] font-bold text-[#c5c5c5]">Peserta Aktif</span>
            </div>
            <div class="flex items-baseline justify-center gap-3 py-3 md:py-0">
                <span class="font-display text-5xl md:text-[64px] font-bold leading-none text-brand-orange">10</span>
                <span class="text-base md:text-[20px] font-bold text-[#c5c5c5]">Pelatih/Pendamping</span>
            </div>
            <div class="flex items-baseline justify-center gap-3 py-3 md:py-0">
                <span class="font-display text-5xl md:text-[64px] font-bold leading-none text-brand-orange">2x</span>
                <span class="text-base md:text-[20px] font-bold text-[#c5c5c5]">Latihan per Pekan</span>
            </div>
        </div>
    </section>

    {{-- Section: Program Kami --}}
    <section id="program" class="mx-auto max-w-[1040px] px-6 py-20 md:py-24">
        <div class="flex flex-col justify-between gap-6 md:flex-row md:items-end">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[2.16px] text-brand-orange">
                    PROGRAM KAMI
                </p>
                <h2 class="mt-2 max-w-[320px] font-display text-4xl md:text-[40px] font-bold leading-[1.05] text-black">
                    LEBIH DARI SEKEDAR BERMAIN BOLA
                </h2>
            </div>
            <p class="max-w-[340px] text-[13px] font-bold leading-relaxed text-[#6e6e6e] md:text-right">
                Setiap sesi dirancang sesuai usia untuk membentuk fondasi teknik sekaligus karakter positif anak.
            </p>
        </div>

        <div class="mt-12 grid grid-cols-1 gap-8 md:grid-cols-3">
            {{-- Card 1 --}}
            <div class="group relative h-[190px] overflow-hidden rounded-[14px] shadow-md">
                <img src="{{ asset('images/home/program-1.png') }}" alt="Teknik Dasar" class="absolute inset-0 h-full w-full object-cover object-[50%_82%] transition duration-500 group-hover:scale-105">
                <div class="absolute inset-0 bg-black/40"></div>
                <div class="relative z-10 flex h-full flex-col justify-between p-6">
                    <div class="flex h-10 w-10 items-center justify-center rounded-[5px] border border-brand-orange bg-[#f0c396]">
                        <img src="{{ asset('images/home/icon-target.svg') }}" alt="" class="h-7 w-7">
                    </div>
                    <div>
                        <h3 class="font-display text-[20px] font-bold text-white">Teknik Dasar</h3>
                        <p class="mt-1 text-[11px] font-bold leading-snug text-white/95">
                            Kontrol bola, passing, dribbling, dan shooting melalui latihan progresif yang menyenangkan.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Card 2 --}}
            <div class="group relative h-[190px] overflow-hidden rounded-[14px] shadow-md">
                <img src="{{ asset('images/home/program-2.png') }}" alt="Perkembangan Terukur" class="absolute inset-0 h-full w-full object-cover object-[50%_80%] transition duration-500 group-hover:scale-105">
                <div class="absolute inset-0 bg-black/45"></div>
                <div class="relative z-10 flex h-full flex-col justify-between p-6">
                    <div class="flex h-10 w-10 items-center justify-center rounded-[5px] border border-brand-orange bg-[#f0c396]">
                        <img src="{{ asset('images/home/icon-graph.svg') }}" alt="" class="h-6 w-6 -rotate-90">
                    </div>
                    <div>
                        <h3 class="font-display text-[20px] font-bold text-white">Perkembangan Terukur</h3>
                        <p class="mt-1 text-[11px] font-bold leading-snug text-white/95">
                            Orang tua dapat memantau kehadiran, penilaian skill, dan catatan pelatih secara transparan.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Card 3 --}}
            <div class="group relative h-[190px] overflow-hidden rounded-[14px] shadow-md">
                <img src="{{ asset('images/home/program-3.png') }}" alt="Karakter & Tim" class="absolute inset-0 h-full w-full object-cover object-[50%_58%] transition duration-500 group-hover:scale-105">
                <div class="absolute inset-0 bg-black/40"></div>
                <div class="relative z-10 flex h-full flex-col justify-between p-6">
                    <div class="flex h-10 w-10 items-center justify-center rounded-[5px] border border-brand-orange bg-[#f0c396]">
                        <img src="{{ asset('images/home/icon-people.svg') }}" alt="" class="h-6 w-6">
                    </div>
                    <div>
                        <h3 class="font-display text-[20px] font-bold text-white">Karakter &amp; Tim</h3>
                        <p class="mt-1 text-[11px] font-bold leading-snug text-white/95">
                            Membangun disiplin, percaya diri, sportivitas, dan kemampuan bekerja sama.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Section: Untuk Orang Tua & Lokasi --}}
    <section id="keunggulan" class="bg-brand-dark">
        <div class="mx-auto grid max-w-[1440px] grid-cols-1 lg:grid-cols-2">
            {{-- Map Panel --}}
            <div class="relative h-[420px] lg:h-[704px] overflow-hidden">
                <img src="{{ asset('images/home/gmap.png') }}" alt="Peta Lokasi Silika Mini Soccer" class="h-full w-full object-cover">

                {{-- Google Maps Info Card Overlay --}}
                <div class="absolute left-6 top-6 w-[260px] md:w-[279px] overflow-hidden rounded-lg shadow-lg">
                    <img src="{{ asset('images/home/gmap-card.png') }}" alt="Silika Mini Soccer" class="w-full h-auto block">
                    <a href="https://maps.google.com/?cid=1009162068358845981"
                       target="_blank"
                       rel="noopener noreferrer"
                       aria-label="Buka Silika Mini Soccer di Google Maps"
                       class="absolute bottom-2.5 left-2.5 h-9 w-[153px] rounded-full"
                    ></a>
                </div>

                <img src="{{ asset('images/home/gmap-layers.png') }}" alt="" class="absolute bottom-4 left-6 h-10 w-10 rounded shadow">
                <img src="{{ asset('images/home/gmap-pegman.png') }}" alt="" class="absolute bottom-4 right-6 h-11 w-11 rounded-full shadow">
            </div>

            {{-- Parent Portal Info --}}
            <div class="flex flex-col justify-center px-8 py-16 md:px-16 lg:px-20">
                <p class="text-[10px] font-bold uppercase tracking-[1.71px] text-brand-orange">
                    UNTUK ORANG TUA
                </p>
                <h2 class="mt-2 max-w-[340px] font-display text-4xl md:text-[40px] font-bold leading-[1.05] text-white">
                    IKUTI SETIAP LANGKAH PERKEMBANGANNYA
                </h2>
                <p class="mt-6 max-w-[440px] text-[13px] font-bold leading-relaxed text-[#6e6e6e]">
                    Sistem informasi kami memberikan akses aman untuk memantau aktivitas anak tanpa membebani orang tua dengan data yang rumit.
                </p>

                <ul class="mt-10 space-y-6">
                    <li class="flex items-center gap-4">
                        <img src="{{ asset('images/home/icon-check.svg') }}" alt="" class="h-10 w-10 shrink-0">
                        <span class="text-base md:text-[20px] font-bold text-white">Riwayat kehadiran dan jadwal latihan</span>
                    </li>
                    <li class="flex items-center gap-4">
                        <img src="{{ asset('images/home/icon-check.svg') }}" alt="" class="h-10 w-10 shrink-0">
                        <span class="text-base md:text-[20px] font-bold text-white">Grafik perkembangan keterampilan</span>
                    </li>
                    <li class="flex items-center gap-4">
                        <img src="{{ asset('images/home/icon-check.svg') }}" alt="" class="h-10 w-10 shrink-0">
                        <span class="text-base md:text-[20px] font-bold text-white">Umpan balik langsung dari pelatih</span>
                    </li>
                    <li class="flex items-center gap-4">
                        <img src="{{ asset('images/home/icon-check.svg') }}" alt="" class="h-10 w-10 shrink-0">
                        <span class="text-base md:text-[20px] font-bold text-white">Informasi pertandingan dan pencapaian</span>
                    </li>
                </ul>
            </div>
        </div>
    </section>

    {{-- Section: Jadwal Latihan --}}
    <section id="jadwal" class="mx-auto max-w-[1140px] px-6 py-20">
        <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12">
            {{-- Left Title --}}
            <div class="lg:col-span-4 lg:border-r-2 lg:border-[#bdbdbd] lg:pr-8">
                <p class="text-[10px] font-bold uppercase tracking-[1.71px] text-brand-orange">
                    JADWAL LATIHAN
                </p>
                <h2 class="mt-2 font-display text-4xl md:text-[40px] font-bold leading-none text-black">
                    WAKTU LATIHAN
                </h2>
                <p class="mt-3 text-[13px] font-bold text-[#6e6e6e]">
                    Lapangan SDN Mampang 3, Depok
                </p>
            </div>

            {{-- Right Table --}}
            <div class="lg:col-span-8 overflow-x-auto shadow-sm">
                <table class="w-full min-w-[600px] border-collapse text-center font-display text-[11px] font-bold tracking-[1px]">
                    <thead>
                        <tr class="bg-brand-dark text-white">
                            <th class="py-3.5 px-4 border-r border-white/15">HARI / TANGGAL</th>
                            <th class="py-3.5 px-4 border-r border-white/15">WAKTU</th>
                            <th class="py-3.5 px-4 border-r border-white/15">KELOMPOK</th>
                            <th class="py-3.5 px-4 border-r border-white/15">SESI</th>
                            <th class="py-3.5 px-4">LOKASI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(isset($jadwal) && $jadwal->count() > 0)
                            @foreach($jadwal as $index => $j)
                                <tr class="{{ $index % 2 === 0 ? 'bg-[#bdbdbd] text-white' : 'bg-white text-black' }}">
                                    <td class="py-2.5 px-4 uppercase">{{ $j->tanggal->translatedFormat('l, d/m/Y') }}</td>
                                    <td class="py-2.5 px-4">{{ \Illuminate\Support\Str::substr($j->waktu_mulai, 0, 5) }}</td>
                                    <td class="py-2.5 px-4">{{ $j->kelompokUsia->nama ?? '-' }}</td>
                                    <td class="py-2.5 px-4 uppercase">{{ $j->materi ?? 'LATIHAN RUTIN' }}</td>
                                    <td class="py-2.5 px-4 uppercase">{{ $j->lokasi }}</td>
                                </tr>
                            @endforeach
                        @else
                            <tr class="bg-[#bdbdbd] text-white">
                                <td class="py-2.5 px-4">RABU, 04/11/2026</td>
                                <td class="py-2.5 px-4">19:00</td>
                                <td class="py-2.5 px-4">U-12</td>
                                <td class="py-2.5 px-4">TEKNIK DASAR</td>
                                <td class="py-2.5 px-4">LAPANGAN SDN MAMPANG 3</td>
                            </tr>
                            <tr class="bg-white text-black">
                                <td class="py-2.5 px-4">SABTU, 07/11/2026</td>
                                <td class="py-2.5 px-4">16:00</td>
                                <td class="py-2.5 px-4">U-10</td>
                                <td class="py-2.5 px-4">LATIHAN GABUNGAN</td>
                                <td class="py-2.5 px-4">LAPANGAN MINI SOCCER SILIKA PASPUT</td>
                            </tr>
                            <tr class="bg-[#bdbdbd] text-white">
                                <td class="py-2.5 px-4">SABTU, 14/11/2026</td>
                                <td class="py-2.5 px-4">16:00</td>
                                <td class="py-2.5 px-4">U-12</td>
                                <td class="py-2.5 px-4">DRIBBLING</td>
                                <td class="py-2.5 px-4">LAPANGAN MINI SOCCER SILIKA PASPUT</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    {{-- Section: CTA Pendaftaran --}}
    <section id="daftar" class="mx-auto max-w-[1140px] px-6 pb-20">
        <div class="relative flex flex-col items-start justify-between gap-6 overflow-hidden rounded-[25px] bg-brand-dark px-8 py-10 md:flex-row md:items-center md:px-10">
            {{-- Watermark Logo --}}
            <img
                src="{{ asset('images/home/logo.png') }}"
                alt=""
                aria-hidden="true"
                class="pointer-events-none absolute -right-10 -top-16 h-[320px] w-[320px] -rotate-[24deg] opacity-20 object-contain"
            >

            <div class="relative z-10 flex flex-col items-start gap-6 md:flex-row md:items-center">
                <img src="{{ asset('images/home/logo.png') }}" alt="Mampang 3 FC" class="h-20 w-20 md:h-[100px] md:w-[100px] shrink-0 object-contain">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[2.28px] text-brand-orange">
                        PENDAFTARAN PESERTA
                    </p>
                    <h2 class="mt-1 font-display text-3xl md:text-[40px] font-bold leading-none text-white">
                        SIAP BERGABUNG DENGAN TIM?
                    </h2>
                    <p class="mt-2 max-w-[560px] text-[13px] font-bold text-[#6e6e6e]">
                        Hubungi pengelola ekstrakurikuler untuk informasi pendaftaran dan jadwal latihan percobaan.
                    </p>
                </div>
            </div>

            <a href="https://wa.me/{{ config('app.admin_wa') }}?text=Halo%20Admin%20Mampang%203%20FC%2C%20saya%20ingin%20tanya%20informasi%20pendaftaran%20ekskul."
               target="_blank"
               rel="noopener noreferrer"
               class="relative z-10 inline-flex h-[42px] shrink-0 items-center gap-2.5 rounded-[10px] bg-brand-orange px-5 text-xs font-bold text-black shadow-md transition hover:brightness-105">
                <span>Hubungi Admin</span>
                <img src="{{ asset('images/home/icon-whatsapp.svg') }}" alt="" class="h-4 w-4">
            </a>
        </div>
    </section>

    {{-- Section: Dokumentasi Latihan --}}
    <section
        x-data="{ lightbox: null }"
        class="pb-16"
    >
        <div class="mx-auto max-w-[1140px] px-6 mb-8">
            <h2 class="font-display text-4xl md:text-[40px] font-bold text-black">
                DOKUMENTASI LATIHAN
            </h2>
        </div>

        {{-- Collage Grid --}}
        <div class="mx-auto grid max-w-[1440px] grid-cols-2 gap-1.5 sm:grid-cols-4 lg:grid-cols-5">
            @php
                $docs = [
                    'images/home/doc-1.png',
                    'images/home/doc-2.png',
                    'images/home/doc-3.png',
                    'images/home/doc-4.png',
                    'images/home/doc-5.png',
                    'images/home/doc-6.png',
                    'images/home/doc-7.png',
                    'images/home/doc-8.png',
                ];
            @endphp

            <div class="col-span-1 row-span-2 overflow-hidden">
                <img @click="lightbox = '{{ asset($docs[0]) }}'" src="{{ asset($docs[0]) }}" alt="Dokumentasi Latihan 1" class="h-full w-full cursor-pointer object-cover transition duration-300 hover:scale-105">
            </div>
            <div class="h-36 overflow-hidden">
                <img @click="lightbox = '{{ asset($docs[1]) }}'" src="{{ asset($docs[1]) }}" alt="Dokumentasi Latihan 2" class="h-full w-full cursor-pointer object-cover transition duration-300 hover:scale-105">
            </div>
            <div class="col-span-1 row-span-2 overflow-hidden">
                <img @click="lightbox = '{{ asset($docs[3]) }}'" src="{{ asset($docs[3]) }}" alt="Dokumentasi Latihan 3" class="h-full w-full cursor-pointer object-cover transition duration-300 hover:scale-105">
            </div>
            <div class="h-36 overflow-hidden">
                <img @click="lightbox = '{{ asset($docs[4]) }}'" src="{{ asset($docs[4]) }}" alt="Dokumentasi Latihan 4" class="h-full w-full cursor-pointer object-cover transition duration-300 hover:scale-105">
            </div>
            <div class="h-36 overflow-hidden">
                <img @click="lightbox = '{{ asset($docs[7]) }}'" src="{{ asset($docs[7]) }}" alt="Dokumentasi Latihan 5" class="h-full w-full cursor-pointer object-cover transition duration-300 hover:scale-105">
            </div>
            <div class="h-36 overflow-hidden">
                <img @click="lightbox = '{{ asset($docs[2]) }}'" src="{{ asset($docs[2]) }}" alt="Dokumentasi Latihan 6" class="h-full w-full cursor-pointer object-cover transition duration-300 hover:scale-105">
            </div>
            <div class="h-36 overflow-hidden">
                <img @click="lightbox = '{{ asset($docs[5]) }}'" src="{{ asset($docs[5]) }}" alt="Dokumentasi Latihan 7" class="h-full w-full cursor-pointer object-cover transition duration-300 hover:scale-105">
            </div>
            <div class="h-36 overflow-hidden">
                <img @click="lightbox = '{{ asset($docs[6]) }}'" src="{{ asset($docs[6]) }}" alt="Dokumentasi Latihan 8" class="h-full w-full cursor-pointer object-cover transition duration-300 hover:scale-105">
            </div>
        </div>

        {{-- Lightbox Modal --}}
        <div
            x-show="lightbox"
            x-transition
            x-cloak
            @click.self="lightbox = null"
            @keydown.escape.window="lightbox = null"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/85 p-4"
        >
            <button @click="lightbox = null" type="button" class="absolute right-6 top-6 text-white text-3xl font-bold hover:text-brand-orange cursor-pointer">&times;</button>
            <img :src="lightbox" alt="Preview Dokumentasi" class="max-h-[85vh] max-w-full rounded-xl shadow-2xl">
        </div>
    </section>

    {{-- Footer --}}
    <footer class="bg-brand-dark py-10 text-white">
        <div class="mx-auto flex max-w-[1280px] flex-col justify-between gap-8 px-6 md:flex-row md:items-center">
            <h2 class="font-display text-3xl md:text-[40px] font-bold leading-[1.05]">
                INGIN MENGETAHUI <span class="text-brand-orange tracking-wide">IKUTI SOSIAL</span><br>
                KAMI LEBIH LANJUT? <span class="text-brand-orange">MEDIA KAMI</span>
            </h2>

            <div class="flex flex-col gap-4">
                <div class="flex flex-wrap items-center gap-6">
                    <a href="https://instagram.com/mampang3fc" target="_blank" rel="noopener noreferrer" class="flex items-center gap-3 transition hover:text-brand-orange">
                        <span class="relative inline-block h-10 w-10 shrink-0">
                            <img src="{{ asset('images/home/icon-ig-1.svg') }}" alt="" class="absolute inset-0 h-full w-full">
                            <img src="{{ asset('images/home/icon-ig-2.svg') }}" alt="" class="absolute inset-0 h-full w-full">
                            <img src="{{ asset('images/home/icon-ig-3.svg') }}" alt="" class="absolute inset-[13%] h-[74%] w-[74%]">
                        </span>
                        <span class="font-display text-3xl md:text-[40px] font-bold leading-none">@mampang3fc</span>
                    </a>

                    <span class="hidden h-10 w-[1px] bg-white/25 sm:inline-block"></span>

                    <a href="https://tiktok.com/@mampang3fc" target="_blank" rel="noopener noreferrer" class="flex items-center gap-3 transition hover:text-brand-orange">
                        <img src="{{ asset('images/home/icon-tiktok.svg') }}" alt="" class="h-9 w-9 shrink-0">
                        <span class="font-display text-3xl md:text-[40px] font-bold leading-none">@mampang3fc</span>
                    </a>
                </div>

                <p class="text-[13px] font-bold text-[#6e6e6e]">
                    &copy; {{ date('Y') }} SDN Mampang 3 Football Club. Platform informasi ekstrakurikuler sekolah.
                </p>
            </div>
        </div>
    </footer>

</body>
</html>
