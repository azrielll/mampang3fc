<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Admin') - Mampang 3 FC</title>
    <link rel="icon" type="image/png" href="{{ asset('images/home/logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/public.js'])
    @stack('styles')
</head>
<body class="min-h-screen bg-[#d9d9d9] font-sans text-black antialiased" x-data="{ sidebarOpen: false, profileOpen: false }">

    <div class="flex min-h-screen">
        {{-- Mobile Sidebar Backdrop --}}
        <div
            x-show="sidebarOpen"
            x-cloak
            @click="sidebarOpen = false"
            class="fixed inset-0 z-40 bg-black/50 lg:hidden"
        ></div>

        {{-- Sidebar --}}
        <aside
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
            class="fixed inset-y-0 left-0 z-50 flex w-[280px] shrink-0 flex-col bg-[#1c211e] border-r-[6px] border-[#f28c28] transition-transform duration-200 lg:static"
        >
            {{-- Brand --}}
            <div class="flex items-center gap-3.5 px-6 pt-5 pb-6">
                <a href="{{ route('home') }}" class="flex items-center gap-3.5">
                    <img src="{{ asset('images/home/logo.png') }}" alt="Logo Mampang 3 FC" class="h-14 w-14 object-contain">
                    <div>
                        <div class="font-display text-2xl font-bold leading-none text-white tracking-wide">MAMPANG 3</div>
                        <div class="mt-1 text-[10px] font-light text-[#e9e9e9] tracking-wide">Football Academy</div>
                        <div class="mt-1.5 h-px w-24 bg-[#f28c28]/70"></div>
                    </div>
                </a>
            </div>

            {{-- Navigation --}}
            <nav class="flex-1 space-y-1.5 px-4 py-2 overflow-y-auto">
                @php
                    $navItems = [
                        [
                            'label' => 'Dashboard',
                            'route' => 'admin.dashboard',
                            'active' => request()->routeIs('admin.dashboard'),
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>',
                        ],
                        [
                            'label' => 'Data Siswa',
                            'route' => 'admin.siswa.index',
                            'active' => request()->routeIs('admin.siswa.*'),
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>',
                        ],
                        [
                            'label' => 'Data Pelatih',
                            'route' => 'admin.pelatih.index',
                            'active' => request()->routeIs('admin.pelatih.*'),
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>',
                        ],
                        [
                            'label' => 'Jadwal Latihan',
                            'route' => 'admin.jadwal.index',
                            'active' => request()->routeIs('admin.jadwal.*'),
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>',
                        ],
                        [
                            'label' => 'Absensi',
                            'route' => 'admin.presensi.index',
                            'active' => request()->routeIs('admin.presensi.*'),
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>',
                        ],
                        [
                            'label' => 'Informasi',
                            'route' => 'admin.informasi.index',
                            'active' => request()->routeIs('admin.informasi.*'),
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>',
                        ],
                        [
                            'label' => 'Prestasi',
                            'route' => 'admin.prestasi.index',
                            'active' => request()->routeIs('admin.prestasi.*'),
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>',
                        ],
                        [
                            'label' => 'Akses',
                            'route' => 'admin.akses.index',
                            'active' => request()->routeIs('admin.akses.*'),
                            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>',
                        ],
                    ];
                @endphp

                @foreach($navItems as $item)
                    <a
                        href="{{ route($item['route']) }}"
                        class="relative flex items-center gap-3.5 rounded-[10px] px-4 py-3 text-[13px] transition-colors {{ $item['active'] ? 'font-bold text-white' : 'font-normal text-[#6e6e6e] hover:text-white hover:bg-white/5' }}"
                        @if($item['active'])
                            style="background-image: linear-gradient(136deg, rgba(113, 65, 18, 0.55) 40%, rgba(101, 101, 101, 0.05) 95%);"
                        @endif
                    >
                        @if($item['active'])
                            <span class="absolute -left-4 top-1/2 h-7 w-1.5 -translate-y-1/2 rounded-r bg-[#f28c28]"></span>
                        @endif
                        <svg class="h-5 w-5 shrink-0 {{ $item['active'] ? 'text-[#f28c28]' : 'text-[#6e6e6e]' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            {!! $item['icon'] !!}
                        </svg>
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </nav>

            {{-- Bottom Link to Public Site --}}
            <div class="border-t border-white/10 p-4">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-xs font-medium text-[#9a9a9a] hover:bg-white/5 hover:text-white transition-colors">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    <span>Lihat Halaman Publik</span>
                </a>
            </div>
        </aside>

        {{-- Main Content Area --}}
        <div class="flex flex-1 flex-col min-w-0">
            {{-- TopBar --}}
            <header class="px-4 sm:px-8">
                <div class="flex h-[76px] items-center justify-between rounded-b-[15px] bg-white px-6 shadow-[0px_4px_4px_rgba(0,0,0,0.12)]">
                    <div class="flex items-center gap-4">
                        <button
                            type="button"
                            @click="sidebarOpen = true"
                            class="rounded-lg p-2 text-gray-600 hover:bg-gray-100 lg:hidden cursor-pointer"
                            aria-label="Buka menu"
                        >
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                        </button>
                        <h1 class="font-display text-2xl font-bold tracking-wide text-black uppercase">
                            @yield('page-title', 'DASHBOARD')
                        </h1>
                    </div>

                    {{-- User Profile & Logout --}}
                    <div class="relative flex items-center gap-3">
                        <span class="hidden sm:inline text-[13px] font-bold text-[#f28c28]">
                            {{ auth()->user()->name }}
                        </span>
                        <button
                            type="button"
                            @click="profileOpen = !profileOpen"
                            class="flex items-center gap-2 rounded-full p-1 hover:bg-gray-100 transition-colors cursor-pointer"
                        >
                            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-[#1c211e] font-display text-lg font-bold text-[#f28c28]">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                            <svg class="h-4 w-4 text-gray-600 transition-transform" :class="profileOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        {{-- Dropdown --}}
                        <div
                            x-show="profileOpen"
                            x-cloak
                            @click.outside="profileOpen = false"
                            class="absolute right-0 top-14 z-30 w-44 rounded-[15px] bg-white py-2 shadow-lg ring-1 ring-black/5"
                        >
                            <div class="border-b border-gray-100 px-4 py-2">
                                <p class="text-xs font-bold text-gray-900 truncate">{{ auth()->user()->name }}</p>
                                <p class="text-[11px] text-gray-500 capitalize">{{ auth()->user()->role }}</p>
                            </div>
                            <a href="{{ route('admin.password.edit') }}" class="flex w-full items-center justify-between px-4 py-2.5 text-left text-xs font-semibold text-gray-700 hover:bg-gray-50">
                                <span>Ganti Password</span>
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                                </svg>
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="flex w-full items-center justify-between px-4 py-2.5 text-left text-xs font-semibold text-rose-600 hover:bg-rose-50 cursor-pointer">
                                    <span>Keluar</span>
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            {{-- Page Body --}}
            <main class="flex-1 px-4 pt-6 pb-8 sm:px-8">
                @if(session('success'))
                    <div class="mb-4 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm font-medium text-emerald-800">
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="mb-4 rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm font-medium text-rose-800">
                        {{ session('error') }}
                    </div>
                @endif
                @if(session('warning'))
                    <div class="mb-4 rounded-xl bg-amber-50 border border-amber-200 px-4 py-3 text-sm font-medium text-amber-800">
                        {{ session('warning') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
