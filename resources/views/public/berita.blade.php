<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berita - Mampang 3 FC</title>
    <link rel="icon" type="image/png" href="{{ asset('images/home/logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/public.js'])
</head>
<body class="relative min-h-screen overflow-x-hidden bg-brand-orange font-sans text-black antialiased">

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
                <div class="font-display text-xl md:text-2xl font-bold leading-none text-black">MAMPANG 3</div>
                <div class="mt-0.5 text-[10px] font-bold text-[#6b6b6b]">Football Academy</div>
                <div class="mt-1 h-[1px] w-[101px] bg-black/40"></div>
            </div>
        </a>

        <a href="{{ route('home') }}"
           class="inline-flex h-[39px] items-center gap-1.5 rounded-[10px] bg-white px-3.5 shadow-[2px_7px_13.9px_-2px_rgba(0,0,0,0.85),inset_0px_0px_4px_1px_rgba(0,0,0,0.75)] transition hover:scale-[1.03]">
            <img src="{{ asset('images/murid/icon-home.svg') }}" alt="" class="h-3.5 w-3.5">
            <span class="font-display text-xs font-bold tracking-[-0.24px] text-[#00b2ff]">Halaman Utama</span>
        </a>
    </header>

    @php
        $items = $informasi->map(function ($item) {
            return [
                'id' => $item->id,
                'judul' => $item->judul,
                'slug' => $item->slug,
                'kategori' => strtolower($item->kategori ?? 'umum'),
                'kategori_label' => ucfirst($item->kategori ?? 'Umum'),
                'tanggal' => optional($item->published_at)->format('d/m/Y') ?? $item->created_at->format('d/m/Y'),
                'penulis' => $item->creator->name ?? 'Admin',
                'gambar' => $item->gambar ? asset('storage/' . $item->gambar) : null,
                'ringkasan' => Str::limit(strip_tags($item->konten), 100),
                'konten' => $item->konten,
                'url' => route('public.berita.detail', $item->slug),
            ];
        })->values();
    @endphp

    <main
        x-data="{
            search: '',
            filter: 'semua',
            page: 1,
            perPage: 2,
            selected: null,
            items: @js($items),
            get filtered() {
                const q = this.search.trim().toLowerCase();
                return this.items.filter(i => {
                    const matchCat = this.filter === 'semua' || i.kategori === this.filter;
                    const matchQ = !q || i.judul.toLowerCase().includes(q) || i.ringkasan.toLowerCase().includes(q);
                    return matchCat && matchQ;
                });
            },
            get totalPages() {
                return Math.max(1, Math.ceil(this.filtered.length / this.perPage));
            },
            get paged() {
                const start = (this.page - 1) * this.perPage;
                return this.filtered.slice(start, start + this.perPage);
            },
            setFilter(f) {
                this.filter = f;
                this.page = 1;
            }
        }"
        class="relative z-10 mx-auto max-w-[1440px] px-5 pb-12 md:px-10"
    >
        <h1 class="font-display text-4xl sm:text-5xl md:text-[64px] font-bold leading-none text-black mb-6">
            TEMUI BERITA KAMI
        </h1>

        <div class="grid grid-cols-1 gap-8 lg:grid-cols-12 lg:items-start">
            {{-- Left Sidebar: Search + Filter + News List --}}
            <aside class="lg:col-span-5 xl:col-span-4 rounded-[15px] bg-black/35 p-5 shadow-[inset_0px_0px_13.5px_0px_rgba(0,0,0,0.61)] backdrop-blur-sm">
                <div class="flex h-12 items-center rounded-[12px] bg-white px-4 shadow-inner">
                    <img src="{{ asset('images/murid/icon-search.svg') }}" alt="" class="h-5 w-5 opacity-50">
                    <input
                        type="text"
                        x-model="search"
                        @input="page = 1"
                        placeholder="Cari Berita & Info terbaru"
                        class="ml-3 w-full bg-transparent text-sm font-medium text-black placeholder:text-black/40 outline-none"
                    >
                </div>

                <h2 class="mt-5 text-xl md:text-2xl font-bold text-white">
                    Berita terbaru Mampang 3
                </h2>

                <div class="mt-3 grid grid-cols-3 gap-2">
                    <button type="button" @click="setFilter('semua')" :class="filter === 'semua' ? 'bg-brand-orange text-white' : 'bg-white text-black'" class="h-10 rounded-[14px] text-xs md:text-sm font-bold shadow transition cursor-pointer">Semua</button>
                    <button type="button" @click="setFilter('umum')" :class="filter === 'umum' ? 'bg-brand-orange text-white' : 'bg-white text-black'" class="h-10 rounded-[14px] text-xs md:text-sm font-bold shadow transition cursor-pointer">Umum</button>
                    <button type="button" @click="setFilter('pertandingan')" :class="filter === 'pertandingan' ? 'bg-brand-orange text-white' : 'bg-white text-black'" class="h-10 rounded-[14px] text-xs md:text-sm font-bold shadow transition cursor-pointer">Pertandingan</button>
                </div>

                <div class="mt-5 space-y-4 min-h-[340px]">
                    <template x-for="item in paged" :key="item.id">
                        <button
                            type="button"
                            @click="selected = item"
                            :class="selected && selected.id === item.id ? 'ring-2 ring-brand-orange' : ''"
                            class="flex w-full items-start gap-3.5 rounded-[15px] bg-brand-dark p-4 text-left transition hover:ring-2 hover:ring-brand-orange cursor-pointer"
                        >
                            <div :class="item.kategori === 'pertandingan' ? 'bg-[#f1c8ff]' : 'bg-[#f0f096]'" class="flex h-14 w-14 shrink-0 items-center justify-center rounded-[5px]">
                                <template x-if="item.kategori === 'pertandingan'">
                                    <span class="relative inline-flex h-7 w-7 items-center justify-center">
                                        <img src="{{ asset('images/murid/icon-trophy-1.svg') }}" alt="" class="h-6 w-4">
                                        <img src="{{ asset('images/murid/icon-trophy-2.svg') }}" alt="" class="absolute top-0.5 h-2.5 w-6">
                                    </span>
                                </template>
                                <template x-if="item.kategori !== 'pertandingan'">
                                    <img src="{{ asset('images/murid/icon-bell.svg') }}" alt="" class="h-7 w-7">
                                </template>
                            </div>

                            <div class="min-w-0 flex-1">
                                <h3 class="truncate text-base md:text-lg font-bold text-white" x-text="item.judul"></h3>
                                <div class="mt-1 flex items-center gap-3 text-[11px] text-white/60">
                                    <span class="inline-flex items-center gap-1">
                                        <img src="{{ asset('images/murid/icon-folder.svg') }}" alt="" class="h-3.5 w-3.5">
                                        <span x-text="item.kategori_label"></span>
                                    </span>
                                    <span class="inline-flex items-center gap-1">
                                        <img src="{{ asset('images/murid/icon-calendar.svg') }}" alt="" class="h-3.5 w-3.5">
                                        <span x-text="item.tanggal"></span>
                                    </span>
                                </div>
                                <p class="mt-1.5 line-clamp-2 text-xs text-white/85" x-text="item.ringkasan"></p>
                            </div>
                        </button>
                    </template>

                    <div x-show="paged.length === 0" x-cloak class="rounded-[15px] bg-brand-dark/80 p-8 text-center text-sm font-semibold text-white/70">
                        Belum ada berita untuk filter ini.
                    </div>
                </div>

                <div class="mt-4 flex items-center justify-center gap-3">
                    <template x-for="p in totalPages" :key="p">
                        <button type="button" @click="page = p" :class="page === p ? 'text-brand-orange font-bold' : 'text-white/60 hover:text-white'" class="text-xl cursor-pointer" x-text="p"></button>
                    </template>
                </div>
            </aside>

            {{-- Right Panel: Reader --}}
            <section class="lg:col-span-7 xl:col-span-8 min-h-[540px] rounded-[15px] bg-white p-6 md:p-10 shadow-xl flex flex-col justify-center">
                {{-- Empty State --}}
                <div x-show="!selected" class="flex flex-col items-center justify-center text-center py-16">
                    <img src="{{ asset('images/home/logo.png') }}" alt="Mampang 3 FC" class="h-28 w-28 object-contain">
                    <p class="mt-6 max-w-md text-sm md:text-base font-bold text-black">
                        Cari Berita yang ingin kamu baca dan nanti akan muncul di halaman sini lengkapnya
                    </p>
                </div>

                {{-- Selected Article --}}
                <article x-show="selected" x-cloak class="space-y-5">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="rounded-md bg-brand-orange/15 px-3 py-1 text-xs font-bold uppercase text-brand-orange" x-text="selected?.kategori_label"></span>
                        <span class="text-xs font-semibold text-gray-500" x-text="(selected?.tanggal || '') + ' • ' + (selected?.penulis || '')"></span>
                    </div>

                    <h2 class="font-sans text-2xl md:text-3xl font-bold leading-snug text-black" x-text="selected?.judul"></h2>

                    <template x-if="selected?.gambar">
                        <img :src="selected.gambar" :alt="selected.judul" class="w-full max-h-[380px] rounded-xl object-cover">
                    </template>

                    <div class="whitespace-pre-line text-sm md:text-base leading-relaxed text-gray-800" x-text="selected?.konten"></div>

                    <div class="pt-4 border-t border-gray-100">
                        <a :href="selected?.url" class="text-xs font-bold text-brand-orange hover:underline">Buka halaman penuh &rarr;</a>
                    </div>
                </article>
            </section>
        </div>
    </main>

</body>
</html>
