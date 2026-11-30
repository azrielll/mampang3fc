@extends('layouts.admin')

@section('title', 'Tambah Pelatih')
@section('page-title', 'TAMBAH PELATIH')

@section('content')
    <div class="mx-auto max-w-[720px] rounded-[15px] bg-white p-6 sm:p-8 shadow-[0px_8px_12px_rgba(0,0,0,0.15)]">
        {{-- Header Card --}}
        <div class="flex items-center justify-between pb-5 border-b border-gray-100">
            <div>
                <h2 class="font-display text-[28px] font-bold leading-tight text-[#1c211e]">
                    Tambah Pelatih
                </h2>
                <p class="mt-1 text-[13px] text-[#6e6e6e]">
                    Isi data pelatih baru untuk registrasi
                </p>
            </div>

            <a
                href="{{ route('admin.pelatih.index') }}"
                title="Kembali"
                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#f0f0f0] text-[#1c211e] transition hover:bg-gray-200"
            >
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>
        </div>

        <form method="POST" action="{{ route('admin.pelatih.store') }}" enctype="multipart/form-data" class="mt-6 space-y-4">
            @csrf

            {{-- Row 1: Nama Pelatih & Kelompok yang Dilatih --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-2 block text-[12px] font-bold text-[#1c211e]">
                        Nama Pelatih <span class="text-rose-500">*</span>
                    </label>
                    <input
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Masukkan nama lengkap"
                        required
                        class="h-[48px] w-full rounded-[10px] border px-4 text-[13px] text-[#1c211e] placeholder:text-[#9ca3af] focus:outline-none @error('name') border-rose-500 bg-rose-50 @else border-[#d9d9d9] bg-white focus:border-[#f28c28] @enderror"
                    >
                    @error('name')
                        <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="mb-2 block text-[12px] font-bold text-[#1c211e]">
                        Kelompok yang Dilatih <span class="text-rose-500">*</span>
                    </label>
                    <select
                        name="kelompok_usia_id"
                        required
                        class="h-[48px] w-full rounded-[10px] border border-[#d9d9d9] bg-white px-4 text-[13px] text-[#1c211e] focus:border-[#f28c28] focus:outline-none"
                    >
                        <option value="">Contoh: U-12, U-15, Senior</option>
                        @foreach($kelompokList as $k)
                            <option value="{{ $k->id }}" {{ old('kelompok_usia_id') == $k->id ? 'selected' : '' }}>{{ $k->nama }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Row 2: Posisi (199:357) & Nomor Telpon --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-2 block text-[12px] font-bold text-[#1c211e]">
                        Posisi <span class="text-rose-500">*</span>
                    </label>
                    <select
                        name="posisi"
                        required
                        class="h-[48px] w-full rounded-[10px] border border-[#d9d9d9] bg-white px-4 text-[13px] text-[#1c211e] focus:border-[#f28c28] focus:outline-none"
                    >
                        <option value="">Pilih Posisi</option>
                        <option value="Pembina" {{ old('posisi') === 'Pembina' ? 'selected' : '' }}>Pembina</option>
                        <option value="Asisten Pelatih" {{ old('posisi') === 'Asisten Pelatih' ? 'selected' : '' }}>Asisten Pelatih</option>
                        <option value="Kepala Pelatih" {{ old('posisi') === 'Kepala Pelatih' ? 'selected' : '' }}>Kepala Pelatih</option>
                    </select>
                </div>

                <div>
                    <label class="mb-2 block text-[12px] font-bold text-[#1c211e]">
                        Nomor Telpon
                    </label>
                    <input
                        type="text"
                        name="no_hp"
                        value="{{ old('no_hp') }}"
                        placeholder="08xxxxxxxxxx"
                        class="h-[48px] w-full rounded-[10px] border border-[#d9d9d9] bg-white px-4 text-[13px] text-[#1c211e] placeholder:text-[#9ca3af] focus:border-[#f28c28] focus:outline-none"
                    >
                </div>
            </div>

            {{-- Row 3: Jenis Kelamin & E-Mail --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-2 block text-[12px] font-bold text-[#1c211e]">
                        Jenis Kelamin
                    </label>
                    <div class="flex h-[48px] items-center gap-6">
                        <label class="inline-flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="jenis_kelamin" value="laki-laki" {{ old('jenis_kelamin', 'laki-laki') === 'laki-laki' ? 'checked' : '' }} class="h-4 w-4 text-[#f28c28] focus:ring-[#f28c28]">
                            <span class="text-[13px] font-semibold text-[#1c211e]">Laki-laki</span>
                        </label>
                        <label class="inline-flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="jenis_kelamin" value="perempuan" {{ old('jenis_kelamin') === 'perempuan' ? 'checked' : '' }} class="h-4 w-4 text-[#f28c28] focus:ring-[#f28c28]">
                            <span class="text-[13px] font-semibold text-[#1c211e]">Perempuan</span>
                        </label>
                    </div>
                </div>

                <div>
                    <label class="mb-2 block text-[12px] font-bold text-[#1c211e]">
                        E-Mail <span class="text-rose-500">*</span>
                    </label>
                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="example@gg.com"
                        required
                        class="h-[48px] w-full rounded-[10px] border px-4 text-[13px] text-[#1c211e] placeholder:text-[#9ca3af] focus:outline-none @error('email') border-rose-500 bg-rose-50 @else border-[#d9d9d9] bg-white focus:border-[#f28c28] @enderror"
                    >
                    @error('email')
                        <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Row 4: Password, Lisensi, Tahun Mulai --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div>
                    <label class="mb-2 block text-[12px] font-bold text-[#1c211e]">
                        Password <span class="text-rose-500">*</span>
                    </label>
                    <input
                        type="password"
                        name="password"
                        placeholder="Minimal 6 karakter"
                        required
                        class="h-[48px] w-full rounded-[10px] border px-4 text-[13px] text-[#1c211e] placeholder:text-[#9ca3af] focus:outline-none @error('password') border-rose-500 bg-rose-50 @else border-[#d9d9d9] bg-white focus:border-[#f28c28] @enderror"
                    >
                    @error('password')
                        <p class="mt-1 text-xs font-semibold text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="mb-2 block text-[12px] font-bold text-[#1c211e]">Lisensi</label>
                    <input
                        type="text"
                        name="lisensi"
                        value="{{ old('lisensi') }}"
                        placeholder="Contoh: Lisensi C"
                        class="h-[48px] w-full rounded-[10px] border border-[#d9d9d9] bg-white px-4 text-[13px] text-[#1c211e] placeholder:text-[#9ca3af] focus:border-[#f28c28] focus:outline-none"
                    >
                </div>

                <div>
                    <label class="mb-2 block text-[12px] font-bold text-[#1c211e]">Tahun Mulai</label>
                    <input
                        type="number"
                        name="tahun_mulai"
                        value="{{ old('tahun_mulai') }}"
                        placeholder="Contoh: 2023"
                        class="h-[48px] w-full rounded-[10px] border border-[#d9d9d9] bg-white px-4 text-[13px] text-[#1c211e] placeholder:text-[#9ca3af] focus:border-[#f28c28] focus:outline-none"
                    >
                </div>
            </div>

            {{-- Foto Profil Dropzone --}}
            <div>
                <label class="mb-2 block text-[12px] font-bold text-[#1c211e]">
                    Foto Profil
                </label>
                <label class="flex h-[104px] w-full cursor-pointer flex-col items-center justify-center gap-1.5 rounded-[12px] border border-dashed border-[#d9d9d9] bg-[#f9fafb] transition hover:border-[#f28c28]">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-[#f28c28] text-white">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                    </div>
                    <span class="text-[13px] font-semibold text-[#6e6e6e]">Klik untuk unggah foto</span>
                    <span class="text-[11px] text-[#9ca3af]">Format JPG/PNG maks. 5MB</span>
                    <input type="file" name="foto" accept="image/*" class="hidden">
                </label>
            </div>

            {{-- Submit Buttons --}}
            <div class="flex items-center justify-end gap-3 pt-4">
                <a
                    href="{{ route('admin.pelatih.index') }}"
                    class="rounded-[10px] bg-[#f0f0f0] px-6 py-2.5 font-display text-base font-bold uppercase tracking-wider text-[#1c211e] transition hover:bg-gray-200"
                >
                    Batal
                </a>
                <button
                    type="submit"
                    class="rounded-[10px] bg-[#f28c28] px-6 py-2.5 font-display text-base font-bold uppercase tracking-wider text-white shadow-sm transition hover:bg-[#d97719] cursor-pointer"
                >
                    Simpan Pelatih
                </button>
            </div>
        </form>
    </div>
@endsection
