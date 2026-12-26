@extends('layouts.pelatih')

@section('title', 'Jadwal Latihan')
@section('page-title', 'JADWAL LATIHAN')

@section('content')
    <div class="mb-6 px-2">
        <p class="text-[10px] font-bold uppercase tracking-[2.16px] text-[#f28c28]">
            {{ now()->locale('id')->translatedFormat('l, d F Y') }}
        </p>
        <h2 class="mt-1 font-display text-4xl font-bold leading-tight text-black">
            Jadwal Latihan
        </h2>
        <p class="mt-1 text-[13px] font-bold text-[#6e6e6e]">
            Jadwal sesi latihan untuk kelompok usia binaan Anda.
        </p>
    </div>

    <div class="rounded-t-[16px] bg-[#1c211e] p-5 sm:p-8 shadow-lg">
        <div class="mb-6 inline-flex items-center gap-4 rounded-[16px] bg-white px-6 py-4 shadow-sm">
            <div class="flex h-12 w-12 items-center justify-center rounded-[12px] border border-[#f28c28]/30 bg-[#f28c28]/15 text-[#f28c28]">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
            <div class="flex items-baseline gap-2">
                <span class="font-display text-4xl font-extrabold leading-none text-black">
                    {{ $jadwal->total() }}
                </span>
                <span class="text-xs font-bold text-[#6e6e6e]">
                    Total Jadwal
                </span>
            </div>
        </div>

        <div class="rounded-[16px] bg-white p-5 sm:p-8 shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left text-xs">
                    <thead>
                        <tr class="border-b border-gray-200 text-[10px] font-bold uppercase tracking-wider text-gray-400">
                            <th class="py-3 pr-4"><span class="border-r border-gray-200 pr-4">Hari / Tanggal</span></th>
                            <th class="px-4 py-3"><span class="border-r border-gray-200 pr-4">Waktu</span></th>
                            <th class="px-4 py-3"><span class="border-r border-gray-200 pr-4">Lokasi</span></th>
                            <th class="px-4 py-3"><span class="border-r border-gray-200 pr-4">Materi</span></th>
                            <th class="py-3 pl-4 text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($jadwal as $j)
                            @php
                                $statusClass = match($j->status) {
                                    'selesai' => 'bg-emerald-100 text-emerald-800',
                                    'berlangsung' => 'bg-amber-100 text-amber-800',
                                    'dibatalkan' => 'bg-rose-100 text-rose-800',
                                    default => 'bg-sky-100 text-sky-800',
                                };
                            @endphp
                            <tr class="transition hover:bg-gray-50/70">
                                <td class="py-3.5 pr-4 font-bold text-[#1c211e]">
                                    {{ $j->tanggal->locale('id')->translatedFormat('l, d M Y') }}
                                </td>
                                <td class="px-4 py-3.5 font-semibold text-gray-700">
                                    {{ $j->waktu_mulai }} - {{ $j->waktu_selesai }}
                                </td>
                                <td class="px-4 py-3.5 text-gray-700">{{ $j->lokasi }}</td>
                                <td class="px-4 py-3.5 text-gray-600">{{ $j->materi ?? '-' }}</td>
                                <td class="py-3.5 pl-4 text-right">
                                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $statusClass }}">
                                        {{ ucfirst($j->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-10 text-center text-sm text-gray-400">
                                    Tidak ada jadwal latihan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($jadwal->hasPages())
                <div class="mt-5 border-t border-gray-100 pt-4">
                    {{ $jadwal->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
