@extends('layouts.admin')

@section('title', 'Edit Pelatih')
@section('page-title', 'EDIT PELATIH')

@section('content')
<div class="mx-auto max-w-[780px]">
    <div class="rounded-[15px] bg-white p-8 shadow-sm sm:p-10">
        {{-- Header --}}
        <div class="flex items-start justify-between gap-4">
            <div>
                <h2 class="font-display text-[28px] font-bold leading-tight text-[#1c211e]">
                    Edit Pelatih
                </h2>
                <p class="mt-1 text-[13px] text-[#6e6e6e]">
                    Perbarui data akun dan profil pelatih
                </p>
            </div>
            <a href="{{ route('admin.pelatih.index') }}"
               class="flex size-[40px] shrink-0 items-center justify-center rounded-full bg-[#f0f0f0] text-[#1c211e] transition hover:bg-gray-200"
               title="Kembali">
                <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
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

        <form method="POST" action="{{ route('admin.pelatih.update', $pelatih->id) }}" class="mt-6 space-y-6">
            @csrf
            @method('PUT')

            {{-- Data Akun --}}
            <div>
                <h3 class="mb-4 border-b border-gray-100 pb-2 font-display text-lg font-bold uppercase tracking-wider text-[#f28c28]">
                    Data Akun
                </h3>
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <label for="name" class="block text-[12px] font-bold text-[#1c211e]">
                            Nama Lengkap <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="name" name="name" value="{{ old('name', $pelatih->user->name) }}" required
                               class="mt-2 w-full rounded-[8px] border border-[#d9d9d9] bg-white px-3.5 py-2.5 text-sm text-[#1c211e] focus:border-[#f28c28] focus:outline-none">
                    </div>

                    <div>
                        <label for="email" class="block text-[12px] font-bold text-[#1c211e]">
                            E-Mail <span class="text-red-500">*</span>
                        </label>
                        <input type="email" id="email" name="email" value="{{ old('email', $pelatih->user->email) }}" required
                               class="mt-2 w-full rounded-[8px] border border-[#d9d9d9] bg-white px-3.5 py-2.5 text-sm text-[#1c211e] focus:border-[#f28c28] focus:outline-none">
                    </div>

                    <div>
                        <label for="is_active" class="block text-[12px] font-bold text-[#1c211e]">
                            Status <span class="text-red-500">*</span>
                        </label>
                        <select id="is_active" name="is_active" required
                                class="mt-2 w-full rounded-[8px] border border-[#d9d9d9] bg-white px-3.5 py-2.5 text-sm text-[#1c211e] focus:border-[#f28c28] focus:outline-none">
                            <option value="1" {{ old('is_active', $pelatih->user->is_active) ? 'selected' : '' }}>Aktif</option>
                            <option value="0" {{ !old('is_active', $pelatih->user->is_active) ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                    </div>

                    <div>
                        <label for="password" class="block text-[12px] font-bold text-[#1c211e]">
                            Password Baru
                        </label>
                        <input type="password" id="password" name="password" autocomplete="new-password"
                               placeholder="Kosongkan jika tidak ganti"
                               class="mt-2 w-full rounded-[8px] border border-[#d9d9d9] bg-white px-3.5 py-2.5 text-sm text-[#1c211e] focus:border-[#f28c28] focus:outline-none">
                        <p class="mt-1 text-[11px] text-[#6e6e6e]">Minimal 8 karakter. Isi hanya jika ingin reset password pelatih.</p>
                    </div>
                </div>
            </div>

            {{-- Data Pelatih --}}
            <div>
                <h3 class="mb-4 border-b border-gray-100 pb-2 font-display text-lg font-bold uppercase tracking-wider text-[#f28c28]">
                    Data Pelatih
                </h3>
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <label for="kelompok_usia_id" class="block text-[12px] font-bold text-[#1c211e]">
                            Kelompok Usia <span class="text-red-500">*</span>
                        </label>
                        <select id="kelompok_usia_id" name="kelompok_usia_id" required
                                class="mt-2 w-full rounded-[8px] border border-[#d9d9d9] bg-white px-3.5 py-2.5 text-sm text-[#1c211e] focus:border-[#f28c28] focus:outline-none">
                            @foreach($kelompokList as $k)
                                <option value="{{ $k->id }}" {{ old('kelompok_usia_id', $pelatih->kelompok_usia_id) == $k->id ? 'selected' : '' }}>
                                    {{ $k->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="posisi" class="block text-[12px] font-bold text-[#1c211e]">
                            Posisi <span class="text-red-500">*</span>
                        </label>
                        <select id="posisi" name="posisi" required
                                class="mt-2 w-full rounded-[8px] border border-[#d9d9d9] bg-white px-3.5 py-2.5 text-sm text-[#1c211e] focus:border-[#f28c28] focus:outline-none">
                            <option value="Pembina" {{ old('posisi', $pelatih->posisi) === 'Pembina' ? 'selected' : '' }}>Pembina</option>
                            <option value="Kepala Pelatih" {{ in_array(old('posisi', $pelatih->posisi), ['Kepala Pelatih', 'Pelatih Kepala']) ? 'selected' : '' }}>Kepala Pelatih</option>
                            <option value="Asisten Pelatih" {{ old('posisi', $pelatih->posisi) === 'Asisten Pelatih' ? 'selected' : '' }}>Asisten Pelatih</option>
                        </select>
                    </div>

                    <div>
                        <label for="lisensi" class="block text-[12px] font-bold text-[#1c211e]">
                            Lisensi
                        </label>
                        <input type="text" id="lisensi" name="lisensi" value="{{ old('lisensi', $pelatih->lisensi) }}"
                               placeholder="Contoh: Lisensi C"
                               class="mt-2 w-full rounded-[8px] border border-[#d9d9d9] bg-white px-3.5 py-2.5 text-sm text-[#1c211e] focus:border-[#f28c28] focus:outline-none">
                    </div>

                    <div>
                        <label for="tahun_mulai" class="block text-[12px] font-bold text-[#1c211e]">
                            Tahun Mulai
                        </label>
                        <input type="number" id="tahun_mulai" name="tahun_mulai" value="{{ old('tahun_mulai', $pelatih->tahun_mulai) }}"
                               placeholder="Contoh: 2023"
                               class="mt-2 w-full rounded-[8px] border border-[#d9d9d9] bg-white px-3.5 py-2.5 text-sm text-[#1c211e] focus:border-[#f28c28] focus:outline-none">
                    </div>
                </div>
            </div>

            {{-- Actions --}}
            <div class="flex items-center justify-end gap-3 pt-2">
                <a href="{{ route('admin.pelatih.index') }}"
                   class="inline-flex h-[44px] items-center justify-center rounded-[10px] border border-[#d9d9d9] bg-white px-6 text-[13px] font-bold text-[#1c211e] transition hover:bg-gray-50">
                    Batal
                </a>
                <button type="submit"
                        class="inline-flex h-[44px] cursor-pointer items-center justify-center rounded-[10px] bg-[#f28c28] px-6 text-[13px] font-bold text-white shadow-[0_4px_4px_rgba(242,140,40,0.25)] transition hover:bg-[#d97719]">
                    Update Pelatih
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
