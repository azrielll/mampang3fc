@extends('layouts.admin')

@section('title', 'Hak Akses')
@section('page-title', 'HAK AKSES')

@section('content')
<div x-data="{
    selectedKey: '',
    selectedNama: '',
    selectedIds: [],
    allPelatihIds: @js($pelatihList->pluck('id')->values()),
    kepalaPelatihIds: @js($pelatihList->where('posisi', 'Kepala Pelatih')->pluck('id')->values()),
    pembinaKepalaIds: @js($pelatihList->whereIn('posisi', ['Pembina', 'Kepala Pelatih'])->pluck('id')->values()),
    selectAkses(key, nama) {
        this.selectedKey = key;
        this.selectedNama = nama;
        if (key === 'data_pelatih') {
            this.selectedIds = [...this.kepalaPelatihIds];
        } else if (key === 'informasi' || key === 'prestasi') {
            this.selectedIds = [...this.pembinaKepalaIds];
        } else {
            this.selectedIds = [...this.allPelatihIds];
        }
    },
    resetAkses() {
        this.selectedKey = '';
        this.selectedNama = '';
        this.selectedIds = [];
    },
    togglePelatih(id) {
        if (this.selectedIds.includes(id)) {
            this.selectedIds = this.selectedIds.filter(i => i !== id);
        } else {
            this.selectedIds.push(id);
        }
    }
}">

    {{-- Header --}}
    <div class="mb-6 px-1">
        <p class="text-xs font-bold tracking-widest text-[#f28c28] uppercase">
            {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y') }}
        </p>
        <h2 class="mt-1 font-display text-4xl font-bold leading-tight text-[#1c211e]">
            Hak Akses
        </h2>
        <p class="mt-0.5 text-sm font-medium text-[#6e6e6e]">
            Atur hak akses dari para pelatih
        </p>
    </div>

    {{-- Grid 2 Kolom --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">

        {{-- Kolom Kiri: Daftar Hak Akses --}}
        <div class="rounded-[15px] bg-white p-6 shadow-sm lg:col-span-7">
            <div class="border-b border-gray-200 pb-4">
                <h3 class="font-display text-2xl font-bold text-[#1c211e]">
                    Daftar Hak Akses
                </h3>
                <p class="mt-0.5 text-xs text-[#6e6e6e]">
                    Klik tombol Beri Akses untuk mengelola akun pelatih per modul
                </p>
            </div>

            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b border-gray-200 font-display text-xs font-bold tracking-wider text-[#6e6e6e] uppercase">
                            <th class="py-3 pr-3">Hak Akses</th>
                            <th class="px-3 py-3 text-center whitespace-nowrap">Jumlah Penerima</th>
                            <th class="py-3 pl-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                        @foreach($hakAksesList as $akses)
                            <tr class="transition-colors"
                                :class="selectedKey === '{{ $akses['key'] }}' ? 'bg-orange-50' : 'hover:bg-gray-50'">
                                
                                {{-- Ikon + Nama Modul --}}
                                <td class="py-3.5 pr-3">
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-gray-100 text-[#1c211e]"
                                             :class="selectedKey === '{{ $akses['key'] }}' ? 'bg-[#f28c28] text-white' : ''">
                                            @if($akses['key'] === 'data_siswa')
                                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                </svg>
                                            @elseif($akses['key'] === 'data_pelatih')
                                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                                </svg>
                                            @elseif($akses['key'] === 'jadwal_latihan')
                                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                </svg>
                                            @elseif($akses['key'] === 'absensi')
                                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                </svg>
                                            @elseif($akses['key'] === 'informasi')
                                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                                </svg>
                                            @else
                                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                                                </svg>
                                            @endif
                                        </div>
                                        <span class="font-bold text-[#1c211e]">
                                            {{ $akses['nama'] }}
                                        </span>
                                    </div>
                                </td>

                                {{-- Jumlah Akun --}}
                                <td class="px-3 py-3.5 text-center whitespace-nowrap">
                                    <span class="inline-flex items-center rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-[#1c211e]">
                                        {{ $akses['jumlah'] }} Akun
                                    </span>
                                </td>

                                {{-- Tombol Beri Akses --}}
                                <td class="py-3.5 pl-3 text-right whitespace-nowrap">
                                    <button
                                        type="button"
                                        @click="selectAkses('{{ $akses['key'] }}', '{{ $akses['nama'] }}')"
                                        :class="selectedKey === '{{ $akses['key'] }}'
                                            ? 'bg-[#007716] text-white border-[#007716]'
                                            : 'bg-white text-[#007716] border-[#007716] hover:bg-[#007716] hover:text-white'"
                                        class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg border px-3 py-1.5 text-xs font-bold transition-colors"
                                    >
                                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                                        </svg>
                                        <span>Beri Akses</span>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Kolom Kanan: Tambah Hak Akses --}}
        <div class="flex flex-col rounded-[15px] bg-white p-6 shadow-sm lg:col-span-5">
            <div class="border-b border-gray-200 pb-4">
                <h3 class="font-display text-2xl font-bold text-[#1c211e]">
                    Tambah Hak Akses
                </h3>
                <p class="mt-0.5 text-xs text-[#6e6e6e]">
                    Form Pemberian Hak Akses
                </p>
            </div>

            {{-- State Kosong (Default) --}}
            <div x-show="!selectedKey" class="flex flex-1 flex-col items-center justify-center py-16 text-center">
                <div class="flex h-12 w-12 items-center justify-center rounded-full bg-gray-100 text-gray-400">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                </div>
                <p class="mt-3 text-sm font-semibold text-[#1c211e]">Belum Ada Modul Dipilih</p>
                <p class="mt-1 max-w-[220px] text-xs text-[#6e6e6e]">
                    Pilih tombol <strong>+ Beri Akses</strong> pada tabel di samping untuk mengatur penerima akses.
                </p>
            </div>

            {{-- State Form Aktif --}}
            <div x-show="selectedKey" x-cloak class="mt-5 flex flex-1 flex-col justify-between">
                <div>
                    <div class="mb-4 flex items-center justify-between rounded-xl border border-orange-200 bg-orange-50/70 px-4 py-3">
                        <div>
                            <p class="text-[11px] font-semibold text-[#f28c28] uppercase">Modul Dipilih</p>
                            <p class="text-sm font-bold text-[#1c211e]" x-text="selectedNama"></p>
                        </div>
                        <button type="button" @click="resetAkses()" class="cursor-pointer text-xs font-semibold text-gray-500 hover:text-black">
                            Tutup
                        </button>
                    </div>

                    <div class="mb-2.5 flex items-center justify-between">
                        <span class="text-xs font-bold text-[#1c211e]">Daftar Akun Pelatih</span>
                        <span class="text-xs font-semibold text-[#6e6e6e]">
                            <span x-text="selectedIds.length"></span> dipilih
                        </span>
                    </div>

                    <div class="max-h-[280px] space-y-2 overflow-y-auto pr-1">
                        @forelse($pelatihList as $pelatih)
                            <label @click.prevent="togglePelatih({{ $pelatih->id }})"
                                   :class="selectedIds.includes({{ $pelatih->id }}) ? 'border-[#f28c28] bg-orange-50/40' : 'border-gray-200 hover:bg-gray-50'"
                                   class="flex cursor-pointer items-center justify-between rounded-xl border px-4 py-3 transition-colors">
                                <div>
                                    <p class="text-sm font-bold text-[#1c211e]">
                                        {{ $pelatih->user->name ?? 'Pelatih' }}
                                    </p>
                                    <p class="text-xs text-[#6e6e6e]">
                                        {{ $pelatih->posisi ?? 'Pelatih' }}
                                    </p>
                                </div>
                                <input type="checkbox"
                                       :checked="selectedIds.includes({{ $pelatih->id }})"
                                       class="pointer-events-none h-4 w-4 rounded border-gray-300 accent-[#f28c28]">
                            </label>
                        @empty
                            <p class="py-8 text-center text-xs text-[#6e6e6e]">
                                Belum ada data pelatih terdaftar.
                            </p>
                        @endforelse
                    </div>
                </div>

                <div class="mt-6 flex items-center justify-end gap-3 border-t border-gray-100 pt-4">
                    <button type="button" @click="resetAkses()"
                            class="cursor-pointer rounded-xl border border-gray-300 bg-white px-4 py-2 text-xs font-bold text-[#1c211e] transition hover:bg-gray-50">
                        Batal
                    </button>
                    <button type="button" @click="resetAkses()"
                            class="cursor-pointer rounded-xl bg-[#f28c28] px-5 py-2 text-xs font-bold text-white shadow-sm transition hover:bg-[#d97719]">
                        Simpan Perubahan
                    </button>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection