@extends('layouts.admin')

@section('title', 'Tambah Siswa')
@section('page-title', 'TAMBAH SISWA')

@section('content')
    <div class="mb-6 flex flex-col gap-4 px-2 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-[10px] font-bold uppercase tracking-[2.16px] text-[#f28c28]">
                {{ now()->locale('id')->translatedFormat('l, d F Y') }}
            </p>
            <h2 class="mt-1 font-display text-4xl font-bold leading-tight text-black">
                Tambah Siswa
            </h2>
            <p class="mt-1 text-[13px] font-bold text-[#6e6e6e]">
                Lengkapi biodata dan informasi pemain baru Mampang 3 FC.
            </p>
        </div>

        <a
            href="{{ route('admin.siswa.index') }}"
            class="inline-flex items-center justify-center gap-2 rounded-[10px] bg-[#1c211e] px-5 py-2.5 font-display text-sm font-bold uppercase tracking-wider text-white transition hover:bg-black"
        >
            &larr; Kembali
        </a>
    </div>

    <div class="rounded-[15px] bg-white p-6 sm:p-8 shadow-sm">
        <form method="POST" action="{{ route('admin.siswa.store') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-gray-700">
                        NIS <span class="text-rose-500">*</span>
                    </label>
                    <input
                        type="text"
                        name="nis"
                        value="{{ old('nis') }}"
                        required
                        class="w-full rounded-[10px] border px-4 py-2.5 text-sm text-black focus:bg-white focus:outline-none @error('nis') border-rose-500 bg-rose-50 @else border-gray-200 bg-gray-50 focus:border-[#f28c28] @enderror"
                    >
                    @error('nis')
                        <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-gray-700">
                        Nama Lengkap <span class="text-rose-500">*</span>
                    </label>
                    <input
                        type="text"
                        name="nama"
                        value="{{ old('nama') }}"
                        required
                        class="w-full rounded-[10px] border px-4 py-2.5 text-sm text-black focus:bg-white focus:outline-none @error('nama') border-rose-500 bg-rose-50 @else border-gray-200 bg-gray-50 focus:border-[#f28c28] @enderror"
                    >
                    @error('nama')
                        <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 gap-5 md:grid-cols-3">
                <div>
                    <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-gray-700">
                        Kelas <span class="text-rose-500">*</span>
                    </label>
                    <input
                        type="text"
                        name="kelas"
                        value="{{ old('kelas') }}"
                        placeholder="Contoh: 4A"
                        required
                        class="w-full rounded-[10px] border px-4 py-2.5 text-sm text-black focus:bg-white focus:outline-none @error('kelas') border-rose-500 bg-rose-50 @else border-gray-200 bg-gray-50 focus:border-[#f28c28] @enderror"
                    >
                    @error('kelas')
                        <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-gray-700">
                        Kelompok Usia <span class="text-rose-500">*</span>
                    </label>
                    <select
                        name="kelompok_usia_id"
                        required
                        class="w-full rounded-[10px] border px-4 py-2.5 text-sm text-black focus:bg-white focus:outline-none @error('kelompok_usia_id') border-rose-500 bg-rose-50 @else border-gray-200 bg-gray-50 focus:border-[#f28c28] @enderror"
                    >
                        <option value="">Pilih Kelompok</option>
                        @foreach($kelompokList as $k)
                            <option value="{{ $k->id }}" {{ old('kelompok_usia_id') == $k->id ? 'selected' : '' }}>{{ $k->nama }}</option>
                        @endforeach
                    </select>
                    @error('kelompok_usia_id')
                        <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-gray-700">
                        Jenis Kelamin <span class="text-rose-500">*</span>
                    </label>
                    <select
                        name="jenis_kelamin"
                        required
                        class="w-full rounded-[10px] border px-4 py-2.5 text-sm text-black focus:bg-white focus:outline-none @error('jenis_kelamin') border-rose-500 bg-rose-50 @else border-gray-200 bg-gray-50 focus:border-[#f28c28] @enderror"
                    >
                        <option value="">Pilih</option>
                        <option value="laki-laki" {{ old('jenis_kelamin') === 'laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="perempuan" {{ old('jenis_kelamin') === 'perempuan' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                    @error('jenis_kelamin')
                        <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-gray-700">Tempat Lahir</label>
                    <input
                        type="text"
                        name="tempat_lahir"
                        value="{{ old('tempat_lahir') }}"
                        class="w-full rounded-[10px] border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm text-black focus:border-[#f28c28] focus:bg-white focus:outline-none"
                    >
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-gray-700">Tanggal Lahir</label>
                    <input
                        type="date"
                        name="tanggal_lahir"
                        value="{{ old('tanggal_lahir') }}"
                        class="w-full rounded-[10px] border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm text-black focus:border-[#f28c28] focus:bg-white focus:outline-none"
                    >
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-gray-700">Posisi</label>
                    <input
                        type="text"
                        name="posisi"
                        value="{{ old('posisi') }}"
                        placeholder="Contoh: Striker"
                        class="w-full rounded-[10px] border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm text-black focus:border-[#f28c28] focus:bg-white focus:outline-none"
                    >
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-gray-700">Nomor Punggung</label>
                    <input
                        type="number"
                        name="nomor_punggung"
                        value="{{ old('nomor_punggung') }}"
                        class="w-full rounded-[10px] border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm text-black focus:border-[#f28c28] focus:bg-white focus:outline-none"
                    >
                </div>
            </div>

            <div class="grid grid-cols-1 gap-5 md:grid-cols-3">
                <div>
                    <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-gray-700">Tinggi Badan (cm)</label>
                    <input
                        type="number"
                        step="0.01"
                        name="tinggi_badan"
                        value="{{ old('tinggi_badan') }}"
                        class="w-full rounded-[10px] border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm text-black focus:border-[#f28c28] focus:bg-white focus:outline-none"
                    >
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-gray-700">Berat Badan (kg)</label>
                    <input
                        type="number"
                        step="0.01"
                        name="berat_badan"
                        value="{{ old('berat_badan') }}"
                        class="w-full rounded-[10px] border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm text-black focus:border-[#f28c28] focus:bg-white focus:outline-none"
                    >
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-gray-700">
                        Status <span class="text-rose-500">*</span>
                    </label>
                    <select
                        name="status"
                        required
                        class="w-full rounded-[10px] border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm text-black focus:border-[#f28c28] focus:bg-white focus:outline-none"
                    >
                        <option value="aktif" {{ old('status', 'aktif') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="tidak_aktif" {{ old('status') === 'tidak_aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-gray-700">Alamat</label>
                <textarea
                    name="alamat"
                    rows="3"
                    class="w-full rounded-[10px] border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm text-black focus:border-[#f28c28] focus:bg-white focus:outline-none"
                >{{ old('alamat') }}</textarea>
            </div>

            <div>
                <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-gray-700">Foto</label>
                <input
                    type="file"
                    name="foto"
                    accept="image/*"
                    class="w-full rounded-[10px] border border-gray-200 bg-gray-50 px-4 py-2 text-sm text-gray-700 file:mr-4 file:rounded-lg file:border-0 file:bg-[#1c211e] file:px-4 file:py-2 file:text-xs file:font-bold file:text-white hover:file:bg-black"
                >
            </div>

            <div class="flex items-center gap-3 border-t border-gray-100 pt-5">
                <button
                    type="submit"
                    class="inline-flex items-center gap-2 rounded-[10px] bg-[#f28c28] px-6 py-2.5 font-display text-base font-bold uppercase tracking-wider text-white shadow-sm transition hover:bg-[#d97719] cursor-pointer"
                >
                    Simpan
                </button>
                <a
                    href="{{ route('admin.siswa.index') }}"
                    class="inline-flex items-center gap-2 rounded-[10px] bg-gray-200 px-6 py-2.5 font-display text-base font-bold uppercase tracking-wider text-gray-800 transition hover:bg-gray-300"
                >
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
