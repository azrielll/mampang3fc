@extends('layouts.pelatih')

@section('title', 'Detail Penilaian')
@section('page-title', 'DETAIL PENILAIAN')

@section('content')
    <div class="mb-6 flex flex-col gap-4 px-2 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-[10px] font-bold uppercase tracking-[2.16px] text-[#f28c28]">
                {{ $penilaian->tanggal->format('d M Y') }}
            </p>
            <h2 class="mt-1 font-display text-4xl font-bold leading-tight text-black">
                {{ $penilaian->siswa->nama }}
            </h2>
            <p class="mt-1 text-[13px] font-bold text-[#6e6e6e]">
                Pelatih: {{ $penilaian->pelatih->user->name ?? '-' }}
            </p>
        </div>

        <a
            href="{{ route('pelatih.penilaian.index') }}"
            class="inline-flex items-center justify-center gap-2 rounded-[10px] bg-[#1c211e] px-5 py-2.5 font-display text-sm font-bold uppercase tracking-wider text-white transition hover:bg-black"
        >
            &larr; Kembali
        </a>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        {{-- Left Info --}}
        <div class="lg:col-span-4">
            <div class="rounded-[16px] bg-[#1c211e] p-6 text-white shadow-lg">
                <h3 class="font-display text-xl font-bold uppercase text-[#f28c28] border-b border-white/15 pb-3">
                    Informasi Evaluasi
                </h3>
                <div class="mt-4 divide-y divide-white/10 text-xs">
                    <div class="flex justify-between py-3">
                        <span class="text-[#9a9a9a]">Siswa</span>
                        <span class="font-bold text-white">{{ $penilaian->siswa->nama }}</span>
                    </div>
                    <div class="flex justify-between py-3">
                        <span class="text-[#9a9a9a]">Tanggal</span>
                        <span class="font-bold text-white">{{ $penilaian->tanggal->format('d M Y') }}</span>
                    </div>
                    <div class="flex justify-between py-3">
                        <span class="text-[#9a9a9a]">Pelatih</span>
                        <span class="font-bold text-white">{{ $penilaian->pelatih->user->name ?? '-' }}</span>
                    </div>
                </div>
                @if($penilaian->keterangan)
                    <div class="mt-4 rounded-xl bg-white/5 p-3.5 text-xs leading-relaxed text-[#dadada]">
                        <p class="font-bold text-[#f28c28] mb-1">Catatan Pelatih:</p>
                        <p>{{ $penilaian->keterangan }}</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Right Scores --}}
        <div class="lg:col-span-8">
            <div class="rounded-[16px] bg-white p-6 sm:p-8 shadow-sm">
                <h3 class="font-display text-2xl font-bold uppercase text-black mb-5">Nilai Keterampilan</h3>

                <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">
                    @foreach([
                        'Passing' => $penilaian->passing,
                        'Dribbling' => $penilaian->dribbling,
                        'Shooting' => $penilaian->shooting,
                        'Ball Control' => $penilaian->ball_control,
                    ] as $label => $score)
                        <div class="rounded-[14px] bg-[#1c211e] p-5 text-center text-white">
                            <p class="text-xs font-semibold uppercase tracking-wider text-[#c5c5c5]">{{ $label }}</p>
                            <p class="mt-2 font-display text-5xl font-bold text-[#f28c28]">{{ $score }}</p>
                            <p class="mt-1 text-[10px] text-white/50">dari 5</p>
                        </div>
                    @endforeach
                </div>

                <div class="mt-6 flex items-center justify-between rounded-[14px] border border-[#f28c28]/40 bg-[#f28c28]/10 px-6 py-4">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-[#6e6e6e]">Rata-rata Keseluruhan</p>
                        <p class="text-xs text-gray-500">Skala penilaian 1 sampai 5</p>
                    </div>
                    <div class="font-display text-4xl font-extrabold text-[#1c211e]">
                        {{ number_format($penilaian->rataRata(), 1) }} <span class="text-lg text-[#f28c28]">/ 5</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
