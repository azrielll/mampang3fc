@extends('layouts.public')

@section('title', $informasi->judul . ' - Mampang 3 FC')

@section('content')
    <div class="mx-auto max-w-4xl px-6 py-12">
        <a href="{{ route('public.berita') }}"
           class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-[#6e6e6e] transition hover:text-brand-orange">
            &larr; Kembali ke Berita
        </a>

        <article class="mt-6 overflow-hidden rounded-2xl bg-white p-6 md:p-10 shadow-sm">
            <span class="inline-block rounded-md bg-brand-orange/15 px-3 py-1 text-xs font-bold uppercase tracking-wider text-brand-orange">
                {{ ucfirst($informasi->kategori) }}
            </span>

            <h1 class="mt-3 font-sans text-2xl md:text-4xl font-bold leading-tight text-black">
                {{ $informasi->judul }}
            </h1>

            <div class="mt-3 flex flex-wrap items-center gap-4 border-b border-gray-100 pb-5 text-xs font-semibold text-[#6e6e6e]">
                <span>{{ optional($informasi->published_at)->format('d F Y') ?? $informasi->created_at->format('d F Y') }}</span>
                <span>&bull;</span>
                <span>Oleh: {{ $informasi->creator->name ?? 'Admin' }}</span>
            </div>

            @if($informasi->gambar)
                <img src="{{ asset('storage/' . $informasi->gambar) }}"
                     alt="{{ $informasi->judul }}"
                     class="mt-6 w-full rounded-xl object-cover max-h-[420px]">
            @endif

            <div class="mt-6 space-y-4 text-base leading-relaxed text-gray-800">
                {!! nl2br(e($informasi->konten)) !!}
            </div>
        </article>
    </div>
@endsection
