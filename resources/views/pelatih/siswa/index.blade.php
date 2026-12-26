@extends('layouts.pelatih')

@section('title', 'Data Siswa')
@section('page-title', 'DATA SISWA')

@section('content')
    <div class="mb-6 px-2">
        <p class="text-[10px] font-bold uppercase tracking-[2.16px] text-[#f28c28]">
            {{ now()->locale('id')->translatedFormat('l, d F Y') }}
        </p>
        <h2 class="mt-1 font-display text-4xl font-bold leading-tight text-black">
            Data Siswa Kelompok
        </h2>
        <p class="mt-1 text-[13px] font-bold text-[#6e6e6e]">
            Daftar siswa aktif dalam kelompok usia binaan Anda.
        </p>
    </div>

    <div class="rounded-t-[16px] bg-[#1c211e] p-5 sm:p-8 shadow-lg">
        <div class="mb-6 inline-flex items-center gap-4 rounded-[16px] bg-white px-6 py-4 shadow-sm">
            <div class="flex h-12 w-12 items-center justify-center rounded-[12px] border border-[#f28c28]/30 bg-[#f28c28]/15 text-[#f28c28]">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <div class="flex items-baseline gap-2">
                <span class="font-display text-4xl font-extrabold leading-none text-black">
                    {{ $siswa->count() }}
                </span>
                <span class="text-xs font-bold text-[#6e6e6e]">
                    Total Siswa
                </span>
            </div>
        </div>

        <div class="rounded-[16px] bg-white p-5 sm:p-8 shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left text-xs">
                    <thead>
                        <tr class="border-b border-gray-200 text-[10px] font-bold uppercase tracking-wider text-gray-400">
                            <th class="py-3 pr-4">
                                <span class="border-r border-gray-200 pr-4">Nama Siswa</span>
                            </th>
                            <th class="px-4 py-3">
                                <span class="border-r border-gray-200 pr-4">NIS / U-Code</span>
                            </th>
                            <th class="px-4 py-3">
                                <span class="border-r border-gray-200 pr-4">Kelas</span>
                            </th>
                            <th class="px-4 py-3">
                                <span class="border-r border-gray-200 pr-4">Posisi</span>
                            </th>
                            <th class="py-3 pl-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white">
                        @forelse($siswa as $s)
                            <tr class="transition hover:bg-gray-50/70">
                                <td class="py-3.5 pr-4">
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#1c211e] font-display text-sm font-bold text-[#f28c28]">
                                            {{ strtoupper(substr($s->nama, 0, 1)) }}
                                        </div>
                                        <span class="font-bold text-[#1c211e]">{{ $s->nama }}</span>
                                    </div>
                                </td>
                                <td class="px-4 py-3.5 font-mono font-semibold text-gray-600">{{ $s->nis }}</td>
                                <td class="px-4 py-3.5 font-semibold text-gray-700">{{ $s->kelas }}</td>
                                <td class="px-4 py-3.5">
                                    <span class="inline-flex rounded-md bg-gray-100 px-2.5 py-1 text-[11px] font-semibold text-gray-700">
                                        {{ $s->posisi ?? '-' }}
                                    </span>
                                </td>
                                <td class="py-3.5 pl-4 text-right">
                                    <a
                                        href="{{ route('pelatih.siswa.show', $s->id) }}"
                                        class="inline-flex items-center gap-1.5 rounded-[8px] bg-[#f28c28] px-3.5 py-1.5 text-[11px] font-bold text-black transition hover:brightness-105"
                                    >
                                        Detail &rarr;
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-10 text-center text-sm text-gray-400">
                                    Tidak ada siswa pada kelompok Anda.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
