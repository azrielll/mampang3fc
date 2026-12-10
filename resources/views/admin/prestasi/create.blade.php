@extends('layouts.admin')

@section('title', 'Tambah Prestasi')
@section('page-title', 'TAMBAH PRESTASI')

@section('content')
<div class="mx-auto w-full max-w-[694px]">
    <div class="rounded-[15px] bg-white p-8 shadow-[0_8px_24px_rgba(0,0,0,0.15)]"
         x-data="{ tingkat: '{{ old('tingkat', 'sekolah') }}' }">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="font-display text-[28px] font-bold leading-[34px] text-[#1c211e]">
                    Tambah Prestasi
                </h2>
                <p class="mt-1 text-[13px] leading-[16px] text-[#6e6e6e]">
                    Prestasi dan Pencapaian Murid
                </p>
            </div>
            <a href="{{ route('admin.prestasi.index') }}"
               class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#f0f0f0] text-[#f28c28] transition hover:bg-gray-200"
               title="Kembali">
                <svg class="h-5 w-5" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
        </div>

        @if ($errors->any())
            <div class="mt-4 rounded-[10px] border border-red-200 bg-red-50 p-3.5 text-xs text-red-700">
                <ul class="list-disc space-y-1 pl-5 font-semibold">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.prestasi.store') }}" enctype="multipart/form-data" class="mt-5 space-y-4">
            @csrf

            <div>
                <label for="tanggal" class="block text-[12px] font-bold leading-[15px] text-[#1c211e]">
                    Tanggal
                </label>
                <input type="date" id="tanggal" name="tanggal"
                       value="{{ old('tanggal', date('Y-m-d')) }}" required
                       class="mt-1.5 w-auto border-0 bg-transparent p-0 text-[13px] leading-[16px] text-[#1c211e] focus:ring-0 focus:outline-none">
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="siswa_id" class="block text-[12px] font-bold leading-[15px] text-[#1c211e]">
                        Murid
                    </label>
                    <select id="siswa_id" name="siswa_id"
                            class="mt-2 h-[48px] w-full rounded-[10px] border border-[#d9d9d9] bg-white px-4 text-[13px] text-[#1c211e] shadow-[0_1px_8px_rgba(0,0,0,0.16)] focus:border-[#f28c28] focus:outline-none">
                        <option value="">Pilih Murid...</option>
                        @foreach($siswaList as $siswa)
                            <option value="{{ $siswa->id }}" {{ old('siswa_id') == $siswa->id ? 'selected' : '' }}>
                                {{ $siswa->nama }} ({{ $siswa->nis }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <span class="block text-[12px] font-bold leading-[15px] text-[#1c211e]">
                        Kategori
                    </span>
                    <div class="mt-2 flex h-[48px] items-center gap-5">
                        <label @click="tingkat = 'sekolah'" class="inline-flex cursor-pointer items-center gap-2 text-[13px] text-[#1c211e]">
                            <input type="radio" name="tingkat" value="sekolah" x-model="tingkat" class="hidden">
                            <span :style="tingkat === 'sekolah' ? 'border: 5px solid #f28c28;' : 'border: 1px solid #a6a6a6;'"
                                  class="inline-block h-4 w-4 rounded-full bg-white transition-all"></span>
                            <span>Sekolah</span>
                        </label>

                        <label @click="tingkat = 'kecamatan'" class="inline-flex cursor-pointer items-center gap-2 text-[13px] text-[#1c211e]">
                            <input type="radio" name="tingkat" value="kecamatan" x-model="tingkat" class="hidden">
                            <span :style="tingkat === 'kecamatan' ? 'border: 5px solid #f28c28;' : 'border: 1px solid #a6a6a6;'"
                                  class="inline-block h-4 w-4 rounded-full bg-white transition-all"></span>
                            <span>Kecamatan</span>
                        </label>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="nama_prestasi" class="block text-[12px] font-bold leading-[15px] text-[#1c211e]">
                        Pencapaian
                    </label>
                    <input type="text" id="nama_prestasi" name="nama_prestasi"
                           value="{{ old('nama_prestasi') }}"
                           placeholder="Contoh: Pemain Terbaik" required
                           class="mt-2 h-[48px] w-full rounded-[10px] border border-[#d9d9d9] bg-white px-4 text-[13px] text-[#1c211e] placeholder:text-[#9ca3af] focus:border-[#f28c28] focus:outline-none">
                </div>

                <div>
                    <label for="penyelenggara" class="block text-[12px] font-bold leading-[15px] text-[#1c211e]">
                        Kegiatan
                    </label>
                    <input type="text" id="penyelenggara" name="penyelenggara"
                           value="{{ old('penyelenggara') }}"
                           placeholder="Masukkan Detail Kegiatan"
                           class="mt-2 h-[48px] w-full rounded-[10px] border border-[#d9d9d9] bg-white px-4 text-[13px] text-[#1c211e] placeholder:text-[#9ca3af] focus:border-[#f28c28] focus:outline-none">
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <a href="{{ route('admin.prestasi.index') }}"
                   class="inline-flex h-[44px] items-center justify-center rounded-[10px] border border-[#d9d9d9] bg-white px-6 text-[13px] font-bold text-[#1c211e] transition hover:bg-gray-50">
                    Batal
                </a>
                <button type="submit"
                        class="inline-flex h-[44px] cursor-pointer items-center justify-center rounded-[10px] bg-[#f28c28] px-6 text-[13px] font-bold text-white shadow-[0_4px_8px_rgba(242,140,40,0.25)] transition hover:bg-[#d97719]">
                    Simpan Informasi
                </button>
            </div>
        </form>
    </div>
</div>
@endsection