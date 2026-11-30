@extends('layouts.admin')

@section('title', 'Edit Jadwal Latihan')
@section('page-title', 'EDIT JADWAL LATIHAN')

@section('content')
    <div
        class="mx-auto max-w-[720px] rounded-[15px] bg-white p-6 sm:p-8 shadow-[0px_8px_12px_rgba(0,0,0,0.15)]"
        x-data="{
            waktuMulai: '{{ old('waktu_mulai', $jadwal->waktu_mulai) }}',
            waktuSelesai: '{{ old('waktu_selesai', $jadwal->waktu_selesai) }}'
        }"
    >
        {{-- Header --}}
        <div class="flex items-center justify-between border-b border-gray-100 pb-5">
            <div>
                <h2 class="font-display text-[28px] font-bold leading-tight text-[#1c211e]">
                    Edit Jadwal Latihan
                </h2>
                <p class="mt-1 text-[13px] text-[#6e6e6e]">
                    Perbarui jadwal dan detail latihan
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

        @if ($errors->any())
            <div class="mt-5 rounded-[10px] border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                <ul class="list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.jadwal.update', $jadwal->id) }}" class="mt-6 space-y-5">
            @csrf
            @method('PUT')

            {{-- Row 1: Tanggal & Sesi/Materi --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-2 block text-[12px] font-bold text-[#1c211e]">
                        Tanggal <span class="text-rose-500">*</span>
                    </label>
                    <input
                        type="date"
                        name="tanggal"
                        value="{{ old('tanggal', $jadwal->tanggal->format('Y-m-d')) }}"
                        required
                        class="h-[48px] w-full rounded-[10px] border border-[#d9d9d9] bg-white px-4 text-[13px] text-[#1c211e] focus:border-[#f28c28] focus:outline-none"
                    >
                </div>

                <div>
                    <label class="mb-2 block text-[12px] font-bold text-[#1c211e]">
                        Sesi / Materi Latihan
                    </label>
                    <input
                        type="text"
                        name="materi"
                        value="{{ old('materi', $jadwal->materi) }}"
                        placeholder="Contoh: Ball control dan heading"
                        class="h-[48px] w-full rounded-[10px] border border-[#d9d9d9] bg-white px-4 text-[13px] text-[#1c211e] placeholder:text-[#9ca3af] focus:border-[#f28c28] focus:outline-none"
                    >
                </div>
            </div>

            {{-- Row 2: Waktu Mulai & Waktu Selesai --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-2 block text-[12px] font-bold text-[#1c211e]">
                        Waktu Mulai <span class="text-rose-500">*</span>
                    </label>
                    <select
                        name="waktu_mulai"
                        x-model="waktuMulai"
                        @change="waktuSelesai = waktuMulai === '19:00' ? '21:00' : '18:00'"
                        required
                        class="h-[48px] w-full rounded-[10px] border border-[#d9d9d9] bg-white px-4 text-[13px] text-[#1c211e] focus:border-[#f28c28] focus:outline-none"
                    >
                        <option value="16:00" {{ old('waktu_mulai', $jadwal->waktu_mulai) === '16:00' ? 'selected' : '' }}>16:00</option>
                        <option value="19:00" {{ old('waktu_mulai', $jadwal->waktu_mulai) === '19:00' ? 'selected' : '' }}>19:00</option>
                    </select>
                </div>

                <div>
                    <label class="mb-2 block text-[12px] font-bold text-[#1c211e]">
                        Waktu Selesai <span class="text-rose-500">*</span>
                    </label>
                    <input
                        type="time"
                        name="waktu_selesai"
                        x-model="waktuSelesai"
                        required
                        class="h-[48px] w-full rounded-[10px] border border-[#d9d9d9] bg-white px-4 text-[13px] text-[#1c211e] focus:border-[#f28c28] focus:outline-none"
                    >
                </div>
            </div>

            {{-- Row 3: Kelompok & Lokasi --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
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
                            <option value="{{ $k->id }}" {{ old('kelompok_usia_id', $jadwal->kelompok_usia_id) == $k->id ? 'selected' : '' }}>
                                {{ $k->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="mb-2 block text-[12px] font-bold text-[#1c211e]">
                        Status <span class="text-rose-500">*</span>
                    </label>
                    <select
                        name="status"
                        required
                        class="h-[48px] w-full rounded-[10px] border border-[#d9d9d9] bg-white px-4 text-[13px] text-[#1c211e] focus:border-[#f28c28] focus:outline-none"
                    >
                        <option value="terjadwal" {{ old('status', $jadwal->status) === 'terjadwal' ? 'selected' : '' }}>Terjadwal</option>
                        <option value="berlangsung" {{ old('status', $jadwal->status) === 'berlangsung' ? 'selected' : '' }}>Berlangsung</option>
                        <option value="selesai" {{ old('status', $jadwal->status) === 'selesai' ? 'selected' : '' }}>Selesai</option>
                        <option value="dibatalkan" {{ old('status', $jadwal->status) === 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                </div>
            </div>

            {{-- Row 4: Lokasi (full width) --}}
            <div>
                <label class="mb-2 block text-[12px] font-bold text-[#1c211e]">
                    Lokasi <span class="text-rose-500">*</span>
                </label>
                <select
                    name="lokasi"
                    required
                    class="h-[48px] w-full rounded-[10px] border border-[#d9d9d9] bg-white px-4 text-[13px] text-[#1c211e] focus:border-[#f28c28] focus:outline-none"
                >
                    <option value="Lapangan SDN Mampang 3" {{ old('lokasi', $jadwal->lokasi) === 'Lapangan SDN Mampang 3' ? 'selected' : '' }}>Lapangan SDN Mampang 3</option>
                    <option value="Lapangan Mini Soccer Silika Pasput" {{ old('lokasi', $jadwal->lokasi) === 'Lapangan Mini Soccer Silika Pasput' ? 'selected' : '' }}>Lapangan Mini Soccer Silika Pasput</option>
                    <option value="Gor Bahar" {{ old('lokasi', $jadwal->lokasi) === 'Gor Bahar' ? 'selected' : '' }}>Gor Bahar</option>
                </select>
            </div>

            {{-- Row 5: Keterangan --}}
            <div>
                <label class="mb-2 block text-[12px] font-bold text-[#1c211e]">
                    Keterangan
                </label>
                <textarea
                    name="keterangan"
                    rows="3"
                    placeholder="Tambahkan keterangan..."
                    class="w-full rounded-[10px] border border-[#d9d9d9] bg-white px-4 py-3 text-[13px] text-[#1c211e] placeholder:text-[#9ca3af] focus:border-[#f28c28] focus:outline-none"
                >{{ old('keterangan', $jadwal->keterangan) }}</textarea>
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
                    class="cursor-pointer rounded-[10px] bg-[#f28c28] px-6 py-2.5 font-display text-base font-bold text-white shadow-sm transition hover:bg-[#d97719]"
                >
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
@endsection
