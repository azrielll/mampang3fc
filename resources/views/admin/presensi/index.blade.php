@extends('layouts.admin')

@section('title', 'Absensi')
@section('page-title', 'ABSENSI')

@section('content')
    {{-- Header Section --}}
    <div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
        <div>
            <p class="font-sans text-[10px] font-bold uppercase tracking-[2.16px] text-[#f28c28]">
                {{ now()->locale('id')->translatedFormat('l, d F Y') }}
            </p>
            <h1 class="mt-1 font-display text-[38px] font-bold leading-none text-black uppercase">
                Catat Absensi Latihan
            </h1>
            <p class="mt-1.5 text-[13px] font-bold text-[#6e6e6e]">
                Tandai kehadiran dan beri nilai seluruh peserta.
            </p>
        </div>

        {{-- Mini Calendar Box (sesuai Figma node 387:955) --}}
        @php
            $today = now();
            $daysInMonth = $today->daysInMonth;
            $currentDay = $today->day;
        @endphp
        <div class="hidden shrink-0 rounded-[15px] border border-[#555] p-3.5 sm:block" style="background: linear-gradient(90deg, rgba(242, 140, 40, 0.05) 0%, rgba(28, 33, 30, 0.95) 100%); width: 340px;">
            <div class="flex items-center gap-3">
                {{-- Date Badge --}}
                <div class="w-12 shrink-0 overflow-hidden rounded-[5px] text-center shadow">
                    <div class="bg-[#f28c28] py-0.5 font-display text-[11px] font-bold text-black uppercase">
                        {{ $today->locale('id')->translatedFormat('D') }}
                    </div>
                    <div class="bg-[#d9d9d9] py-1 text-black">
                        <div class="font-display text-xl font-bold leading-none">{{ $today->format('d') }}</div>
                        <div class="font-display text-[10px] font-bold uppercase">{{ $today->locale('id')->translatedFormat('M') }}</div>
                    </div>
                </div>

                {{-- Month Grid Days --}}
                <div class="grid flex-1 grid-cols-7 gap-y-1 text-center font-display text-[11px] font-semibold text-white/80">
                    @for($d = 1; $d <= min(28, $daysInMonth); $d++)
                        <span class="{{ $d === $currentDay ? 'text-[#f28c28] font-bold underline' : '' }}">
                            {{ $d }}
                        </span>
                    @endfor
                </div>
            </div>
        </div>
    </div>

    {{-- Main Container (Dark header top with rounded-t-[15px], Figma node 220:951) --}}
    <div class="overflow-hidden rounded-[15px] bg-[#1c211e] shadow-sm">
        {{-- Top Dark Bar: Sesi Latihan Selector & StatisCard Kehadiran --}}
        <div class="flex flex-col gap-4 p-6 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex flex-wrap items-center gap-3">
                <span class="rounded-[8px] bg-[#f28c28] px-3 py-1 font-display text-xs font-bold uppercase tracking-wider text-white">
                    Sesi Latihan Aktif
                </span>
                @if($activeJadwal)
                    <div class="text-white">
                        <div class="font-display text-lg font-bold">
                            {{ $activeJadwal->kelompokUsia->nama ?? 'Semua Kelompok' }} &bull; {{ $activeJadwal->lokasi }}
                        </div>
                        <div class="text-xs text-[#dadada]">
                            {{ $activeJadwal->tanggal->format('d M Y') }} ({{ $activeJadwal->waktu_mulai }} - {{ $activeJadwal->waktu_selesai }})
                        </div>
                    </div>
                @else
                    <div class="text-sm text-gray-400">
                        Tidak ada jadwal latihan terdaftar hari ini.
                    </div>
                @endif

                @if($allJadwal->count() > 1)
                    <form method="GET" action="{{ route('admin.presensi.index') }}" class="inline-block ml-2">
                        <input type="hidden" name="kelompok_id" value="{{ request('kelompok_id') }}">
                        <input type="hidden" name="search" value="{{ request('search') }}">
                        <select
                            name="jadwal_id"
                            onchange="this.form.submit()"
                            class="rounded-[8px] border border-white/20 bg-white/10 px-3 py-1.5 text-xs text-white focus:bg-[#1c211e] focus:outline-none"
                        >
                            @foreach($allJadwal as $j)
                                <option value="{{ $j->id }}" class="bg-[#1c211e] text-white" {{ ($activeJadwal && $activeJadwal->id === $j->id) ? 'selected' : '' }}>
                                    {{ $j->tanggal->format('d M') }} - {{ $j->kelompokUsia->nama ?? 'Umum' }} ({{ $j->lokasi }})
                                </option>
                            @endforeach
                        </select>
                    </form>
                @endif
            </div>

            {{-- StatisCard Kehadiran (Figma node 220:1162) --}}
            <div class="flex h-[74px] w-full items-center justify-between rounded-[15px] bg-white px-5 shadow-sm sm:w-[220px]">
                <div class="flex items-center gap-3.5">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-[5px] bg-[#c8ffcc] shadow-[inset_4px_0px_4px_rgba(0,0,0,0.15)]">
                        <svg class="h-6 w-6 text-[#1c211e]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <div>
                        <div class="font-display text-3xl font-bold leading-none text-[#1c211e]">{{ $persentaseKehadiran }}%</div>
                        <div class="font-display text-xs text-[#1c211e]/80">Kehadiran</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- White Body Table Container --}}
        <div class="rounded-t-[15px] bg-white p-6 sm:p-8">
            {{-- Toolbar: Search Bar & Dropdown Kelompok --}}
            <form method="GET" action="{{ route('admin.presensi.index') }}" class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                @if($activeJadwal)
                    <input type="hidden" name="jadwal_id" value="{{ $activeJadwal->id }}">
                @endif

                <div class="flex flex-1 flex-wrap items-center gap-3">
                    {{-- Search Bar --}}
                    <div class="relative w-full max-w-[280px]">
                        <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <input
                            type="text"
                            name="search"
                            value="{{ $search }}"
                            placeholder="Cari data siswa..."
                            class="h-[38px] w-full rounded-[10px] border border-[#d9d9d9] bg-white pl-10 pr-4 text-xs text-black placeholder:text-gray-400 focus:border-[#f28c28] focus:outline-none"
                        >
                    </div>

                    {{-- Dropdown Kelompok --}}
                    <select
                        name="kelompok_id"
                        onchange="this.form.submit()"
                        class="h-[38px] rounded-[10px] border border-[#d9d9d9] bg-white px-4 text-xs font-medium text-black focus:border-[#f28c28] focus:outline-none"
                    >
                        <option value="">Semua Kelompok</option>
                        @foreach($kelompokList as $k)
                            <option value="{{ $k->id }}" {{ $kelompokId == $k->id ? 'selected' : '' }}>
                                {{ $k->nama }}
                            </option>
                        @endforeach
                    </select>

                    <button
                        type="submit"
                        class="h-[38px] rounded-[10px] bg-[#1c211e] px-4 font-display text-xs font-bold uppercase tracking-wider text-white hover:bg-black"
                    >
                        Filter
                    </button>

                    @if($search || request('kelompok_id'))
                        <a
                            href="{{ route('admin.presensi.index', $activeJadwal ? ['jadwal_id' => $activeJadwal->id] : []) }}"
                            class="text-xs font-semibold text-gray-500 hover:text-[#f28c28]"
                        >
                            Reset
                        </a>
                    @endif
                </div>

                {{-- Action / Quick Save --}}
                @if($activeJadwal)
                    <div class="text-right">
                        <button
                            type="button"
                            onclick="document.getElementById('form-batch-presensi').submit()"
                            class="inline-flex items-center gap-2 rounded-[10px] bg-[#f28c28] px-5 py-2 font-display text-xs font-bold uppercase tracking-wider text-white shadow-sm transition hover:bg-[#d97719] cursor-pointer"
                        >
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span>Simpan Semua Absensi</span>
                        </button>
                    </div>
                @endif
            </form>

            {{-- Table with Segmented Buttons (Figma node 220:963) --}}
            @if($activeJadwal)
                <form id="form-batch-presensi" method="POST" action="{{ route('admin.presensi.store', $activeJadwal->id) }}">
                    @csrf
            @endif

            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left text-sm">
                    <thead>
                        <tr class="border-b border-gray-200 text-[#6e6e6e]">
                            <th class="pb-3 font-display text-[11px] font-bold uppercase tracking-[1px]">Nama Siswa</th>
                            <th class="pb-3 font-display text-[11px] font-bold uppercase tracking-[1px]">U-Code / Kelas</th>
                            <th class="pb-3 font-display text-[11px] font-bold uppercase tracking-[1px]">Kelompok</th>
                            <th class="pb-3 font-display text-[11px] font-bold uppercase tracking-[1px]">Status Kehadiran</th>
                            <th class="pb-3 font-display text-[11px] font-bold uppercase tracking-[1px] text-right">Simpan Nilai &amp; Absen</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($siswa as $s)
                            @php
                                $currentStatus = $presensiExisting[$s->id] ?? 'hadir';
                            @endphp
                            <tr class="hover:bg-gray-50/80 transition-colors" x-data="{ status: '{{ $currentStatus }}' }">
                                {{-- Nama Siswa & Avatar --}}
                                <td class="py-3.5 pr-4">
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#1c211e] font-display text-xs font-bold text-[#f28c28]">
                                            {{ strtoupper(substr($s->nama, 0, 1)) }}
                                        </div>
                                        <span class="font-sans text-xs font-bold text-black">{{ $s->nama }}</span>
                                    </div>
                                </td>

                                {{-- U-Code / Kelas --}}
                                <td class="py-3.5 pr-4 font-sans text-xs text-black">
                                    {{ $s->nis }} / {{ $s->kelas }}
                                </td>

                                {{-- Kelompok --}}
                                <td class="py-3.5 pr-4 font-sans text-xs text-black">
                                    {{ $s->kelompokUsia->nama ?? '-' }}
                                </td>

                                {{-- Segmented Pill Buttons (Figma node 220:1183) --}}
                                <td class="py-3.5 pr-4">
                                    <input type="hidden" name="presensi[{{ $s->id }}]" :value="status">
                                    <div class="inline-flex h-[28px] items-center rounded-[5px] bg-[#d9d9d9] p-0.5">
                                        <button
                                            type="button"
                                            @click="status = 'hadir'"
                                            :class="status === 'hadir' ? 'bg-[#197348] text-white font-bold shadow-sm' : 'text-[#777] hover:text-black'"
                                            class="rounded-[4px] px-2.5 py-1 text-[9px] transition-colors cursor-pointer leading-none"
                                        >
                                            Hadir
                                        </button>
                                        <button
                                            type="button"
                                            @click="status = 'izin'"
                                            :class="status === 'izin' ? 'bg-[#2563eb] text-white font-bold shadow-sm' : 'text-[#777] hover:text-black'"
                                            class="rounded-[4px] px-2.5 py-1 text-[9px] transition-colors cursor-pointer leading-none"
                                        >
                                            Izin
                                        </button>
                                        <button
                                            type="button"
                                            @click="status = 'sakit'"
                                            :class="status === 'sakit' ? 'bg-[#d97706] text-white font-bold shadow-sm' : 'text-[#777] hover:text-black'"
                                            class="rounded-[4px] px-2.5 py-1 text-[9px] transition-colors cursor-pointer leading-none"
                                        >
                                            Sakit
                                        </button>
                                        <button
                                            type="button"
                                            @click="status = 'alpa'"
                                            :class="status === 'alpa' ? 'bg-[#dc2626] text-white font-bold shadow-sm' : 'text-[#777] hover:text-black'"
                                            class="rounded-[4px] px-2.5 py-1 text-[9px] transition-colors cursor-pointer leading-none"
                                        >
                                            Alpa
                                        </button>
                                    </div>
                                </td>

                                {{-- Simpan Nilai & Absen Button (Figma node 176:549 EditBtn) --}}
                                <td class="py-3.5 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        @if($activeJadwal)
                                            <button
                                                type="submit"
                                                title="Simpan Absen Siswa Ini"
                                                class="flex h-7 w-7 items-center justify-center rounded-[5px] bg-[rgba(43,167,255,0.25)] text-[#0284c7] transition hover:bg-[#0284c7] hover:text-white cursor-pointer shadow-sm"
                                            >
                                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                                </svg>
                                            </button>
                                        @endif
                                        <a
                                            href="{{ route('admin.siswa.show', $s->id) }}"
                                            title="Beri Nilai / Profil Siswa"
                                            class="flex h-7 w-7 items-center justify-center rounded-[5px] bg-gray-100 text-gray-700 transition hover:bg-[#1c211e] hover:text-white"
                                        >
                                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                            </svg>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-10 text-center text-xs text-gray-500">
                                    Tidak ada data siswa ditemukan untuk kriteria ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($activeJadwal)
                </form>
            @endif

            {{-- Footer Pagination (Figma node 220:955) --}}
            <div class="mt-6 flex flex-col items-center justify-between gap-3 border-t border-gray-100 pt-4 sm:flex-row">
                <div class="text-[11px] text-[#6e6e6e]">
                    Halaman {{ $siswa->currentPage() }} dari {{ max(1, $siswa->lastPage()) }} &bull; Total {{ $siswa->total() }} Siswa
                </div>

                @if($siswa->hasPages())
                    <div>
                        {{ $siswa->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
