@extends('layouts.public')

@section('title', 'Jadwal Latihan - Mampang 3 FC')

@section('content')
    <div class="mx-auto max-w-[1140px] px-6 py-12">
        <div class="mb-10">
            <p class="text-[10px] font-bold uppercase tracking-[2.16px] text-brand-orange">AGENDA TIM</p>
            <h1 class="mt-1 font-display text-4xl md:text-5xl font-bold text-black">JADWAL LATIHAN</h1>
            <p class="mt-2 text-sm font-semibold text-[#6e6e6e]">Lapangan SDN Mampang 3 &amp; Lapangan Mini Soccer Silika Pasput</p>
        </div>

        <div class="overflow-hidden rounded-2xl bg-white shadow-sm">
            @if($jadwal->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[640px] border-collapse text-left text-sm">
                        <thead>
                            <tr class="bg-brand-dark font-display text-xs font-bold uppercase tracking-wider text-white">
                                <th class="px-6 py-4">Tanggal</th>
                                <th class="px-6 py-4">Waktu</th>
                                <th class="px-6 py-4">Kelompok</th>
                                <th class="px-6 py-4">Lokasi</th>
                                <th class="px-6 py-4">Materi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($jadwal as $j)
                                <tr class="transition hover:bg-gray-50">
                                    <td class="px-6 py-4 font-bold text-black">{{ $j->tanggal->format('d M Y') }}</td>
                                    <td class="px-6 py-4 font-semibold text-brand-orange">{{ $j->waktu_mulai }} - {{ $j->waktu_selesai }}</td>
                                    <td class="px-6 py-4">
                                        <span class="rounded-md bg-brand-dark px-2.5 py-1 text-xs font-bold text-white">
                                            {{ $j->kelompokUsia->nama ?? '-' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-[#6e6e6e]">{{ $j->lokasi }}</td>
                                    <td class="px-6 py-4 text-gray-800">{{ $j->materi ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="p-12 text-center">
                    <p class="text-sm font-semibold text-[#6e6e6e]">Tidak ada jadwal latihan mendatang.</p>
                </div>
            @endif
        </div>
    </div>
@endsection
