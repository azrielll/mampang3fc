@extends('layouts.admin')

@section('title', 'Edit Prestasi')
@section('page-title', 'EDIT PRESTASI')

@section('content')
    <div class="mx-auto max-w-[780px] rounded-[15px] bg-white p-6 sm:p-8 shadow-[0px_8px_12px_rgba(0,0,0,0.15)]">
        <div class="flex items-center justify-between border-b border-gray-100 pb-5">
            <div>
                <h2 class="font-display text-[28px] font-bold leading-tight text-[#1c211e]">
                    Edit Prestasi
                </h2>
                <p class="mt-1 text-[13px] text-[#6e6e6e]">
                    Perbarui data prestasi dan pencapaian murid
                </p>
            </div>
            <a
                href="{{ route('admin.prestasi.index') }}"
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

        <form method="POST" action="{{ route('admin.prestasi.update', $prestasi->id) }}" enctype="multipart/form-data" class="mt-6 space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="nama_prestasi" class="mb-2 block text-[12px] font-bold text-[#1c211e]">
                    Nama Prestasi <span class="text-rose-500">*</span>
                </label>
                <input
                    type="text"
                    id="nama_prestasi"
                    name="nama_prestasi"
                    value="{{ old('nama_prestasi', $prestasi->nama_prestasi) }}"
                    required
                    class="h-[48px] w-full rounded-[10px] border border-[#d9d9d9] bg-white px-4 text-[13px] text-[#1c211e] placeholder:text-[#9ca3af] focus:border-[#f28c28] focus:outline-none"
                >
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="siswa_id" class="mb-2 block text-[12px] font-bold text-[#1c211e]">
                        Siswa <span class="font-normal text-[#6e6e6e]">(kosongkan jika prestasi tim)</span>
                    </label>
                    <select
                        id="siswa_id"
                        name="siswa_id"
                        class="h-[48px] w-full rounded-[10px] border border-[#d9d9d9] bg-white px-4 text-[13px] text-[#1c211e] focus:border-[#f28c28] focus:outline-none"
                    >
                        <option value="">-- Prestasi Tim --</option>
                        @foreach($siswaList as $siswa)
                            <option value="{{ $siswa->id }}" {{ old('siswa_id', $prestasi->siswa_id) == $siswa->id ? 'selected' : '' }}>{{ $siswa->nama }} ({{ $siswa->nis }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="tingkat" class="mb-2 block text-[12px] font-bold text-[#1c211e]">
                        Tingkat <span class="text-rose-500">*</span>
                    </label>
                    <select
                        id="tingkat"
                        name="tingkat"
                        required
                        class="h-[48px] w-full rounded-[10px] border border-[#d9d9d9] bg-white px-4 text-[13px] text-[#1c211e] focus:border-[#f28c28] focus:outline-none"
                    >
                        <option value="sekolah" {{ old('tingkat', $prestasi->tingkat) === 'sekolah' ? 'selected' : '' }}>Sekolah</option>
                        <option value="kecamatan" {{ old('tingkat', $prestasi->tingkat) === 'kecamatan' ? 'selected' : '' }}>Kecamatan</option>
                        <option value="kota" {{ old('tingkat', $prestasi->tingkat) === 'kota' ? 'selected' : '' }}>Kota</option>
                        <option value="provinsi" {{ old('tingkat', $prestasi->tingkat) === 'provinsi' ? 'selected' : '' }}>Provinsi</option>
                        <option value="nasional" {{ old('tingkat', $prestasi->tingkat) === 'nasional' ? 'selected' : '' }}>Nasional</option>
                        <option value="internasional" {{ old('tingkat', $prestasi->tingkat) === 'internasional' ? 'selected' : '' }}>Internasional</option>
                    </select>
                </div>

                <div>
                    <label for="tanggal" class="mb-2 block text-[12px] font-bold text-[#1c211e]">
                        Tanggal <span class="text-rose-500">*</span>
                    </label>
                    <input
                        type="date"
                        id="tanggal"
                        name="tanggal"
                        value="{{ old('tanggal', $prestasi->tanggal->format('Y-m-d')) }}"
                        required
                        class="h-[48px] w-full rounded-[10px] border border-[#d9d9d9] bg-white px-4 text-[13px] text-[#1c211e] focus:border-[#f28c28] focus:outline-none"
                    >
                </div>

                <div>
                    <label for="penyelenggara" class="mb-2 block text-[12px] font-bold text-[#1c211e]">
                        Penyelenggara
                    </label>
                    <input
                        type="text"
                        id="penyelenggara"
                        name="penyelenggara"
                        value="{{ old('penyelenggara', $prestasi->penyelenggara) }}"
                        class="h-[48px] w-full rounded-[10px] border border-[#d9d9d9] bg-white px-4 text-[13px] text-[#1c211e] placeholder:text-[#9ca3af] focus:border-[#f28c28] focus:outline-none"
                    >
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
                >{{ old('keterangan', $prestasi->keterangan) }}</textarea>
            </div>

            <div>
                <label for="foto" class="mb-2 block text-[12px] font-bold text-[#1c211e]">
                    Foto/Sertifikat
                </label>
                <input
                    type="file"
                    id="foto"
                    name="foto"
                    accept="image/*"
                    class="block w-full rounded-[10px] border border-dashed border-[#d9d9d9] bg-gray-50/50 px-4 py-3 text-xs text-gray-600 file:mr-4 file:rounded-[8px] file:border-0 file:bg-[#f28c28]/10 file:px-4 file:py-2 file:text-xs file:font-bold file:text-[#f28c28] hover:file:bg-[#f28c28]/20 focus:border-[#f28c28] focus:outline-none"
                >
                @if($prestasi->foto)
                    <p class="mt-1.5 text-xs font-medium text-[#6e6e6e]">Foto saat ini: {{ $prestasi->foto }}</p>
                @endif
            </div>

            <div class="flex items-center justify-end gap-3 pt-4">
                <a
                    href="{{ route('admin.prestasi.index') }}"
                    class="rounded-[10px] border border-[#d9d9d9] bg-white px-6 py-2.5 font-display text-base font-bold text-[#1c211e] transition hover:bg-gray-50"
                >
                    Batal
                </a>
                <button
                    type="submit"
                    class="cursor-pointer rounded-[10px] bg-[#f28c28] px-6 py-2.5 font-display text-base font-bold text-white shadow-sm transition hover:bg-[#d97719]"
                >
                    Update Prestasi
                </button>
            </div>
        </form>
    </div>
@endsection
