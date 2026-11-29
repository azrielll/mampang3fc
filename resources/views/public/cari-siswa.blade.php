<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lihat Murid - Mampang 3 FC</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/public.js'])
</head>
<body class="relative min-h-screen overflow-x-hidden bg-brand-orange font-sans text-black antialiased selection:bg-brand-dark selection:text-white">

    {{-- Background Diagonal White Shape + Tiger Watermark --}}
    <div class="pointer-events-none fixed inset-0 z-0 overflow-hidden">
        <img src="{{ asset('images/murid/bg-shape.png') }}" alt="" class="h-full w-full object-cover object-left-top">
        <img src="{{ asset('images/murid/tiger-watermark.png') }}" alt="" class="absolute left-[12%] top-[24%] w-[1100px] max-w-none -rotate-[3.24deg] opacity-20">
    </div>

    {{-- TopBar --}}
    <header class="relative z-10 mx-auto flex max-w-[1440px] items-center justify-between px-5 pt-4 pb-6 md:px-10">
        <a href="{{ route('home') }}" class="flex items-center gap-3.5">
            <img src="{{ asset('images/home/logo.png') }}" alt="Logo Mampang 3 FC" class="h-14 w-14 md:h-[74px] md:w-[74px] object-contain">
            <div>
                <div class="font-display text-xl md:text-2xl font-bold leading-none text-black">
                    MAMPANG 3
                </div>
                <div class="mt-0.5 text-[10px] font-bold text-[#6b6b6b]">
                    Football Academy
                </div>
                <div class="mt-1 h-[1px] w-[101px] bg-black/40"></div>
            </div>
        </a>

        <a href="{{ route('home') }}"
           class="inline-flex h-[39px] items-center gap-1.5 rounded-[10px] bg-white px-3.5 shadow-[2px_7px_13.9px_-2px_rgba(0,0,0,0.85),inset_0px_0px_4px_1px_rgba(0,0,0,0.75)] transition hover:scale-[1.03]">
            <img src="{{ asset('images/murid/icon-home.svg') }}" alt="" class="h-3.5 w-3.5">
            <span class="font-display text-xs font-bold tracking-[-0.24px] text-[#00b2ff]">Halaman Utama</span>
        </a>
    </header>

    {{-- Main Content --}}
    @php
        $infoItems = ($informasi ?? collect())->map(function ($item) {
            return [
                'id' => $item->id,
                'judul' => $item->judul,
                'slug' => $item->slug,
                'kategori' => strtolower($item->kategori ?? 'umum'),
                'kategori_label' => ucfirst($item->kategori ?? 'Umum'),
                'tanggal' => optional($item->published_at)->format('d/m/Y') ?? $item->created_at->format('d/m/Y'),
                'ringkasan' => Str::limit(strip_tags($item->konten), 110),
                'url' => route('public.berita.detail', $item->slug),
            ];
        })->values();
    @endphp

    <main
        x-data="{
            search: @js($query),
            infoFilter: 'semua',
            infoPage: 1,
            perPage: 2,
            infos: @js($infoItems),
            matchesStudent(nama, nis) {
                const q = this.search.trim().toLowerCase();
                if (!q) return true;
                return nama.toLowerCase().includes(q) || nis.toLowerCase().includes(q);
            },
            get filteredInfos() {
                if (this.infoFilter === 'semua') return this.infos;
                return this.infos.filter(i => i.kategori === this.infoFilter);
            },
            get totalPages() {
                return Math.max(1, Math.ceil(this.filteredInfos.length / this.perPage));
            },
            get pagedInfos() {
                const start = (this.infoPage - 1) * this.perPage;
                return this.filteredInfos.slice(start, start + this.perPage);
            },
            setFilter(f) {
                this.infoFilter = f;
                this.infoPage = 1;
            }
        }"
        class="relative z-10 mx-auto max-w-[1440px] px-5 pb-12 md:px-10"
    >
        <div class="grid grid-cols-1 gap-8 lg:grid-cols-12 lg:items-start">

            {{-- Left Column: Search + Student List --}}
            <section class="lg:col-span-7 xl:col-span-8">
                <h1 class="font-display text-4xl sm:text-5xl md:text-[64px] font-bold leading-none text-black">
                    TEMUI HARIMAU KECILMU
                </h1>

                {{-- SearchBar --}}
                <form method="GET" action="{{ route('public.pemain.search') }}" class="mt-5 max-w-[771px]">
                    <div class="relative flex h-[62px] md:h-[71px] items-center rounded-[15px] bg-white/60 px-6 shadow-[inset_0px_0px_13.5px_0px_rgba(0,0,0,0.61)] backdrop-blur-[2px]">
                        <img src="{{ asset('images/murid/icon-search.svg') }}" alt="" class="h-7 w-7 md:h-9 md:w-9 shrink-0 opacity-65">
                        <input
                            type="text"
                            name="q"
                            x-model="search"
                            value="{{ $query }}"
                            placeholder="Cari Nama lengkap / U-CODE"
                            class="ml-4 w-full bg-transparent font-display text-xl md:text-[24px] text-black placeholder:text-black/35 outline-none"
                        >
                        <button
                            x-show="search.length > 0"
                            x-cloak
                            @click.prevent="search = ''"
                            type="button"
                            class="ml-2 text-xs font-bold text-black/50 hover:text-black cursor-pointer"
                        >
                            Reset
                        </button>
                    </div>
                </form>

                {{-- Scrollable Student Cards Container --}}
                <div class="mt-7 max-h-[620px] overflow-y-auto rounded-[15px] p-3 md:p-5 shadow-[inset_0px_0px_13.5px_0px_rgba(0,0,0,0.22)]">
                    <div class="space-y-5">
                        @forelse($siswa as $s)
                            <a
                                href="{{ route('public.pemain.profil', $s->id) }}"
                                x-show="matchesStudent(@js($s->nama), @js((string) $s->nis))"
                                x-transition
                                class="group flex items-center justify-between gap-4 rounded-[15px] bg-white/55 p-4 md:px-6 md:py-4 shadow-[inset_0px_0px_13.5px_0px_rgba(0,0,0,0.61),inset_0px_4px_4px_0px_rgba(0,0,0,0.25)] backdrop-blur-[2px] transition hover:bg-white/80"
                            >
                                <div class="flex items-center gap-4 md:gap-6 min-w-0">
                                    {{-- Photo / Avatar --}}
                                    <div class="h-20 w-20 sm:h-28 sm:w-28 md:h-[132px] md:w-[132px] shrink-0 overflow-hidden rounded-[15px] bg-brand-dark shadow-[inset_0px_0px_13.5px_0px_rgba(0,0,0,0.61),inset_0px_4px_4px_0px_rgba(0,0,0,0.25)]">
                                        @if($s->foto)
                                            <img src="{{ asset('storage/' . $s->foto) }}" alt="{{ $s->nama }}" class="h-full w-full object-cover">
                                        @else
                                            <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-brand-dark to-[#2f3732] font-display text-4xl md:text-5xl font-bold text-brand-orange">
                                                {{ strtoupper(substr($s->nama, 0, 1)) }}
                                            </div>
                                        @endif
                                    </div>

                                    {{-- Name, NIS, Kelompok --}}
                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-baseline gap-x-2">
                                            <h2 class="truncate font-sans text-xl sm:text-2xl md:text-[32px] font-bold leading-tight text-black group-hover:text-brand-orange transition">
                                                {{ $s->nama }}
                                            </h2>
                                            <span class="font-display text-lg md:text-[24px] text-black/40">
                                                / {{ $s->nis }}
                                            </span>
                                        </div>
                                        <p class="mt-1 text-sm md:text-[16px] font-medium text-black">
                                            Kelompok {{ $s->kelompokUsia->nama ?? '-' }}
                                        </p>
                                        @if($s->posisi)
                                            <p class="mt-1 text-xs font-semibold text-black/60">
                                                {{ $s->posisi }}
                                            </p>
                                        @endif
                                    </div>
                                </div>

                                {{-- Jersey + Number --}}
                                <div class="relative h-20 w-22 sm:h-24 sm:w-28 md:h-[115px] md:w-[126px] shrink-0">
                                    <img src="{{ asset('images/murid/jersey.png') }}" alt="Jersey" class="h-full w-full object-contain drop-shadow">
                                    <span class="absolute left-1/2 top-[34%] -translate-x-1/2 font-display text-sm sm:text-base md:text-[18px] font-semibold text-white">
                                        {{ $s->nomor_punggung ?? '-' }}
                                    </span>
                                </div>
                            </a>
                        @empty
                            <div class="rounded-[15px] bg-white/70 p-10 text-center shadow-inner">
                                <p class="font-semibold text-black/70">Belum ada data murid aktif.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </section>

            {{-- Right Column: Info Terbaru + Informasi & Pengumuman --}}
            <aside class="space-y-6 lg:col-span-5 xl:col-span-4">
                {{-- Info Terbaru Banner --}}
                <a href="{{ route('public.berita') }}"
                   class="flex items-center gap-5 rounded-[15px] bg-brand-dark p-6 shadow-lg transition hover:brightness-110">
                    <img src="{{ asset('images/murid/icon-megaphone.svg') }}" alt="" class="h-16 w-16 md:h-20 md:w-20 shrink-0">
                    <div>
                        <h2 class="text-2xl md:text-[32px] font-bold leading-tight text-white">Info Terbaru</h2>
                        <p class="mt-1 text-sm md:text-[15px] leading-snug text-white/90">
                            Dapatkan informasi latihan, pertandingan, dan prestasi kami disini!
                        </p>
                    </div>
                </a>

                {{-- Informasi & Pengumuman Panel --}}
                <div class="rounded-[15px] bg-black/35 p-5 md:p-6 shadow-[inset_0px_0px_13.5px_0px_rgba(0,0,0,0.61)] backdrop-blur-sm">
                    <h2 class="text-2xl md:text-[30px] font-bold text-white">
                        Informasi &amp; Pengumuman
                    </h2>

                    {{-- Filter Pills --}}
                    <div class="mt-4 grid grid-cols-3 gap-2.5">
                        <button
                            type="button"
                            @click="setFilter('semua')"
                            :class="infoFilter === 'semua' ? 'bg-brand-orange text-white' : 'bg-white text-black hover:bg-white/90'"
                            class="h-11 rounded-[18px] text-sm md:text-base font-bold shadow-md transition cursor-pointer"
                        >
                            Semua
                        </button>
                        <button
                            type="button"
                            @click="setFilter('umum')"
                            :class="infoFilter === 'umum' ? 'bg-brand-orange text-white' : 'bg-white text-black hover:bg-white/90'"
                            class="h-11 rounded-[18px] text-sm md:text-base font-bold shadow-md transition cursor-pointer"
                        >
                            Umum
                        </button>
                        <button
                            type="button"
                            @click="setFilter('pertandingan')"
                            :class="infoFilter === 'pertandingan' ? 'bg-brand-orange text-white' : 'bg-white text-black hover:bg-white/90'"
                            class="h-11 rounded-[18px] text-sm md:text-base font-bold shadow-md transition cursor-pointer"
                        >
                            Pertandingan
                        </button>
                    </div>

                    {{-- Info Cards --}}
                    <div class="mt-5 space-y-4 min-h-[340px]">
                        <template x-for="item in pagedInfos" :key="item.id">
                            <a :href="item.url"
                               class="flex items-start gap-4 rounded-[15px] bg-brand-dark p-4 transition hover:ring-2 hover:ring-brand-orange">
                                {{-- Category Icon Box --}}
                                <div
                                    :class="item.kategori === 'pertandingan' ? 'bg-[#f1c8ff]' : 'bg-[#f0f096]'"
                                    class="flex h-14 w-14 md:h-[65px] md:w-[65px] shrink-0 items-center justify-center rounded-[5px] shadow-[inset_4px_0px_4px_0px_rgba(0,0,0,0.25)]"
                                >
                                    <template x-if="item.kategori === 'pertandingan'">
                                        <span class="relative inline-flex h-8 w-8 items-center justify-center">
                                            <img src="{{ asset('images/murid/icon-trophy-1.svg') }}" alt="" class="h-7 w-5">
                                            <img src="{{ asset('images/murid/icon-trophy-2.svg') }}" alt="" class="absolute top-1 h-3 w-7">
                                        </span>
                                    </template>
                                    <template x-if="item.kategori !== 'pertandingan'">
                                        <img src="{{ asset('images/murid/icon-bell.svg') }}" alt="" class="h-8 w-8">
                                    </template>
                                </div>

                                {{-- Card Text --}}
                                <div class="min-w-0 flex-1">
                                    <h3 class="truncate text-lg md:text-xl font-bold text-white" x-text="item.judul"></h3>
                                    <div class="mt-1 flex flex-wrap items-center gap-4 text-xs text-white/60">
                                        <span class="inline-flex items-center gap-1.5">
                                            <img src="{{ asset('images/murid/icon-folder.svg') }}" alt="" class="h-4 w-4">
                                            <span x-text="item.kategori_label"></span>
                                        </span>
                                        <span class="inline-flex items-center gap-1.5">
                                            <img src="{{ asset('images/murid/icon-calendar.svg') }}" alt="" class="h-4 w-4">
                                            <span x-text="item.tanggal"></span>
                                        </span>
                                    </div>
                                    <p class="mt-2 line-clamp-2 text-xs md:text-sm text-white/90" x-text="item.ringkasan"></p>
                                </div>
                            </a>
                        </template>

                        <div x-show="pagedInfos.length === 0" x-cloak class="rounded-[15px] bg-brand-dark/80 p-8 text-center text-sm font-semibold text-white/70">
                            Belum ada informasi untuk kategori ini.
                        </div>
                    </div>

                    {{-- Pagination Numbers --}}
                    <div class="mt-5 flex items-center justify-center gap-3">
                        <template x-for="page in totalPages" :key="page">
                            <button
                                type="button"
                                @click="infoPage = page"
                                :class="infoPage === page ? 'text-brand-orange font-bold' : 'text-white/60 hover:text-white'"
                                class="text-2xl transition cursor-pointer"
                                x-text="page"
                            ></button>
                        </template>
                    </div>
                </div>
            </aside>
        </div>
    </main>

</body>
</html>
