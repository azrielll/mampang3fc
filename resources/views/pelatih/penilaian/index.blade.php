@extends('layouts.pelatih')

@section('title', 'Penilaian Keterampilan')
@section('page-title', 'PENILAIAN')

@section('content')
    <div class="mb-6 px-2">
        <p class="text-[10px] font-bold uppercase tracking-[2.16px] text-[#f28c28]">
            {{ now()->locale('id')->translatedFormat('l, d F Y') }}
        </p>
        <h2 class="mt-1 font-display text-4xl font-bold leading-tight text-black">
            Penilaian Keterampilan
        </h2>
        <p class="mt-1 text-[13px] font-bold text-[#6e6e6e]">
            Rekap skor teknik dasar pemain kelompok usia Anda.
        </p>
    </div>

    <div class="rounded-t-[16px] bg-[#1c211e] p-5 sm:p-8 shadow-lg">
        <div class="mb-6 inline-flex items-center gap-4 rounded-[16px] bg-white px-6 py-4 shadow-sm">
            <div class="flex h-12 w-12 items-center justify-center rounded-[12px] border border-[#f28c28]/30 bg-[#f28c28]/15 text-[#f28c28]">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                </svg>
            </div>
            <div class="flex items-baseline gap-2">
                <span class="font-display text-4xl font-extrabold leading-none text-black">
                    {{ $penilaian->total() }}
                </span>
                <span class="text-xs font-bold text-[#6e6e6e]">
                    Total Penilaian
                </span>
            </div>
        </div>

        <div class="rounded-[16px] bg-white p-5 sm:p-8 shadow-sm">
            <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
                <h3 class="font-display text-xl font-bold uppercase text-black">Daftar Penilaian</h3>
                <a
                    href="{{ route('pelatih.penilaian.create') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-[10px] bg-[#f28c28] px-5 py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-[#d97719]"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                    </svg>
                    <span>Tambah Penilaian</span>
                </a>
            </div>

            <hr class="mb-5 border-gray-200">

            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left text-xs">
                    <thead>
                        <tr class="border-b border-gray-200 text-[10px] font-bold uppercase tracking-wider text-gray-400">
                            <th class="py-3 pr-4"><span class="border-r border-gray-200 pr-4">Tanggal</span></th>
                            <th class="px-4 py-3"><span class="border-r border-gray-200 pr-4">Siswa</span></th>
                            <th class="px-3 py-3 text-center">Passing</th>
                            <th class="px-3 py-3 text-center">Dribbling</th>
                            <th class="px-3 py-3 text-center">Shooting</th>
                            <th class="px-3 py-3 text-center">Control</th>
                            <th class="px-4 py-3 text-center">Rata-rata</th>
                            <th class="py-3 pl-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($penilaian as $p)
                            <tr class="transition hover:bg-gray-50/70">
                                <td class="py-3.5 pr-4 font-semibold text-gray-700">{{ $p->tanggal->format('d M Y') }}</td>
                                <td class="px-4 py-3.5 font-bold text-[#1c211e]">{{ $p->siswa->nama }}</td>
                                <td class="px-3 py-3.5 text-center">{{ $p->passing }}</td>
                                <td class="px-3 py-3.5 text-center">{{ $p->dribbling }}</td>
                                <td class="px-3 py-3.5 text-center">{{ $p->shooting }}</td>
                                <td class="px-3 py-3.5 text-center">{{ $p->ball_control }}</td>
                                <td class="px-4 py-3.5 text-center">
                                    <span class="inline-flex rounded-md bg-[#f28c28]/15 px-2.5 py-0.5 font-display text-sm font-bold text-[#b2671d]">
                                        {{ number_format($p->rataRata(), 1) }}
                                    </span>
                                </td>
                                <td class="py-3.5 pl-4 text-right">
                                    <a
                                        href="{{ route('pelatih.penilaian.show', $p->id) }}"
                                        class="inline-flex items-center gap-1 rounded-[8px] bg-[#1c211e] px-3 py-1.5 text-[11px] font-bold text-white transition hover:bg-black"
                                    >
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-10 text-center text-sm text-gray-400">
                                    Belum ada penilaian.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($penilaian->hasPages())
                <div class="mt-5 border-t border-gray-100 pt-4">
                    {{ $penilaian->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
