@extends('layouts.admin')

@section('title', 'Informasi & Berita')
@section('page-title', 'INFORMASI / BERITA')

@section('content')
    <div class="mb-6 px-2">
        <p class="text-[10px] font-bold uppercase tracking-[2.16px] text-[#f28c28]">
            {{ now()->locale('id')->translatedFormat('l, d F Y') }}
        </p>
        <h2 class="mt-1 font-display text-4xl font-bold leading-tight text-black">
            Informasi
        </h2>
        <p class="mt-1 text-[13px] font-bold text-[#6e6e6e]">
            Buat dan kelola pengumuman untuk orang tua.
        </p>
    </div>

    <div class="rounded-[16px] bg-[#1c211e] p-5 sm:p-8 shadow-lg">
        <div class="mb-6 inline-flex items-center gap-4 rounded-[16px] bg-white px-6 py-4 shadow-sm">
            <div class="flex h-12 w-12 items-center justify-center rounded-[12px] border border-lime-500/30 bg-lime-200/60 text-lime-700">
                <svg class="h-6 w-6" width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                </svg>
            </div>
            <div class="flex items-baseline gap-2">
                <span class="font-display text-4xl font-extrabold leading-none text-black">
                    {{ $informasi->total() }}
                </span>
                <span class="text-xs font-bold text-[#6e6e6e]">
                    Total Informasi
                </span>
            </div>
        </div>

        <div class="rounded-[16px] bg-white p-5 sm:p-8 shadow-sm">
            <div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <form method="GET" action="{{ route('admin.informasi.index') }}" class="flex flex-1 flex-wrap items-center gap-3">
                    <div class="relative w-full sm:w-72">
                        <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Cari judul informasi..."
                            class="w-full rounded-[10px] border border-gray-200 bg-white py-2.5 pl-10 pr-4 text-xs font-medium text-gray-800 placeholder:text-gray-400 focus:border-[#f28c28] focus:outline-none"
                        >
                    </div>

                    <select
                        name="kategori"
                        onchange="this.form.submit()"
                        class="w-full rounded-[10px] border border-gray-200 bg-white px-4 py-2.5 text-xs font-semibold text-gray-700 focus:border-[#f28c28] focus:outline-none sm:w-44"
                    >
                        <option value="">Semua Kategori</option>
                        <option value="umum" {{ request('kategori') === 'umum' ? 'selected' : '' }}>Umum</option>
                        <option value="pertandingan" {{ request('kategori') === 'pertandingan' ? 'selected' : '' }}>Pertandingan</option>
                        <option value="pengumuman" {{ request('kategori') === 'pengumuman' ? 'selected' : '' }}>Pengumuman</option>
                        <option value="jadwal" {{ request('kategori') === 'jadwal' ? 'selected' : '' }}>Jadwal</option>
                    </select>

                    @if(request('search') || request('kategori'))
                        <a
                            href="{{ route('admin.informasi.index') }}"
                            class="text-xs font-semibold text-gray-400 transition hover:text-[#f28c28]"
                        >
                            Reset
                        </a>
                    @endif
                </form>

                <a
                    href="{{ route('admin.informasi.create') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-[10px] bg-[#f28c28] px-5 py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-[#d97719]"
                >
                    <svg class="h-4 w-4" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                    </svg>
                    <span>Tambah Info</span>
                </a>
            </div>

            <hr class="mb-5 border-gray-200">

            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left text-xs">
                    <thead>
                        <tr class="border-b border-gray-200 text-[10px] font-bold uppercase tracking-wider text-gray-400">
                            <th class="py-3 pr-4">
                                <span class="border-r border-gray-200 pr-4">Judul Informasi</span>
                            </th>
                            <th class="px-4 py-3">
                                <span class="border-r border-gray-200 pr-4">Kategori</span>
                            </th>
                            <th class="px-4 py-3">
                                <span class="border-r border-gray-200 pr-4">Dibuat</span>
                            </th>
                            <th class="px-4 py-3">
                                <span class="border-r border-gray-200 pr-4">Deskripsi</span>
                            </th>
                            <th class="px-4 py-3">
                                <span class="border-r border-gray-200 pr-4">Status</span>
                            </th>
                            <th class="py-3 pl-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white">
                        @forelse($informasi as $info)
                            <tr class="transition-colors hover:bg-gray-50/80">
                                <td class="py-3.5 pr-4 font-bold text-gray-900">
                                    {{ \Illuminate\Support\Str::limit($info->judul, 42) }}
                                </td>

                                <td class="px-4 py-3.5 font-semibold text-gray-700">
                                    {{ ucfirst($info->kategori) }}
                                </td>

                                <td class="px-4 py-3.5 font-semibold text-gray-700">
                                    {{ $info->created_at->format('d/m/Y') }}
                                </td>

                                <td class="px-4 py-3.5 font-medium text-gray-600">
                                    {{ \Illuminate\Support\Str::limit(strip_tags($info->isi ?? $info->konten ?? $info->deskripsi ?? '-'), 45) }}
                                </td>

                                <td class="px-4 py-3.5">
                                    @if($info->is_published)
                                        <span class="inline-flex rounded-[6px] bg-emerald-100 px-3 py-1 text-[10px] font-bold text-emerald-700">
                                            Terbit
                                        </span>
                                    @else
                                        <span class="inline-flex rounded-[6px] bg-amber-100 px-3 py-1 text-[10px] font-bold text-amber-700">
                                            Draft
                                        </span>
                                    @endif
                                </td>

                                <td class="py-3.5 pl-4">
                                    <div class="flex items-center gap-2.5">
                                        <a
                                            href="{{ route('admin.informasi.edit', $info->id) }}"
                                            title="Edit Informasi"
                                            class="flex h-8 w-8 items-center justify-center rounded-[10px] bg-[#bfe3ff] text-black shadow-[0_3px_6px_rgba(0,0,0,0.14),inset_0_2px_3px_rgba(255,255,255,0.85),inset_0_-2px_4px_rgba(0,0,0,0.12)] transition-transform hover:scale-105 active:scale-95"
                                        >
                                            <svg class="h-4 w-4" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"/>
                                                <path d="m15 5 4 4"/>
                                            </svg>
                                        </a>

                                        <form method="POST" action="{{ route('admin.informasi.destroy', $info->id) }}" onsubmit="return confirm('Yakin hapus informasi?');">
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                title="Hapus Informasi"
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
                                <td colspan="6" class="py-10 text-center text-xs font-medium text-gray-400">
                                    Tidak ada informasi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($informasi->hasPages())
                <div class="mt-6 flex flex-col items-center justify-between gap-3 border-t border-gray-100 pt-4 text-xs text-gray-400 sm:flex-row">
                    <span>
                        Halaman {{ $informasi->currentPage() }} dari {{ $informasi->lastPage() }}
                    </span>
                    <div>
                        {{ $informasi->withQueryString()->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection