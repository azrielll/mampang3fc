@extends('layouts.pelatih')

@section('title', 'Input Presensi')
@section('page-title', 'INPUT PRESENSI')

@section('content')
    <div class="mb-6 flex flex-col gap-4 px-2 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-[10px] font-bold uppercase tracking-[2.16px] text-[#f28c28]">
                {{ $jadwal->tanggal->format('d M Y') }} &bull; {{ $jadwal->waktu_mulai }} - {{ $jadwal->waktu_selesai }}
            </p>
            <h2 class="mt-1 font-display text-4xl font-bold leading-tight text-black">
                Input Presensi {{ $jadwal->kelompokUsia->nama ?? '' }}
            </h2>
            <p class="mt-1 text-[13px] font-bold text-[#6e6e6e]">
                Lokasi: {{ $jadwal->lokasi }} @if($jadwal->materi) &bull; Materi: {{ $jadwal->materi }} @endif
            </p>
        </div>

        <a
            href="{{ route('pelatih.presensi.index') }}"
            class="inline-flex items-center justify-center gap-2 rounded-[10px] bg-[#1c211e] px-5 py-2.5 font-display text-sm font-bold uppercase tracking-wider text-white transition hover:bg-black"
        >
            &larr; Kembali
        </a>
    </div>

    <div class="rounded-[15px] bg-white p-6 sm:p-8 shadow-sm">
        <form method="POST" action="{{ route('pelatih.presensi.store', $jadwal->id) }}">
            @csrf

            <div class="overflow-x-auto rounded-[12px] border border-gray-200">
                <table class="w-full border-collapse text-left text-sm">
                    <thead class="bg-[#1c211e] text-white">
                        <tr>
                            <th class="px-4 py-3.5 font-display text-sm font-bold uppercase tracking-wider">Nama Siswa</th>
                            <th class="px-4 py-3.5 font-display text-sm font-bold uppercase tracking-wider w-56">Status Kehadiran</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white">
                        @forelse($siswaList as $siswa)
                            <tr class="hover:bg-gray-50/80 transition-colors">
                                <td class="px-4 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#1c211e] font-display text-sm font-bold text-[#f28c28]">
                                            {{ strtoupper(substr($siswa->nama, 0, 1)) }}
                                        </div>
                                        <div>
                                            <p class="font-semibold text-gray-900">{{ $siswa->nama }}</p>
                                            <p class="text-[11px] font-mono text-gray-500">NIS: {{ $siswa->nis }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3.5">
                                    <select
                                        name="presensi[{{ $siswa->id }}]"
                                        required
                                        class="w-full rounded-[10px] border border-gray-200 bg-gray-50 px-3.5 py-2 text-sm font-medium text-black focus:border-[#f28c28] focus:bg-white focus:outline-none"
                                    >
                                        <option value="hadir" {{ ($presensiExisting[$siswa->id] ?? '') === 'hadir' ? 'selected' : '' }}>Hadir</option>
                                        <option value="izin" {{ ($presensiExisting[$siswa->id] ?? '') === 'izin' ? 'selected' : '' }}>Izin</option>
                                        <option value="sakit" {{ ($presensiExisting[$siswa->id] ?? '') === 'sakit' ? 'selected' : '' }}>Sakit</option>
                                        <option value="alpa" {{ ($presensiExisting[$siswa->id] ?? '') === 'alpa' ? 'selected' : '' }}>Alpa</option>
                                    </select>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="px-4 py-10 text-center text-sm text-gray-500">
                                    Tidak ada siswa aktif pada kelompok usia ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($siswaList->count() > 0)
                <div class="mt-6 flex justify-end">
                    <button
                        type="submit"
                        class="inline-flex items-center gap-2 rounded-[10px] bg-[#f28c28] px-6 py-2.5 font-display text-base font-bold uppercase tracking-wider text-white shadow-sm transition hover:bg-[#d97719] cursor-pointer"
                    >
                        Simpan Presensi
                    </button>
                </div>
            @endif
        </form>
    </div>
@endsection
