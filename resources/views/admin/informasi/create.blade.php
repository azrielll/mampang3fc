@extends('layouts.admin')

@section('title', 'Tambah Informasi')
@section('page-title', 'TAMBAH INFORMASI')

@section('content')
    <div class="mx-auto max-w-[780px] rounded-[15px] bg-white p-6 sm:p-8 shadow-[0px_8px_12px_rgba(0,0,0,0.15)]">
        {{-- Header --}}
        <div class="flex items-center justify-between border-b border-gray-100 pb-5">
            <div>
                <h2 class="font-display text-[28px] font-bold leading-tight text-[#1c211e]">
                    Tambah Informasi
                </h2>
                <p class="mt-1 text-[13px] text-[#6e6e6e]">
                    Buat berita, pengumuman, atau informasi kegiatan klub
                </p>
            </div>
            <a
                href="{{ route('admin.informasi.index') }}"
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

        <form method="POST" action="{{ route('admin.informasi.store') }}" enctype="multipart/form-data" class="mt-6 space-y-5">
            @csrf

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="judul" class="mb-2 block text-[12px] font-bold text-[#1c211e]">
                        Judul <span class="text-rose-500">*</span>
                    </label>
                    <input
                        type="text"
                        id="judul"
                        name="judul"
                        value="{{ old('judul') }}"
                        placeholder="Masukkan judul informasi..."
                        required
                        class="h-[48px] w-full rounded-[10px] border px-4 text-[13px] text-[#1c211e] placeholder:text-[#9ca3af] focus:outline-none @error('judul') border-rose-500 bg-rose-50 @else border-[#d9d9d9] bg-white focus:border-[#f28c28] @enderror"
                    >
                    @error('judul')
                        <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="kategori" class="mb-2 block text-[12px] font-bold text-[#1c211e]">
                        Kategori <span class="text-rose-500">*</span>
                    </label>
                    <select
                        id="kategori"
                        name="kategori"
                        required
                        class="h-[48px] w-full rounded-[10px] border border-[#d9d9d9] bg-white px-4 text-[13px] text-[#1c211e] focus:border-[#f28c28] focus:outline-none"
                    >
                        <option value="umum" {{ old('kategori') === 'umum' ? 'selected' : '' }}>Umum</option>
                        <option value="pertandingan" {{ old('kategori') === 'pertandingan' ? 'selected' : '' }}>Pertandingan</option>
                        <option value="prestasi" {{ old('kategori') === 'prestasi' ? 'selected' : '' }}>Prestasi</option>
                        <option value="pengumuman" {{ old('kategori') === 'pengumuman' ? 'selected' : '' }}>Pengumuman</option>
                    </select>
                </div>
            </div>

            <div>
                <label for="konten" class="mb-2 block text-[12px] font-bold text-[#1c211e]">
                    Konten <span class="text-rose-500">*</span>
                </label>
                <textarea
                    id="konten"
                    name="konten"
                    rows="8"
                    placeholder="Tulis isi informasi atau berita..."
                    required
                    class="w-full rounded-[10px] border border-[#d9d9d9] bg-white px-4 py-3 text-[13px] text-[#1c211e] placeholder:text-[#9ca3af] focus:border-[#f28c28] focus:outline-none"
                >{{ old('konten') }}</textarea>
            </div>

            <div>
                <label for="gambar" class="mb-2 block text-[12px] font-bold text-[#1c211e]">
                    Gambar
                </label>
                <input
                    type="file"
                    id="gambar"
                    name="gambar"
                    accept="image/*"
                    class="block w-full rounded-[10px] border border-dashed border-[#d9d9d9] bg-gray-50/50 px-4 py-3 text-xs text-gray-600 file:mr-4 file:rounded-[8px] file:border-0 file:bg-[#f28c28]/10 file:px-4 file:py-2 file:text-xs file:font-bold file:text-[#f28c28] hover:file:bg-[#f28c28]/20 focus:border-[#f28c28] focus:outline-none"
                >
            </div>

            <div class="flex items-center gap-2.5 pt-1">
                <input
                    type="checkbox"
                    id="is_published"
                    name="is_published"
                    value="1"
                    {{ old('is_published') ? 'checked' : '' }}
                    class="h-4 w-4 rounded border-gray-300 text-[#f28c28] focus:ring-[#f28c28]"
                >
                <label for="is_published" class="text-[13px] font-semibold text-[#1c211e] cursor-pointer">
                    Publish sekarang
                </label>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4">
                <a
                    href="{{ route('admin.informasi.index') }}"
                    class="rounded-[10px] border border-[#d9d9d9] bg-white px-6 py-2.5 font-display text-base font-bold text-[#1c211e] transition hover:bg-gray-50"
                >
                    Batal
                </a>
                <button
                    type="submit"
                    class="cursor-pointer rounded-[10px] bg-[#f28c28] px-6 py-2.5 font-display text-base font-bold text-white shadow-sm transition hover:bg-[#d97719]"
                >
                    Simpan Informasi
                </button>
            </div>
        </form>
    </div>
@endsection
