@extends('layouts.admin')

@section('title', 'Tambah Latihan')
@section('page-title', 'TAMBAH LATIHAN')

@section('content')
    <div
        class="mx-auto max-w-[720px] rounded-[15px] bg-white p-6 sm:p-8 shadow-[0px_8px_12px_rgba(0,0,0,0.15)]"
        x-data="{
            waktuMulai: '{{ old('waktu_mulai', '16:00') }}',
            get waktuSelesai() {
                return this.waktuMulai === '19:00' ? '21:00' : '18:00';
            }
        }"
    >
        {{-- Header Card --}}
        <div class="flex items-center justify-between pb-5 border-b border-gray-100">
            <div>
                <h2 class="font-display text-[28px] font-bold leading-tight text-[#1c211e]">
                    Tambah Latihan
                </h2>
                <p class="mt-1 text-[13px] text-[#6e6e6e]">
                    Atur jadwal dan detail latihan
                </p>
            </div>

            <a
                href="{{ route('admin.jadwal.index') }}"
                title="Kembali"
                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#f0f0f0] text-[#f28c28] transition hover:bg-gray-200"
            >
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>
        </div>

        <form method="POST" action="{{ route('admin.jadwal.store') }}" class="mt-6 space-y-5">
            @csrf
            <input type="hidden" name="status" value="terjadwal">
            <input type="hidden" name="waktu_selesai" :value="waktuSelesai">

            {{-- Row 1: Tanggal & Sesi --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-2 block text-[12px] font-bold text-[#1c211e]">
                        Tanggal <span class="text-rose-500">*</span>
                    </label>
                    <input
                        type="date"
                        name="tanggal"
                        value="{{ old('tanggal', now()->format('Y-m-d')) }}"
                        required
                        class="h-[48px] w-full rounded-[10px] border px-4 text-[13px] text-[#1c211e] focus:outline-none @error('tanggal') border-rose-500 bg-rose-50 @else border-[#d9d9d9] bg-white focus:border-[#f28c28] @enderror"
                    >
                    @error('tanggal')
                        <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="mb-2 block text-[12px] font-bold text-[#1c211e]">
                        Sesi
                    </label>
                    <input
                        type="text"
                        name="materi"
                        value="{{ old('materi') }}"
                        placeholder="Masukkan detail sesi latihan"
                        class="h-[48px] w-full rounded-[10px] border border-[#d9d9d9] bg-white px-4 text-[13px] text-[#1c211e] placeholder:text-[#9ca3af] focus:border-[#f28c28] focus:outline-none"
                    >
                </div>
            </div>

            {{-- Row 2: Waktu & Kelompok --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-2 block text-[12px] font-bold text-[#1c211e]">
                        Waktu <span class="text-rose-500">*</span>
                    </label>
                    <select
                        name="waktu_mulai"
                        x-model="waktuMulai"
                        required
                        class="h-[48px] w-full rounded-[10px] border border-[#d9d9d9] bg-white px-4 text-[13px] text-[#1c211e] focus:border-[#f28c28] focus:outline-none"
                    >
                        <option value="16:00">16:00</option>
                        <option value="19:00">19:00</option>
                    </select>
                </div>

                <div>
                    <label class="mb-2 block text-[12px] font-bold text-[#1c211e]">
                        Kelompok <span class="text-rose-500">*</span>
                    </label>
                    <select
                        name="kelompok_usia_id"
                        required
                        class="h-[48px] w-full rounded-[10px] border border-[#d9d9d9] bg-white px-4 text-[13px] text-[#1c211e] focus:border-[#f28c28] focus:outline-none"
                    >
                        @foreach($kelompokList as $k)
                            <option value="{{ $k->id }}" {{ old('kelompok_usia_id') == $k->id ? 'selected' : '' }}>{{ $k->nama }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Row 3: Lokasi --}}
            <div>
                <label class="mb-2 block text-[12px] font-bold text-[#1c211e]">
                    Lokasi <span class="text-rose-500">*</span>
                </label>
                <select
                    name="lokasi"
                    required
                    class="h-[48px] w-full rounded-[10px] border border-[#d9d9d9] bg-white px-4 text-[13px] text-[#1c211e] focus:border-[#f28c28] focus:outline-none"
                >
                    <option value="Lapangan SDN Mampang 3" {{ old('lokasi') === 'Lapangan SDN Mampang 3' ? 'selected' : '' }}>Lapangan SDN Mampang 3</option>
                    <option value="Lapangan Mini Soccer Silika Pasput" {{ old('lokasi') === 'Lapangan Mini Soccer Silika Pasput' ? 'selected' : '' }}>Lapangan Mini Soccer Silika Pasput</option>
                    <option value="Gor Bahar" {{ old('lokasi') === 'Gor Bahar' ? 'selected' : '' }}>Gor Bahar</option>
                </select>
            </div>

            {{-- Submit Buttons --}}
            <div class="flex items-center justify-end gap-3 pt-4">
                <a
                    href="{{ route('admin.jadwal.index') }}"
                    class="rounded-[10px] border border-[#d9d9d9] bg-white px-6 py-2.5 font-display text-base font-bold text-[#1c211e] transition hover:bg-gray-50"
                >
                    Batal
                </a>
                <button
                    type="submit"
                    class="rounded-[10px] bg-[#f28c28] px-6 py-2.5 font-display text-base font-bold text-white shadow-sm transition hover:bg-[#d97719] cursor-pointer"
                >
                    Simpan Jadwal
                </button>
            </div>
        </form>
    </div>
@endsection
