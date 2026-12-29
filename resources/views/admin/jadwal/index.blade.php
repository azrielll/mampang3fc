@extends('layouts.admin')

@section('title', 'Jadwal Latihan')
@section('page-title', 'JADWAL LATIHAN')

@section('content')
    <div class="mb-6 px-2">
        <p class="text-[10px] font-bold uppercase tracking-[2.16px] text-[#f28c28]">
            {{ now()->locale('id')->translatedFormat('l, d F Y') }}
        </p>
        <h2 class="mt-1 font-display text-4xl font-bold leading-tight text-black">
            Jadwal Latihan
        </h2>
        <p class="mt-1 text-[13px] font-bold text-[#6e6e6e]">
            Atur jadwal tampil di halaman utama serta sesi latihan untuk presensi.
        </p>
    </div>

    {{-- Card: Kelola Jadwal Halaman Utama (#jadwal) --}}
    <div class="mb-6 rounded-[16px] bg-white p-5 sm:p-8 shadow-sm">
        <div class="mb-4 flex flex-col gap-1 border-b border-gray-200 pb-4">
            <span class="text-[10px] font-bold uppercase tracking-[2px] text-[#f28c28]">TAMPILAN PUBLIK (#JADWAL)</span>
            <h3 class="font-display text-2xl font-bold text-black">Jadwal Rutin Halaman Utama</h3>
            <p class="text-xs font-medium text-[#6e6e6e]">
                Data ini langsung ditampilkan pada tabel <strong>Waktu Latihan</strong> di halaman utama dan halaman <code>/jadwal</code> (Hari, Waktu, Lokasi).
            </p>
        </div>

        {{-- Form Tambah Baris Baru --}}
        <form method="POST" action="{{ route('admin.jadwal-rutin.store') }}" class="mb-5 grid grid-cols-1 gap-3 md:grid-cols-12 md:items-end">
            @csrf
            <div class="md:col-span-3">
                <label class="mb-1 block text-[11px] font-bold uppercase tracking-wider text-gray-600">Hari</label>
                <input
                    type="text"
                    name="hari"
                    placeholder="Contoh: RABU"
                    required
                    class="w-full rounded-[10px] border border-gray-200 bg-gray-50 px-3.5 py-2 text-xs font-semibold text-gray-800 focus:border-[#f28c28] focus:bg-white focus:outline-none"
                >
            </div>
            <div class="md:col-span-2">
                <label class="mb-1 block text-[11px] font-bold uppercase tracking-wider text-gray-600">Waktu</label>
                <input
                    type="text"
                    name="waktu"
                    placeholder="Contoh: 19:00"
                    required
                    class="w-full rounded-[10px] border border-gray-200 bg-gray-50 px-3.5 py-2 text-xs font-semibold text-gray-800 focus:border-[#f28c28] focus:bg-white focus:outline-none"
                >
            </div>
            <div class="md:col-span-5">
                <label class="mb-1 block text-[11px] font-bold uppercase tracking-wider text-gray-600">Lokasi</label>
                <input
                    type="text"
                    name="lokasi"
                    placeholder="Contoh: LAPANGAN SDN MAMPANG 3"
                    required
                    class="w-full rounded-[10px] border border-gray-200 bg-gray-50 px-3.5 py-2 text-xs font-semibold text-gray-800 focus:border-[#f28c28] focus:bg-white focus:outline-none"
                >
            </div>
            <div class="md:col-span-2">
                <button
                    type="submit"
                    class="w-full rounded-[10px] bg-[#f28c28] px-4 py-2 text-xs font-bold text-white shadow-sm transition hover:bg-[#d97719] cursor-pointer"
                >
                    + Tambah
                </button>
            </div>
        </form>

        {{-- Daftar Baris Jadwal Rutin (Edit Inline & Hapus) --}}
        <div class="space-y-2.5">
            @forelse($jadwalRutin ?? [] as $jr)
                <div class="flex flex-col gap-2 rounded-[12px] border border-gray-200 bg-gray-50/60 p-3 md:flex-row md:items-center">
                    <form method="POST" action="{{ route('admin.jadwal-rutin.update', $jr->id) }}" class="grid flex-1 grid-cols-1 gap-2 md:grid-cols-12 md:items-center">
                        @csrf
                        @method('PUT')
                        <div class="md:col-span-3">
                            <input
                                type="text"
                                name="hari"
                                value="{{ $jr->hari }}"
                                required
                                class="w-full rounded-[8px] border border-gray-200 bg-white px-3 py-1.5 text-xs font-bold text-[#1c211e] uppercase focus:border-[#f28c28] focus:outline-none"
                            >
                        </div>
                        <div class="md:col-span-2">
                            <input
                                type="text"
                                name="waktu"
                                value="{{ $jr->waktu }}"
                                required
                                class="w-full rounded-[8px] border border-gray-200 bg-white px-3 py-1.5 text-xs font-semibold text-gray-800 focus:border-[#f28c28] focus:outline-none"
                            >
                        </div>
                        <div class="md:col-span-5">
                            <input
                                type="text"
                                name="lokasi"
                                value="{{ $jr->lokasi }}"
                                required
                                class="w-full rounded-[8px] border border-gray-200 bg-white px-3 py-1.5 text-xs font-medium text-gray-800 uppercase focus:border-[#f28c28] focus:outline-none"
                            >
                        </div>
                        <div class="md:col-span-2">
                            <button
                                type="submit"
                                class="w-full rounded-[8px] bg-[#1c211e] px-3 py-1.5 text-xs font-bold text-white transition hover:bg-black cursor-pointer"
                            >
                                Simpan
                            </button>
                        </div>
                    </form>
                    <form method="POST" action="{{ route('admin.jadwal-rutin.destroy', $jr->id) }}" onsubmit="return confirm('Hapus baris jadwal halaman utama ini?');">
                        @csrf
                        @method('DELETE')
                        <button
                            type="submit"
                            class="w-full rounded-[8px] bg-rose-50 px-3 py-1.5 text-xs font-bold text-rose-600 transition hover:bg-rose-600 hover:text-white cursor-pointer md:w-auto"
                        >
                            Hapus
                        </button>
                    </form>
                </div>
            @empty
                <p class="rounded-[12px] bg-gray-50 py-5 text-center text-xs font-semibold text-gray-400">
                    Belum ada jadwal rutin khusus. Halaman utama sementara menampilkan jadwal default (RABU &amp; SABTU).
                </p>
            @endforelse
        </div>
    </div>

    <div class="rounded-t-[16px] bg-[#1c211e] p-5 sm:p-8 shadow-lg">
        {{-- Stat Card: Sesi Bulan ini --}}
        <div class="mb-6 inline-flex items-center gap-4 rounded-[16px] bg-white px-6 py-4 shadow-sm">
            <div class="flex h-12 w-12 items-center justify-center rounded-[12px] border border-[#f28c28]/30 bg-[#f28c28]/15 text-[#f28c28]">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
            <div class="flex items-baseline gap-2">
                <span class="font-display text-4xl font-extrabold leading-none text-black">
                    {{ $jadwal->total() }}
                </span>
                <span class="text-xs font-bold text-[#6e6e6e]">
                    Sesi Bulan ini
                </span>
            </div>
        </div>

        {{-- White Inner Card --}}
        <div class="rounded-[16px] bg-white p-5 sm:p-8 shadow-sm">
            {{-- Filter & Action Bar --}}
            <div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <form method="GET" action="{{ route('admin.jadwal.index') }}" class="flex flex-1 flex-wrap items-center gap-3">
                    <div class="relative w-full sm:w-72">
                        <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Cari sesi latihan..."
                            class="w-full rounded-[10px] border border-gray-200 bg-white py-2.5 pl-10 pr-4 text-xs font-medium text-gray-800 placeholder:text-gray-400 focus:border-[#f28c28] focus:outline-none"
                        >
                    </div>

                    <select
                        name="status"
                        onchange="this.form.submit()"
                        class="w-full rounded-[10px] border border-gray-200 bg-white px-4 py-2.5 text-xs font-semibold text-gray-700 focus:border-[#f28c28] focus:outline-none sm:w-48"
                    >
                        <option value="">Semua Latihan</option>
                        <option value="terjadwal" {{ request('status') === 'terjadwal' ? 'selected' : '' }}>Terjadwal</option>
                        <option value="berlangsung" {{ request('status') === 'berlangsung' ? 'selected' : '' }}>Berlangsung</option>
                        <option value="selesai" {{ request('status') === 'selesai' ? 'selected' : '' }}>Selesai</option>
                        <option value="dibatalkan" {{ request('status') === 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>

                    @if(request('search') || request('status'))
                        <a
                            href="{{ route('admin.jadwal.index') }}"
                            class="text-xs font-semibold text-gray-400 transition hover:text-[#f28c28]"
                        >
                            Reset
                        </a>
                    @endif
                </form>

                <a
                    href="{{ route('admin.jadwal.create') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-[10px] bg-[#f28c28] px-5 py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-[#d97719]"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                    </svg>
                    <span>Tambah Latihan</span>
                </a>
            </div>

            <hr class="mb-5 border-gray-200">

            {{-- Table --}}
            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left text-xs">
                    <thead>
                        <tr class="border-b border-gray-200 text-[10px] font-bold uppercase tracking-wider text-gray-400">
                            <th class="py-3 pr-4">
                                <span class="border-r border-gray-200 pr-4">Hari / Tanggal</span>
                            </th>
                            <th class="px-4 py-3">
                                <span class="border-r border-gray-200 pr-4">Waktu</span>
                            </th>
                            <th class="px-4 py-3">
                                <span class="border-r border-gray-200 pr-4">Kelompok</span>
                            </th>
                            <th class="px-4 py-3">
                                <span class="border-r border-gray-200 pr-4">Lokasi</span>
                            </th>
                            <th class="px-4 py-3">
                                <span class="border-r border-gray-200 pr-4">Sesi</span>
                            </th>
                            <th class="py-3 pl-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($jadwal as $j)
                            <tr class="transition hover:bg-gray-50/70">
                                <td class="py-3.5 pr-4 font-bold text-[#1c211e]">
                                    {{ $j->tanggal->locale('id')->translatedFormat('l, d M Y') }}
                                </td>
                                <td class="px-4 py-3.5 font-semibold text-gray-700">
                                    {{ $j->waktu_mulai }} - {{ $j->waktu_selesai }}
                                </td>
                                <td class="px-4 py-3.5">
                                    <span class="inline-flex rounded-[6px] bg-gray-100 px-2.5 py-1 text-[10px] font-bold text-gray-700">
                                        {{ $j->kelompokUsia->nama ?? '-' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 font-medium text-gray-700">
                                    {{ $j->lokasi }}
                                </td>
                                <td class="px-4 py-3.5 font-medium text-gray-600">
                                    {{ $j->materi ?? '-' }}
                                </td>
                                <td class="py-3.5 pl-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <a
                                            href="{{ route('admin.jadwal.edit', $j->id) }}"
                                            title="Edit"
                                            class="rounded-lg bg-amber-50 p-2 text-amber-700 transition hover:bg-[#f28c28] hover:text-white"
                                        >
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                        </a>
                                        <form method="POST" action="{{ route('admin.jadwal.destroy', $j->id) }}" onsubmit="return confirm('Yakin hapus jadwal?');">
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                title="Hapus"
                                                class="cursor-pointer rounded-lg bg-rose-50 p-2 text-rose-600 transition hover:bg-rose-600 hover:text-white"
                                            >
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-12 text-center text-sm text-gray-400">
                                    Belum ada jadwal latihan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($jadwal->hasPages())
                <div class="mt-6">
                    {{ $jadwal->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
