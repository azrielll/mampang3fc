@extends('layouts.admin')

@section('title', 'Hak Akses')
@section('page-title', 'HAK AKSES')

@section('content')
<div x-data="{
    modalOpen: false,
    selectedAkses: '',
    openModal(nama) {
        this.selectedAkses = nama;
        this.modalOpen = true;
    }
}">
    {{-- Header --}}
    <div class="mb-6 flex flex-col gap-4 px-2 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h2 class="font-display text-4xl font-bold leading-tight text-black">
                Hak Akses
            </h2>
            <p class="mt-1 text-[13px] font-bold text-[#6e6e6e]">
                Atur hak akses dari para pelatih
            </p>
        </div>
    </div>

    {{-- Main Card --}}
    <div class="rounded-[15px] bg-white p-6 shadow-sm">
        <div class="mb-5 flex items-center justify-between">
            <div>
                <h3 class="font-display text-xl font-bold text-[#1c211e]">Daftar Hak Akses</h3>
                <p class="text-xs text-[#6e6e6e]">Form Pemberian Hak Akses</p>
            </div>
        </div>

        <div class="overflow-x-auto rounded-[10px] border border-gray-100">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#1c211e] font-display text-xs font-bold uppercase tracking-wider text-white">
                    <tr>
                        <th class="px-5 py-3.5">Hak Akses</th>
                        <th class="px-5 py-3.5 text-center">Jumlah Penerima Akses</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white">
                    @foreach($hakAksesList as $akses)
                        <tr class="transition hover:bg-gray-50">
                            <td class="px-5 py-4 font-semibold text-[#1c211e]">
                                {{ $akses['nama'] }}
                            </td>
                            <td class="px-5 py-4 text-center">
                                <span class="inline-flex items-center justify-center rounded-full bg-gray-100 px-3 py-1 text-xs font-bold text-[#1c211e]">
                                    {{ $akses['jumlah'] }} Pelatih
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right">
                                <button
                                    type="button"
                                    @click="openModal('{{ $akses['nama'] }}')"
                                    class="inline-flex cursor-pointer items-center justify-center rounded-[5px] bg-[#f28c28] px-3.5 py-1.5 text-xs font-bold text-white transition hover:bg-[#d97719]"
                                >
                                    Beri Akses
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Modal Beri Akses --}}
    <div
        x-show="modalOpen"
        x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4"
        @keydown.escape.window="modalOpen = false"
    >
        <div
            @click.outside="modalOpen = false"
            class="w-full max-w-md rounded-[15px] bg-white p-6 shadow-xl"
        >
            <div class="flex items-center justify-between border-b border-gray-100 pb-4">
                <div>
                    <h3 class="font-display text-2xl font-bold text-[#1c211e]" x-text="'Akses: ' + selectedAkses"></h3>
                    <p class="text-xs text-[#6e6e6e]">Pilih pelatih yang diberi akses</p>
                </div>
                <button type="button" @click="modalOpen = false" class="rounded-full p-1.5 text-gray-400 hover:bg-gray-100 hover:text-gray-600">
                    <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="mt-4 max-h-64 space-y-2.5 overflow-y-auto pr-1">
                @forelse($pelatihList as $pelatih)
                    <label class="flex cursor-pointer items-center justify-between rounded-[10px] border border-gray-100 px-4 py-3 hover:bg-gray-50">
                        <div>
                            <p class="text-sm font-bold text-[#1c211e]">{{ $pelatih->user->name ?? 'Pelatih' }}</p>
                            <p class="text-xs text-[#6e6e6e]">{{ $pelatih->posisi ?? '-' }}</p>
                        </div>
                        <input type="checkbox" checked class="size-4 rounded border-gray-300 text-[#f28c28] focus:ring-[#f28c28]">
                    </label>
                @empty
                    <p class="py-4 text-center text-sm text-gray-500">Belum ada data pelatih.</p>
                @endforelse
            </div>

            <div class="mt-6 flex justify-end gap-3">
                <button type="button" @click="modalOpen = false" class="rounded-[10px] border border-[#d9d9d9] bg-white px-5 py-2 text-xs font-bold text-[#1c211e] hover:bg-gray-50">
                    Tutup
                </button>
                <button type="button" @click="modalOpen = false" class="rounded-[10px] bg-[#f28c28] px-5 py-2 text-xs font-bold text-white hover:bg-[#d97719]">
                    Simpan
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
