@extends('layouts.admin')

@section('title', 'Edit Riwayat Gol')
@section('page-title', 'EDIT RIWAYAT GOL')

@section('content')
    <div class="mx-auto max-w-[780px] rounded-[15px] bg-white p-6 sm:p-8 shadow-[0px_8px_12px_rgba(0,0,0,0.15)]">
        <div class="flex items-center justify-between border-b border-gray-100 pb-5">
            <div>
                <h2 class="font-display text-[28px] font-bold leading-tight text-[#1c211e]">
                    Edit Riwayat Gol
                </h2>
                <p class="mt-1 text-[13px] text-[#6e6e6e]">
                    Perbarui catatan gol pemain di turnamen atau pertandingan
                </p>
            </div>
            <a
                href="{{ route('admin.riwayat-gol.index') }}"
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

        <form method="POST" action="{{ route('admin.riwayat-gol.update', $riwayatGol->id) }}" class="mt-6 space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="siswa_id" class="mb-2 block text-[12px] font-bold text-[#1c211e]">
                    Pemain <span class="text-rose-500">*</span>
                </label>
                <select
                    id="siswa_id"
                    name="siswa_id"
                    required
                    class="h-[48px] w-full rounded-[10px] border border-[#d9d9d9] bg-white px-4 text-[13px] text-[#1c211e] focus:border-[#f28c28] focus:outline-none"
                >
                    @foreach($siswaList as $s)
                        <option value="{{ $s->id }}" {{ old('siswa_id', $riwayatGol->siswa_id) == $s->id ? 'selected' : '' }}>{{ $s->nama }} ({{ $s->nis }})</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="nama_event" class="mb-2 block text-[12px] font-bold text-[#1c211e]">
                    Nama Event <span class="text-rose-500">*</span>
                </label>
                <input
                    type="text"
                    id="nama_event"
                    name="nama_event"
                    value="{{ old('nama_event', $riwayatGol->nama_event) }}"
                    required
                    class="h-[48px] w-full rounded-[10px] border border-[#d9d9d9] bg-white px-4 text-[13px] text-[#1c211e] placeholder:text-[#9ca3af] focus:border-[#f28c28] focus:outline-none"
                >
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="kategori" class="mb-2 block text-[12px] font-bold text-[#1c211e]">
                        Kategori
                    </label>
                    <input
                        type="text"
                        id="kategori"
                        name="kategori"
                        value="{{ old('kategori', $riwayatGol->kategori) }}"
                        class="h-[48px] w-full rounded-[10px] border border-[#d9d9d9] bg-white px-4 text-[13px] text-[#1c211e] placeholder:text-[#9ca3af] focus:border-[#f28c28] focus:outline-none"
                    >
                </div>

                <div>
                    <label for="jumlah_gol" class="mb-2 block text-[12px] font-bold text-[#1c211e]">
                        Jumlah Gol <span class="text-rose-500">*</span>
                    </label>
                    <input
                        type="number"
                        id="jumlah_gol"
                        name="jumlah_gol"
                        value="{{ old('jumlah_gol', $riwayatGol->jumlah_gol) }}"
                        required
                        min="0"
                        class="h-[48px] w-full rounded-[10px] border border-[#d9d9d9] bg-white px-4 text-[13px] text-[#1c211e] focus:border-[#f28c28] focus:outline-none"
                    >
                </div>
            </div>

            <div>
                <label for="tanggal" class="mb-2 block text-[12px] font-bold text-[#1c211e]">
                    Tanggal
                </label>
                <input
                    type="date"
                    id="tanggal"
                    name="tanggal"
                    value="{{ old('tanggal', $riwayatGol->tanggal?->format('Y-m-d')) }}"
                    class="h-[48px] w-full rounded-[10px] border border-[#d9d9d9] bg-white px-4 text-[13px] text-[#1c211e] focus:border-[#f28c28] focus:outline-none"
                >
            </div>

            <div class="flex items-center justify-end gap-3 pt-4">
                <a
                    href="{{ route('admin.riwayat-gol.index') }}"
                    class="rounded-[10px] border border-[#d9d9d9] bg-white px-6 py-2.5 font-display text-base font-bold text-[#1c211e] transition hover:bg-gray-50"
                >
                    Batal
                </a>
                <button
                    type="submit"
                    class="cursor-pointer rounded-[10px] bg-[#f28c28] px-6 py-2.5 font-display text-base font-bold text-white shadow-sm transition hover:bg-[#d97719]"
                >
                    Update Riwayat Gol
                </button>
            </div>
        </form>
    </div>
@endsection
