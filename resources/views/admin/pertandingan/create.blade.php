@extends('layouts.admin')

@section('title', 'Tambah Pertandingan')
@section('page-title', 'TAMBAH PERTANDINGAN')

@section('content')
    <div class="mx-auto max-w-[780px] rounded-[15px] bg-white p-6 sm:p-8 shadow-[0px_8px_12px_rgba(0,0,0,0.15)]">
        <div class="flex items-center justify-between border-b border-gray-100 pb-5">
            <div>
                <h2 class="font-display text-[28px] font-bold leading-tight text-[#1c211e]">
                    Tambah Pertandingan
                </h2>
                <p class="mt-1 text-[13px] text-[#6e6e6e]">
                    Jadwalkan pertandingan baru untuk Mampang 3 FC
                </p>
            </div>
            <a
                href="{{ route('admin.pertandingan.index') }}"
                title="Kembali"
                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#f0f0f0] text-[#f28c28] transition hover:bg-gray-200"
            >
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>
        </div>

        @if ($errors->any())
            <div class="mt-5 rounded-[10px] border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                <ul class="list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.pertandingan.store') }}" class="mt-6 space-y-5">
            @csrf

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="tanggal" class="mb-2 block text-[12px] font-bold text-[#1c211e]">
                        Tanggal <span class="text-rose-500">*</span>
                    </label>
                    <input
                        type="date"
                        id="tanggal"
                        name="tanggal"
                        value="{{ old('tanggal') }}"
                        required
                        class="h-[48px] w-full rounded-[10px] border border-[#d9d9d9] bg-white px-4 text-[13px] text-[#1c211e] focus:border-[#f28c28] focus:outline-none"
                    >
                </div>

                <div>
                    <label for="waktu" class="mb-2 block text-[12px] font-bold text-[#1c211e]">
                        Waktu <span class="text-rose-500">*</span>
                    </label>
                    <input
                        type="time"
                        id="waktu"
                        name="waktu"
                        value="{{ old('waktu') }}"
                        required
                        class="h-[48px] w-full rounded-[10px] border border-[#d9d9d9] bg-white px-4 text-[13px] text-[#1c211e] focus:border-[#f28c28] focus:outline-none"
                    >
                </div>

                <div>
                    <label for="lawan" class="mb-2 block text-[12px] font-bold text-[#1c211e]">
                        Lawan <span class="text-rose-500">*</span>
                    </label>
                    <input
                        type="text"
                        id="lawan"
                        name="lawan"
                        value="{{ old('lawan') }}"
                        placeholder="Nama tim lawan"
                        required
                        class="h-[48px] w-full rounded-[10px] border border-[#d9d9d9] bg-white px-4 text-[13px] text-[#1c211e] placeholder:text-[#9ca3af] focus:border-[#f28c28] focus:outline-none"
                    >
                </div>

                <div>
                    <label for="lokasi" class="mb-2 block text-[12px] font-bold text-[#1c211e]">
                        Lokasi <span class="text-rose-500">*</span>
                    </label>
                    <input
                        type="text"
                        id="lokasi"
                        name="lokasi"
                        value="{{ old('lokasi') }}"
                        required
                        class="h-[48px] w-full rounded-[10px] border border-[#d9d9d9] bg-white px-4 text-[13px] text-[#1c211e] placeholder:text-[#9ca3af] focus:border-[#f28c28] focus:outline-none"
                    >
                </div>

                <div>
                    <label for="jenis" class="mb-2 block text-[12px] font-bold text-[#1c211e]">
                        Jenis <span class="text-rose-500">*</span>
                    </label>
                    <select
                        id="jenis"
                        name="jenis"
                        required
                        class="h-[48px] w-full rounded-[10px] border border-[#d9d9d9] bg-white px-4 text-[13px] text-[#1c211e] focus:border-[#f28c28] focus:outline-none"
                    >
                        <option value="friendly" {{ old('jenis') === 'friendly' ? 'selected' : '' }}>Friendly Match</option>
                        <option value="liga" {{ old('jenis') === 'liga' ? 'selected' : '' }}>Liga</option>
                        <option value="turnamen" {{ old('jenis') === 'turnamen' ? 'selected' : '' }}>Turnamen</option>
                    </select>
                </div>

                <div>
                    <label for="status" class="mb-2 block text-[12px] font-bold text-[#1c211e]">
                        Status <span class="text-rose-500">*</span>
                    </label>
                    <select
                        id="status"
                        name="status"
                        required
                        class="h-[48px] w-full rounded-[10px] border border-[#d9d9d9] bg-white px-4 text-[13px] text-[#1c211e] focus:border-[#f28c28] focus:outline-none"
                    >
                        <option value="terjadwal" {{ old('status') === 'terjadwal' ? 'selected' : '' }}>Terjadwal</option>
                        <option value="berlangsung" {{ old('status') === 'berlangsung' ? 'selected' : '' }}>Berlangsung</option>
                        <option value="selesai" {{ old('status') === 'selesai' ? 'selected' : '' }}>Selesai</option>
                        <option value="dibatalkan" {{ old('status') === 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                </div>
            </div>

            <div class="border-t border-gray-100 pt-5">
                <h3 class="font-display text-lg font-bold text-[#1c211e]">Hasil Pertandingan</h3>
                <p class="mt-0.5 text-[12px] text-[#6e6e6e]">Isi setelah pertandingan selesai</p>

                <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <div>
                        <label for="skor_mampang3" class="mb-2 block text-[12px] font-bold text-[#1c211e]">
                            Skor Mampang 3 FC
                        </label>
                        <input
                            type="number"
                            id="skor_mampang3"
                            name="skor_mampang3"
                            value="{{ old('skor_mampang3') }}"
                            min="0"
                            class="h-[48px] w-full rounded-[10px] border border-[#d9d9d9] bg-white px-4 text-[13px] text-[#1c211e] focus:border-[#f28c28] focus:outline-none"
                        >
                    </div>

                    <div>
                        <label for="skor_lawan" class="mb-2 block text-[12px] font-bold text-[#1c211e]">
                            Skor Lawan
                        </label>
                        <input
                            type="number"
                            id="skor_lawan"
                            name="skor_lawan"
                            value="{{ old('skor_lawan') }}"
                            min="0"
                            class="h-[48px] w-full rounded-[10px] border border-[#d9d9d9] bg-white px-4 text-[13px] text-[#1c211e] focus:border-[#f28c28] focus:outline-none"
                        >
                    </div>

                    <div>
                        <label for="hasil" class="mb-2 block text-[12px] font-bold text-[#1c211e]">
                            Hasil
                        </label>
                        <select
                            id="hasil"
                            name="hasil"
                            class="h-[48px] w-full rounded-[10px] border border-[#d9d9d9] bg-white px-4 text-[13px] text-[#1c211e] focus:border-[#f28c28] focus:outline-none"
                        >
                            <option value="" {{ old('hasil') === '' ? 'selected' : '' }}>-</option>
                            <option value="menang" {{ old('hasil') === 'menang' ? 'selected' : '' }}>Menang</option>
                            <option value="kalah" {{ old('hasil') === 'kalah' ? 'selected' : '' }}>Kalah</option>
                            <option value="seri" {{ old('hasil') === 'seri' ? 'selected' : '' }}>Seri</option>
                        </select>
                    </div>
                </div>
            </div>

            <div>
                <label for="keterangan" class="mb-2 block text-[12px] font-bold text-[#1c211e]">
                    Keterangan
                </label>
                <textarea
                    id="keterangan"
                    name="keterangan"
                    rows="3"
                    class="w-full rounded-[10px] border border-[#d9d9d9] bg-white px-4 py-3 text-[13px] text-[#1c211e] placeholder:text-[#9ca3af] focus:border-[#f28c28] focus:outline-none"
                >{{ old('keterangan') }}</textarea>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4">
                <a
                    href="{{ route('admin.pertandingan.index') }}"
                    class="rounded-[10px] border border-[#d9d9d9] bg-white px-6 py-2.5 font-display text-base font-bold text-[#1c211e] transition hover:bg-gray-50"
                >
                    Batal
                </a>
                <button
                    type="submit"
                    class="cursor-pointer rounded-[10px] bg-[#f28c28] px-6 py-2.5 font-display text-base font-bold text-white shadow-sm transition hover:bg-[#d97719]"
                >
                    Simpan Pertandingan
                </button>
            </div>
        </form>
    </div>
@endsection
