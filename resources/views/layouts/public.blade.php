<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Mampang 3 FC')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/home/logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700;800&family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/public.js'])
    @yield('head')
</head>
<body class="flex min-h-screen flex-col bg-brand-canvas font-sans text-black antialiased selection:bg-brand-orange selection:text-black">

    {{-- Top Navigation --}}
    <header x-data="{ mobileMenu: false }" class="sticky top-0 z-40 bg-brand-dark shadow-md">
        <nav class="mx-auto flex max-w-[1440px] items-center justify-between px-5 py-3 md:px-8">
            <a href="{{ route('home') }}" class="flex items-center gap-3.5">
                <img src="{{ asset('images/home/logo.png') }}" alt="Logo Mampang 3 FC" class="h-12 w-12 object-contain">
                <div>
                    <div class="font-display text-xl font-bold leading-none tracking-wide text-white">
                        MAMPANG 3
                    </div>
                    <div class="mt-0.5 text-[10px] font-bold text-[#e9e9e9]">
                        Football Academy
                    </div>
                </div>
            </a>

            {{-- Desktop Links --}}
            <div class="hidden lg:flex items-center gap-9">
                <a href="{{ route('home') }}" class="text-sm font-bold transition {{ request()->routeIs('home') ? 'text-brand-orange' : 'text-white hover:text-brand-orange' }}">
                    Beranda
                </a>
                <a href="{{ route('public.jadwal') }}" class="text-sm font-bold transition {{ request()->routeIs('public.jadwal') ? 'text-brand-orange' : 'text-white hover:text-brand-orange' }}">
                    Jadwal
                </a>
                <a href="{{ route('public.pertandingan') }}" class="text-sm font-bold transition {{ request()->routeIs('public.pertandingan') ? 'text-brand-orange' : 'text-white hover:text-brand-orange' }}">
                    Pertandingan
                </a>
                <a href="{{ route('public.berita') }}" class="text-sm font-bold transition {{ request()->routeIs('public.berita*') ? 'text-brand-orange' : 'text-white hover:text-brand-orange' }}">
                    Berita
                </a>
                <a href="{{ route('public.prestasi') }}" class="text-sm font-bold transition {{ request()->routeIs('public.prestasi') ? 'text-brand-orange' : 'text-white hover:text-brand-orange' }}">
                    Prestasi
                </a>
            </div>

            {{-- Desktop Action Buttons --}}
            <div class="hidden lg:flex items-center gap-3">
                <a href="{{ route('public.pemain.search') }}"
                   class="inline-flex h-[38px] items-center gap-1.5 rounded-[10px] bg-white px-3 shadow-[inset_0px_0px_4px_1px_rgba(0,0,0,0.5)] transition hover:scale-[1.02]">
                    <img src="{{ asset('images/home/icon-lihat-murid.svg') }}" alt="" class="h-3.5 w-3.5">
                    <span class="font-display text-xs font-bold tracking-[-0.24px] text-[#00b2ff]">Lihat Murid</span>
                </a>

                <a href="{{ route('login') }}"
                   class="inline-flex h-[38px] items-center gap-2 rounded-[10px] bg-brand-orange px-4 text-xs font-bold text-black shadow transition hover:brightness-105">
                    <span>Masuk</span>
                </a>
            </div>

            {{-- Mobile Menu Toggle --}}
            <button @click="mobileMenu = !mobileMenu" type="button" aria-label="Toggle Menu" class="lg:hidden rounded-lg bg-white/10 p-2 text-white">
                <svg x-show="!mobileMenu" class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                <svg x-show="mobileMenu" x-cloak class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </nav>

        {{-- Mobile Drawer --}}
        <div x-show="mobileMenu" x-transition x-cloak class="border-t border-white/10 bg-brand-dark px-5 py-4 text-white lg:hidden">
            <div class="flex flex-col gap-3 text-sm font-bold">
                <a href="{{ route('home') }}" class="py-1 hover:text-brand-orange">Beranda</a>
                <a href="{{ route('public.jadwal') }}" class="py-1 hover:text-brand-orange">Jadwal</a>
                <a href="{{ route('public.pertandingan') }}" class="py-1 hover:text-brand-orange">Pertandingan</a>
                <a href="{{ route('public.berita') }}" class="py-1 hover:text-brand-orange">Berita</a>
                <a href="{{ route('public.prestasi') }}" class="py-1 hover:text-brand-orange">Prestasi</a>
                <div class="flex flex-wrap gap-3 pt-2 border-t border-white/10">
                    <a href="{{ route('public.pemain.search') }}" class="inline-flex h-9 items-center gap-1.5 rounded-[10px] bg-white px-3 font-display text-xs font-bold text-[#00b2ff]">
                        <img src="{{ asset('images/home/icon-lihat-murid.svg') }}" alt="" class="h-3.5 w-3.5">
                        Lihat Murid
                    </a>
                    <a href="{{ route('login') }}" class="inline-flex h-9 items-center rounded-[10px] bg-brand-orange px-4 text-xs font-bold text-black">
                        Masuk
                    </a>
                </div>
            </div>
        </div>
    </header>

    {{-- Main Content --}}
    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-brand-dark py-10 text-white mt-16">
        <div class="mx-auto flex max-w-[1280px] flex-col justify-between gap-8 px-6 md:flex-row md:items-center">
            <h2 class="font-display text-3xl md:text-[36px] font-bold leading-[1.05]">
                INGIN MENGETAHUI <span class="text-brand-orange tracking-wide">IKUTI SOSIAL</span><br>
                KAMI LEBIH LANJUT? <span class="text-brand-orange">MEDIA KAMI</span>
            </h2>

            <div class="flex flex-col gap-4">
                <div class="flex flex-wrap items-center gap-6">
                    <a href="https://instagram.com/mampang3fc" target="_blank" rel="noopener noreferrer" class="flex items-center gap-3 transition hover:text-brand-orange">
                        <span class="relative inline-block h-9 w-9 shrink-0">
                            <img src="{{ asset('images/home/icon-ig-1.svg') }}" alt="" class="absolute inset-0 h-full w-full">
                            <img src="{{ asset('images/home/icon-ig-2.svg') }}" alt="" class="absolute inset-0 h-full w-full">
                            <img src="{{ asset('images/home/icon-ig-3.svg') }}" alt="" class="absolute inset-[13%] h-[74%] w-[74%]">
                        </span>
                        <span class="font-display text-2xl md:text-[32px] font-bold leading-none">@mampang3fc</span>
                    </a>

                    <span class="hidden h-8 w-[1px] bg-white/25 sm:inline-block"></span>

                    <a href="https://tiktok.com/@mampang3fc" target="_blank" rel="noopener noreferrer" class="flex items-center gap-3 transition hover:text-brand-orange">
                        <img src="{{ asset('images/home/icon-tiktok.svg') }}" alt="" class="h-8 w-8 shrink-0">
                        <span class="font-display text-2xl md:text-[32px] font-bold leading-none">@mampang3fc</span>
                    </a>
                </div>

                <p class="text-[13px] font-bold text-[#6e6e6e]">
                    &copy; {{ date('Y') }} SDN Mampang 3 Football Club. Platform informasi ekstrakurikuler sekolah.
                </p>
            </div>
        </div>
    </footer>

    @yield('scripts')
</body>
</html>
