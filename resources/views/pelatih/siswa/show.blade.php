@extends('layouts.pelatih')

@section('title', 'Detail Siswa')
@section('page-title', 'DETAIL SISWA')

@section('content')
    <div class="mb-6 flex flex-col gap-4 px-2 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-[10px] font-bold uppercase tracking-[2.16px] text-[#f28c28]">
                NIS: {{ $siswa->nis }}
            </p>
            <h2 class="mt-1 font-display text-4xl font-bold leading-tight text-black">
                {{ $siswa->nama }}
            </h2>
            <p class="mt-1 text-[13px] font-bold text-[#6e6e6e]">
                Kelas {{ $siswa->kelas }} &bull; Posisi: {{ $siswa->posisi ?? '-' }}
            </p>
        </div>

        <a
            href="{{ route('pelatih.siswa.index') }}"
            class="inline-flex items-center justify-center gap-2 rounded-[10px] bg-[#1c211e] px-5 py-2.5 font-display text-sm font-bold uppercase tracking-wider text-white transition hover:bg-black"
        >
            &larr; Kembali
        </a>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        {{-- Left: Profile Card --}}
        <div class="lg:col-span-4">
            <div class="rounded-[16px] bg-[#1c211e] p-6 text-white shadow-lg">
                <div class="flex flex-col items-center text-center">
                    <div class="flex h-24 w-24 items-center justify-center rounded-full border-4 border-[#f28c28] bg-white/10 font-display text-4xl font-bold text-[#f28c28]">
                        {{ strtoupper(substr($siswa->nama, 0, 1)) }}
                    </div>
                    <h3 class="mt-4 font-display text-2xl font-bold text-white">{{ $siswa->nama }}</h3>
                    <p class="text-xs font-mono text-[#c5c5c5]">NIS: {{ $siswa->nis }}</p>
                </div>

                <div class="mt-6 divide-y divide-white/10 border-t border-white/10 text-xs">
                    <div class="flex justify-between py-3">
                        <span class="text-[#9a9a9a]">Kelas</span>
                        <span class="font-bold text-white">{{ $siswa->kelas }}</span>
                    </div>
                    <div class="flex justify-between py-3">
                        <span class="text-[#9a9a9a]">Posisi</span>
                        <span class="font-bold text-white">{{ $siswa->posisi ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between py-3">
                        <span class="text-[#9a9a9a]">No. Punggung</span>
                        <span class="font-bold text-[#f28c28]">{{ $siswa->nomor_punggung ?? '-' }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right: Penilaian & Presensi --}}
        <div class="lg:col-span-8 space-y-6">
            {{-- Riwayat Penilaian --}}
            <div class="rounded-[16px] bg-white p-6 shadow-sm">
                <h3 class="font-display text-xl font-bold uppercase text-black mb-4">Riwayat Penilaian</h3>
                @if($penilaian->count() > 0)
                    <div class="overflow-x-auto rounded-[12px] border border-gray-200">
                        <table class="w-full border-collapse text-left text-xs">
                            <thead class="bg-[#1c211e] text-white">
                                <tr>
                                    <th class="px-4 py-3 font-display text-xs font-bold uppercase tracking-wider">Tanggal</th>
                                    <th class="px-3 py-3 font-display text-xs font-bold uppercase tracking-wider text-center">Passing</th>
                                    <th class="px-3 py-3 font-display text-xs font-bold uppercase tracking-wider text-center">Dribbling</th>
                                    <th class="px-3 py-3 font-display text-xs font-bold uppercase tracking-wider text-center">Shooting</th>
                                    <th class="px-3 py-3 font-display text-xs font-bold uppercase tracking-wider text-center">Control</th>
                                    <th class="px-4 py-3 font-display text-xs font-bold uppercase tracking-wider text-center">Rata-rata</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 bg-white">
                                @foreach($penilaian as $p)
                                    <tr class="hover:bg-gray-50/70">
                                        <td class="px-4 py-3 font-semibold text-gray-800">{{ $p->tanggal->format('d M Y') }}</td>
                                        <td class="px-3 py-3 text-center">{{ $p->passing }}</td>
                                        <td class="px-3 py-3 text-center">{{ $p->dribbling }}</td>
                                        <td class="px-3 py-3 text-center">{{ $p->shooting }}</td>
                                        <td class="px-3 py-3 text-center">{{ $p->ball_control }}</td>
                                        <td class="px-4 py-3 text-center font-display text-sm font-bold text-[#f28c28]">
                                            {{ number_format($p->rataRata(), 1) }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="rounded-xl bg-gray-50 py-8 text-center text-xs font-semibold text-gray-400">Belum ada penilaian.</p>
                @endif
            </div>

            {{-- Riwayat Presensi --}}
            <div class="rounded-[16px] bg-white p-6 shadow-sm">
                <h3 class="font-display text-xl font-bold uppercase text-black mb-4">Riwayat Presensi</h3>
                @if($presensi->count() > 0)
                    <div class="overflow-x-auto rounded-[12px] border border-gray-200">
                        <table class="w-full border-collapse text-left text-xs">
                            <thead class="bg-[#1c211e] text-white">
                                <tr>
                                    <th class="px-4 py-3 font-display text-xs font-bold uppercase tracking-wider">Tanggal</th>
                                    <th class="px-4 py-3 font-display text-xs font-bold uppercase tracking-wider text-right">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 bg-white">
                                @foreach($presensi as $p)
                                    @php
                                        $badgeClass = match($p->status) {
                                            'hadir' => 'bg-emerald-100 text-emerald-800',
                                            'izin' => 'bg-amber-100 text-amber-800',
                                            'sakit' => 'bg-sky-100 text-sky-800',
                                            default => 'bg-rose-100 text-rose-800',
                                        };
                                    @endphp
                                    <tr class="hover:bg-gray-50/70">
                                        <td class="px-4 py-3 font-semibold text-gray-800">{{ $p->jadwalLatihan->tanggal->format('d M Y') }}</td>
                                        <td class="px-4 py-3 text-right">
                                            <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $badgeClass }}">
                                                {{ ucfirst($p->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="rounded-xl bg-gray-50 py-8 text-center text-xs font-semibold text-gray-400">Belum ada presensi.</p>
                @endif
            </div>
        </div>
    </div>
@endsection
