@extends('layouts.public')

@section('title', 'Pertandingan - Mampang 3 FC')

@section('content')
    <div class="mx-auto max-w-[1140px] px-6 py-12">
        <div class="mb-10">
            <p class="text-[10px] font-bold uppercase tracking-[2.16px] text-brand-orange">MATCH CENTER</p>
            <h1 class="mt-1 font-display text-4xl md:text-5xl font-bold text-black">PERTANDINGAN</h1>
        </div>

        <div class="overflow-hidden rounded-2xl bg-white shadow-sm">
            @if($pertandingan->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[680px] border-collapse text-left text-sm">
                        <thead>
                            <tr class="bg-brand-dark font-display text-xs font-bold uppercase tracking-wider text-white">
                                <th class="px-6 py-4">Tanggal</th>
                                <th class="px-6 py-4">Lawan</th>
                                <th class="px-6 py-4">Skor</th>
                                <th class="px-6 py-4">Lokasi</th>
                                <th class="px-6 py-4">Jenis</th>
                                <th class="px-6 py-4">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($pertandingan as $p)
                                <tr class="transition hover:bg-gray-50">
                                    <td class="px-6 py-4 font-bold text-black">{{ $p->tanggal->format('d M Y') }}</td>
                                    <td class="px-6 py-4 font-bold text-gray-900">vs {{ $p->lawan }}</td>
                                    <td class="px-6 py-4">
                                        @if($p->status === 'selesai')
                                            <span class="rounded-md bg-brand-dark px-2.5 py-1 font-display text-base font-bold text-brand-orange">
                                                {{ $p->skor_mampang3 }} - {{ $p->skor_lawan }}
                                            </span>
                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-[#6e6e6e]">{{ $p->lokasi }}</td>
                                    <td class="px-6 py-4">
                                        <span class="rounded-md bg-gray-100 px-2.5 py-1 text-xs font-bold text-gray-700">
                                            {{ ucfirst($p->jenis) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        @php
                                            $statusClass = match($p->status) {
                                                'selesai' => 'bg-emerald-100 text-emerald-800',
                                                'berlangsung' => 'bg-amber-100 text-amber-800',
                                                'dibatalkan' => 'bg-rose-100 text-rose-800',
                                                default => 'bg-sky-100 text-sky-800',
                                            };
                                        @endphp
                                        <span class="rounded-md px-2.5 py-1 text-xs font-bold {{ $statusClass }}">
                                            {{ ucfirst($p->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="p-12 text-center">
                    <p class="text-sm font-semibold text-[#6e6e6e]">Tidak ada pertandingan.</p>
                </div>
            @endif
        </div>
    </div>
@endsection
