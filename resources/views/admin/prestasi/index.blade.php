@extends('layouts.admin')

@section('title', 'Prestasi')
@section('page-title', 'PRESTASI')

@section('content')
    <div class="mb-6 px-2">
        <p class="text-[10px] font-bold uppercase tracking-[2.16px] text-[#f28c28]">
            {{ now()->locale('id')->translatedFormat('l, d F Y') }}
        </p>
        <h2 class="mt-1 font-display text-4xl font-bold leading-tight text-black">
            Prestasi
        </h2>
        <p class="mt-1 text-[13px] font-bold text-[#6e6e6e]">
            Catat penghargaan dan pencapaian siswa.
        </p>
    </div>

    <div class="rounded-[16px] bg-[#1c211e] p-5 sm:p-8 shadow-lg">
        <div class="mb-6 inline-flex items-center gap-4 rounded-[16px] bg-white px-6 py-4 shadow-sm">
            <div class="flex h-12 w-12 items-center justify-center rounded-[12px] border border-purple-500/25 bg-[#f1c8ff] text-[#7f1ca6] shadow-[inset_2px_0_4px_rgba(0,0,0,0.12)]">
                <svg class="h-6 w-6" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/>
                    <path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/>
                    <path d="M4 22h16"/>
                    <path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"/>
                    <path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"/>
                    <path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"/>
                </svg>
            </div>
            <div class="flex items-baseline gap-2">
                <span class="font-display text-4xl font-extrabold leading-none text-black">
                    {{ $prestasi->total() }}
                </span>
                <span class="text-xs font-bold text-[#6e6e6e]">
                    Prestasi
                </span>
            </div>
        </div>

        <div class="rounded-[16px] bg-white p-5 sm:p-8 shadow-sm">
            <div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <form method="GET" action="{{ route('admin.prestasi.index') }}" class="flex flex-1 flex-wrap items-center gap-3">
                    <div class="relative w-full sm:w-72">
                        <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Cari data siswa..."
                            class="w-full rounded-[10px] border border-gray-200 bg-white py-2.5 pl-10 pr-4 text-xs font-medium text-gray-800 placeholder:text-gray-400 focus:border-[#f28c28] focus:outline-none"
                        >
                    </div>

                    <select
                        name="tingkat"
                        onchange="this.form.submit()"
                        class="w-full rounded-[10px] border border-gray-200 bg-white px-4 py-2.5 text-xs font-semibold text-gray-700 focus:border-[#f28c28] focus:outline-none sm:w-44"
                    >
                        <option value="">Semua Tingkat</option>
                        <option value="sekolah" {{ request('tingkat') === 'sekolah' ? 'selected' : '' }}>Sekolah</option>
                        <option value="kecamatan" {{ request('tingkat') === 'kecamatan' ? 'selected' : '' }}>Kecamatan</option>
                        <option value="kota" {{ request('tingkat') === 'kota' ? 'selected' : '' }}>Kota</option>
                        <option value="provinsi" {{ request('tingkat') === 'provinsi' ? 'selected' : '' }}>Provinsi</option>
                        <option value="nasional" {{ request('tingkat') === 'nasional' ? 'selected' : '' }}>Nasional</option>
                        <option value="internasional" {{ request('tingkat') === 'internasional' ? 'selected' : '' }}>Internasional</option>
                    </select>

                    @if(request('search') || request('tingkat'))
                        <a
                            href="{{ route('admin.prestasi.index') }}"
                            class="text-xs font-semibold text-gray-400 transition hover:text-[#f28c28]"
                        >
                            Reset
                        </a>
                    @endif
                </form>

                <a
                    href="{{ route('admin.prestasi.create') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-[10px] bg-[#f28c28] px-5 py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-[#d97719]"
                >
                    <svg class="h-4 w-4" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                    </svg>
                    <span>Tambah Data</span>
                </a>
            </div>

            <hr class="mb-5 border-gray-200">

            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left text-xs">
                    <thead>
                        <tr class="border-b border-gray-200 text-[10px] font-bold uppercase tracking-wider text-gray-400">
                            <th class="py-3 pr-4">
                                <span class="border-r border-gray-200 pr-4">Nama Siswa</span>
                            </th>
                            <th class="px-4 py-3">
                                <span class="border-r border-gray-200 pr-4">Pencapaian</span>
                            </th>
                            <th class="px-4 py-3">
                                <span class="border-r border-gray-200 pr-4">Kegiatan</span>
                            </th>
                            <th class="px-4 py-3">
                                <span class="border-r border-gray-200 pr-4">Tanggal</span>
                            </th>
                            <th class="px-4 py-3">
                                <span class="border-r border-gray-200 pr-4">Gender</span>
                            </th>
                            <th class="px-4 py-3">
                                <span class="border-r border-gray-200 pr-4">Tingkat</span>
                            </th>
                            <th class="py-3 pl-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white">
                        @forelse($prestasi as $p)
                            <tr class="transition-colors hover:bg-gray-50/80">
                                <td class="py-3.5 pr-4">
                                    <div class="flex items-center gap-3">
                                        @if($p->siswa && $p->siswa->foto)
                                            <img
                                                src="{{ asset('storage/' . $p->siswa->foto) }}"
                                                alt="{{ $p->siswa->nama }}"
                                                class="h-9 w-9 shrink-0 rounded-full object-cover ring-1 ring-gray-200"
                                            >
                                        @elseif($p->foto)
                                            <img
                                                src="{{ asset('storage/' . $p->foto) }}"
                                                alt="{{ $p->nama_prestasi }}"
                                                class="h-9 w-9 shrink-0 rounded-full object-cover ring-1 ring-gray-200"
                                            >
                                        @else
                                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#1c211e] font-display text-sm font-bold text-[#f28c28]">
                                                {{ strtoupper(substr($p->siswa ? $p->siswa->nama : 'T', 0, 1)) }}
                                            </div>
                                        @endif
                                        <span class="font-bold text-gray-900">
                                            {{ $p->siswa ? $p->siswa->nama : 'Tim Mampang 3 FC' }}
                                        </span>
                                    </div>
                                </td>

                                <td class="px-4 py-3.5 font-semibold text-gray-700">
                                    {{ \Illuminate\Support\Str::limit($p->nama_prestasi, 28) }}
                                </td>

                                <td class="px-4 py-3.5 font-semibold text-gray-700">
                                    {{ $p->penyelenggara ?? '-' }}
                                </td>

                                <td class="px-4 py-3.5 font-semibold text-gray-700">
                                    {{ $p->tanggal->format('d/m/Y') }}
                                </td>

                                <td class="px-4 py-3.5 font-semibold text-gray-700">
                                    @if($p->siswa)
                                        {{ $p->siswa->jenis_kelamin === 'laki-laki' ? 'Laki - Laki' : 'Perempuan' }}
                                    @else
                                        -
                                    @endif
                                </td>

                                <td class="px-4 py-3.5">
                                    <span class="inline-flex rounded-[6px] bg-amber-100/80 px-3 py-1 text-[10px] font-bold text-[#f28c28]">
                                        {{ ucfirst($p->tingkat) }}
                                    </span>
                                </td>

                                <td class="py-3.5 pl-4">
                                    <div class="flex items-center gap-2.5">
                                        <a
                                            href="{{ route('admin.prestasi.edit', $p->id) }}"
                                            title="Edit Prestasi"
                                            class="flex h-8 w-8 items-center justify-center rounded-[10px] bg-[#bfe3ff] text-black shadow-[0_3px_6px_rgba(0,0,0,0.14),inset_0_2px_3px_rgba(255,255,255,0.85),inset_0_-2px_4px_rgba(0,0,0,0.12)] transition-transform hover:scale-105 active:scale-95"
                                        >
                                            <svg class="h-4 w-4" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"/>
                                                <path d="m15 5 4 4"/>
                                            </svg>
                                        </a>

                                        <form method="POST" action="{{ route('admin.prestasi.destroy', $p->id) }}" onsubmit="return confirm('Yakin hapus prestasi?');">
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                title="Hapus Prestasi"
                                                class="flex h-8 w-8 cursor-pointer items-center justify-center rounded-[10px] bg-[#ffbdbd] text-black shadow-[0_3px_6px_rgba(0,0,0,0.14),inset_0_2px_3px_rgba(255,255,255,0.85),inset_0_-2px_4px_rgba(0,0,0,0.12)] transition-transform hover:scale-105 active:scale-95"
                                            >
                                                <svg class="h-4 w-4" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M3 6h18"/>
                                                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/>
                                                    <path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                                                    <line x1="10" y1="11" x2="10" y2="17"/>
                                                    <line x1="14" y1="11" x2="14" y2="17"/>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-10 text-center text-xs font-medium text-gray-400">
                                    Tidak ada prestasi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($prestasi->hasPages())
                <div class="mt-6 flex flex-col items-center justify-between gap-3 border-t border-gray-100 pt-4 text-xs text-gray-400 sm:flex-row">
                    <span>
                        Halaman {{ $prestasi->currentPage() }} dari {{ $prestasi->lastPage() }}
                    </span>
                    <div>
                        {{ $prestasi->withQueryString()->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection