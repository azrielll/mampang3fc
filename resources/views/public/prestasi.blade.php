@extends('layouts.public')

@section('title', 'Prestasi - Mampang 3 FC')

@section('content')
    <div class="mx-auto max-w-[1140px] px-6 py-12">
        <div class="mb-10">
            <p class="text-[10px] font-bold uppercase tracking-[2.16px] text-brand-orange">PENCAPAIAN</p>
            <h1 class="mt-1 font-display text-4xl md:text-5xl font-bold text-black">PRESTASI TIM &amp; PEMAIN</h1>
        </div>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
            @forelse($prestasi as $p)
                <div class="flex flex-col items-center rounded-2xl bg-white p-8 text-center shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                    <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-brand-orange/15 text-brand-orange">
                        <svg class="h-8 w-8" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M19 5h-2V3H7v2H5c-1.1 0-2 .9-2 2v1c0 2.55 1.92 4.63 4.39 4.94.63 1.5 1.98 2.63 3.61 2.96V19H7v2h10v-2h-4v-3.1c1.63-.33 2.98-1.46 3.61-2.96C19.08 12.63 21 10.55 21 8V7c0-1.1-.9-2-2-2zM5 8V7h2v3.82C5.84 10.4 5 9.3 5 8zm14 0c0 1.3-.84 2.4-2 2.82V7h2v1z"/>
                        </svg>
                    </div>

                    <h2 class="mt-5 font-display text-2xl font-bold text-black">{{ $p->nama_prestasi }}</h2>
                    <p class="mt-1 text-sm font-semibold text-[#6e6e6e]">
                        {{ $p->siswa ? $p->siswa->nama : 'Tim Mampang 3 FC' }}
                    </p>

                    <span class="mt-4 inline-block rounded-md bg-brand-dark px-3 py-1 text-xs font-bold uppercase tracking-wider text-brand-orange">
                        {{ ucfirst($p->tingkat) }}
                    </span>

                    <div class="mt-4 text-xs font-semibold text-gray-400">
                        <p>{{ $p->tanggal->format('d M Y') }}</p>
                        @if($p->penyelenggara)
                            <p class="mt-1">{{ $p->penyelenggara }}</p>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-full rounded-2xl bg-white p-12 text-center shadow-sm">
                    <p class="text-sm font-semibold text-[#6e6e6e]">Belum ada prestasi yang tercatat.</p>
                </div>
            @endforelse
        </div>
    </div>
@endsection
