<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $siswa->nama }} - Mampang 3 FC</title>
    <link rel="icon" type="image/png" href="{{ asset('images/home/logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/public.js'])
</head>
<body class="relative min-h-screen overflow-x-hidden bg-[#121212] font-sans text-white antialiased">

    {{-- Diagonal Orange Accent Background --}}
    <div class="pointer-events-none fixed inset-0 z-0 overflow-hidden">
        <div class="absolute -right-32 -bottom-32 h-[75%] w-[60%] -skew-x-12 bg-gradient-to-tl from-brand-orange/85 via-[#8a4d12]/70 to-transparent"></div>
        <img src="{{ asset('images/murid/tiger-watermark.png') }}" alt="" class="absolute left-[14%] top-[24%] w-[950px] max-w-none -rotate-[3.24deg] opacity-10">
    </div>

    {{-- TopBar --}}
    <header class="relative z-10 mx-auto flex max-w-[1440px] items-center justify-between px-5 pt-4 pb-6 md:px-10">
        <a href="{{ route('home') }}" class="flex items-center gap-3.5">
            <img src="{{ asset('images/home/logo.png') }}" alt="Logo Mampang 3 FC" class="h-14 w-14 md:h-[74px] md:w-[74px] object-contain">
            <div>
                <div class="font-display text-xl md:text-2xl font-bold leading-none text-white">MAMPANG 3</div>
                <div class="mt-0.5 text-[10px] font-bold text-[#c5c5c5]">Football Academy</div>
                <div class="mt-1 h-[1px] w-[101px] bg-white/40"></div>
            </div>
        </a>

        <a href="{{ route('home') }}"
           class="inline-flex h-[39px] items-center gap-1.5 rounded-[10px] bg-white px-3.5 shadow-[2px_7px_13.9px_-2px_rgba(0,0,0,0.85),inset_0px_0px_4px_1px_rgba(0,0,0,0.75)] transition hover:scale-[1.03]">
            <img src="{{ asset('images/murid/icon-home.svg') }}" alt="" class="h-3.5 w-3.5">
            <span class="font-display text-xs font-bold tracking-[-0.24px] text-[#00b2ff]">Halaman Utama</span>
        </a>
    </header>

    {{-- Main Profile Card --}}
    <main x-data="{ tab: 'profil' }" class="relative z-10 mx-auto max-w-[1320px] px-5 pb-12 md:px-10">
        <div class="rounded-[20px] border border-white/10 bg-white/10 p-5 md:p-8 shadow-2xl backdrop-blur-md">
            <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">

                {{-- Left Column: Photo + Status & Notes --}}
                <div class="space-y-5 lg:col-span-4">
                    <div class="relative aspect-square w-full overflow-hidden rounded-[15px] bg-white shadow-lg">
                        @if($siswa->foto)
                            <img src="{{ asset('storage/' . $siswa->foto) }}" alt="{{ $siswa->nama }}" class="h-full w-full object-cover">
                        @else
                            <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-brand-dark to-[#2f3732] font-display text-8xl font-bold text-brand-orange">
                                {{ strtoupper(substr($siswa->nama, 0, 1)) }}
                            </div>
                        @endif

                        {{-- Gender Badge --}}
                        <span class="absolute bottom-3 right-3 flex h-9 w-9 items-center justify-center rounded-md text-lg font-bold text-white shadow {{ $siswa->jenis_kelamin === 'perempuan' ? 'bg-pink-500' : 'bg-[#0095ff]' }}">
                            {{ $siswa->jenis_kelamin === 'perempuan' ? '♀' : '♂' }}
                        </span>
                    </div>

                    {{-- Attendance & Coach Note Card --}}
                    <div class="rounded-[15px] bg-white p-4 text-black shadow-lg">
                        <div class="flex items-center justify-between gap-2">
                            <span class="rounded-lg bg-[#f0c396] px-3 py-1.5 text-xs font-bold text-black">
                                {{ now()->format('d / m / Y') }}
                            </span>
                            <span class="rounded-lg bg-[#b8f7b8] px-4 py-1.5 text-xs font-bold text-[#156d15]">
                                {{ ucfirst($siswa->status ?? 'Aktif') }}
                            </span>
                        </div>

                        @php
                            $latestNote = $siswa->penilaian->sortByDesc('created_at')->first()?->keterangan;
                        @endphp
                        <div class="mt-3 flex items-start gap-3 rounded-xl bg-[#fff3a1] p-3.5 text-xs font-semibold leading-relaxed text-black/85">
                            <svg class="h-6 w-6 shrink-0 text-black/70" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                            <p>{{ $latestNote ?: 'Terus semangat berlatih dan jaga kekompakan tim di setiap sesi latihan!' }}</p>
                        </div>
                    </div>
                </div>

                {{-- Right Column: Name, Tabs, White Content Card --}}
                <div class="lg:col-span-8 flex flex-col">
                    <div class="border-b border-white/25 pb-3">
                        <h1 class="font-sans text-3xl md:text-4xl font-bold text-white">{{ $siswa->nama }}</h1>
                    </div>

                    {{-- Tabs + Cari Button --}}
                    <div class="mt-5 flex flex-wrap items-center justify-between gap-4">
                        <div class="flex items-center gap-6 border-b border-white/20">
                            <button
                                type="button"
                                @click="tab = 'profil'"
                                :class="tab === 'profil' ? 'border-b-2 border-white text-white font-bold' : 'text-white/50 hover:text-white'"
                                class="pb-2 text-base md:text-lg transition cursor-pointer"
                            >
                                Profil
                            </button>
                            <button
                                type="button"
                                @click="tab = 'statistik'"
                                :class="tab === 'statistik' ? 'border-b-2 border-white text-white font-bold' : 'text-white/50 hover:text-white'"
                                class="pb-2 text-base md:text-lg transition cursor-pointer"
                            >
                                Statistik
                            </button>
                            <button
                                type="button"
                                @click="tab = 'prestasi'"
                                :class="tab === 'prestasi' ? 'border-b-2 border-white text-white font-bold' : 'text-white/50 hover:text-white'"
                                class="pb-2 text-base md:text-lg transition cursor-pointer"
                            >
                                Prestasi
                            </button>
                        </div>

                        <a href="{{ route('public.pemain.search') }}"
                           class="inline-flex items-center gap-2 rounded-lg bg-white px-4 py-2 text-sm font-bold text-black shadow transition hover:bg-brand-orange">
                            <img src="{{ asset('images/murid/icon-search.svg') }}" alt="" class="h-4 w-4">
                            <span>Cari</span>
                        </a>
                    </div>

                    {{-- White Content Card --}}
                    <div class="mt-5 flex-1 rounded-[15px] bg-white p-6 md:p-8 text-black shadow-xl">

                        {{-- Tab: Profil --}}
                        <div x-show="tab === 'profil'" x-transition class="grid grid-cols-1 items-center gap-8 md:grid-cols-12">
                            <div class="space-y-5 md:col-span-7 text-sm md:text-base">
                                <div class="grid grid-cols-12 items-center gap-2">
                                    <span class="col-span-5 font-semibold text-gray-600">U-Code</span>
                                    <span class="col-span-7 font-bold text-black">: {{ $siswa->nis }}</span>
                                </div>
                                <div class="grid grid-cols-12 items-center gap-2">
                                    <span class="col-span-5 font-semibold text-gray-600">Kelompok Usia</span>
                                    <span class="col-span-7 font-bold text-black">: {{ $siswa->kelompokUsia->nama ?? '-' }}</span>
                                </div>
                                <div class="grid grid-cols-12 items-center gap-2">
                                    <span class="col-span-5 font-semibold text-gray-600">Posisi</span>
                                    <span class="col-span-7 font-bold text-black">: {{ $siswa->posisi ?? '-' }}</span>
                                </div>
                                <div class="grid grid-cols-12 items-center gap-2">
                                    <span class="col-span-5 font-semibold text-gray-600">Tanggal Bergabung</span>
                                    <span class="col-span-7 font-bold text-black">: {{ optional($siswa->created_at)->format('d/m/Y') ?? '-' }}</span>
                                </div>
                                <div class="grid grid-cols-12 items-center gap-2">
                                    <span class="col-span-5 font-semibold text-gray-600">Status</span>
                                    <span class="col-span-7">
                                        : <span class="ml-1 inline-block rounded-md bg-[#b8f7b8] px-2.5 py-0.5 text-xs font-bold text-[#156d15]">{{ ucfirst($siswa->status ?? 'Aktif') }}</span>
                                    </span>
                                </div>
                            </div>

                            {{-- Jersey --}}
                            <div class="flex justify-center md:col-span-5">
                                <div class="relative h-48 w-52">
                                    <img src="{{ asset('images/murid/jersey.png') }}" alt="Jersey" class="h-full w-full object-contain drop-shadow-md">
                                    <span class="absolute left-1/2 top-[34%] -translate-x-1/2 font-display text-3xl font-bold text-white">
                                        {{ $siswa->nomor_punggung ?? '-' }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        {{-- Tab: Statistik --}}
                        <div x-show="tab === 'statistik'" x-cloak x-transition>
                            <h2 class="font-display text-2xl font-bold uppercase text-black mb-4">Riwayat Jumlah Gol</h2>
                            @if($siswa->riwayatGol->count() > 0)
                                <div class="overflow-x-auto rounded-xl border border-gray-200">
                                    <table class="w-full border-collapse text-left text-sm">
                                        <thead>
                                            <tr class="bg-brand-dark font-display text-xs font-bold uppercase tracking-wider text-white">
                                                <th class="px-4 py-3">Event</th>
                                                <th class="px-4 py-3">Kategori</th>
                                                <th class="px-4 py-3 text-center">Jumlah Gol</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-100">
                                            @foreach($siswa->riwayatGol as $rg)
                                                <tr>
                                                    <td class="px-4 py-3 font-semibold text-black">{{ $rg->nama_event }}</td>
                                                    <td class="px-4 py-3 text-gray-600">{{ $rg->kategori ?? ($siswa->kelompokUsia->nama ?? '-') }}</td>
                                                    <td class="px-4 py-3 text-center font-display text-lg font-bold text-brand-orange">{{ $rg->jumlah_gol }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <p class="rounded-xl bg-gray-50 p-6 text-center text-sm font-semibold text-gray-500">
                                    Belum ada catatan riwayat gol.
                                </p>
                            @endif
                        </div>

                        {{-- Tab: Prestasi --}}
                        <div x-show="tab === 'prestasi'" x-cloak x-transition>
                            <h2 class="font-display text-2xl font-bold uppercase text-black mb-4">Daftar Prestasi</h2>
                            @if($siswa->prestasi->count() > 0)
                                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                    @foreach($siswa->prestasi as $p)
                                        <div class="rounded-xl border border-gray-200 bg-gray-50 p-4">
                                            <span class="inline-block rounded bg-brand-dark px-2 py-0.5 text-[11px] font-bold uppercase text-brand-orange">
                                                {{ ucfirst($p->tingkat) }}
                                            </span>
                                            <h3 class="mt-2 font-display text-xl font-bold text-black">{{ $p->nama_prestasi }}</h3>
                                            <p class="mt-1 text-xs font-semibold text-gray-500">
                                                {{ optional($p->tanggal)->format('d M Y') }} {{ $p->penyelenggara ? '• ' . $p->penyelenggara : '' }}
                                            </p>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="rounded-xl bg-gray-50 p-6 text-center text-sm font-semibold text-gray-500">
                                    Belum ada prestasi individu yang tercatat.
                                </p>
                            @endif
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </main>

</body>
</html>
