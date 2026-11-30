@extends('layouts.admin')

@section('title', 'Pertandingan')
@section('page-title', 'PERTANDINGAN')

@section('content')
    {{-- Top Header & Mini Calendar Widget --}}
    <div class="mb-6 flex flex-col gap-6 px-2 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <p class="text-[10px] font-bold uppercase tracking-[2.16px] text-[#f28c28]">
                {{ now()->locale('id')->translatedFormat('l, d F Y') }}
            </p>
            <h2 class="mt-1 font-display text-4xl font-bold leading-tight text-black">
                Jadwal & Hasil Pertandingan
            </h2>
            <p class="mt-1 text-[13px] font-bold text-[#6e6e6e]">
                Kelola jadwal pertandingan, hasil skor, dan jenis turnamen.
            </p>
        </div>

        {{-- Mini Dark Calendar Card (Sesuai referensi Figma kanan atas) --}}
        <div class="flex items-center gap-4 rounded-[16px] bg-[#1c211e] p-4 text-white shadow-md">
            {{-- Highlight Date Box --}}
            <div class="flex h-16 w-14 flex-col items-center justify-center rounded-[12px] bg-[#f28c28] text-white shadow-sm">
                <span class="text-[10px] font-bold uppercase tracking-wider opacity-90">
                    {{ now()->locale('id')->translatedFormat('D') }}
                </span>
                <span class="font-display text-2xl font-extrabold leading-none my-0.5">
                    {{ now()->format('d') }}
                </span>
                <span class="text-[10px] font-semibold uppercase">
                    {{ now()->locale('id')->translatedFormat('M') }}
                </span>
            </div>

            {{-- Mini Calendar Grid --}}
            <div class="grid grid-cols-7 gap-x-2.5 gap-y-1 text-center text-[11px] font-medium">
                @php
                    $startOfMonth = now()->startOfMonth();
                    $daysInMonth = now()->daysInMonth;
                    $today = now()->day;
                @endphp
                @for($day = 1; $day <= min($daysInMonth, 28); $day++)
                    <span class="{{ $day === $today ? 'font-extrabold text-[#f28c28]' : 'text-gray-300' }}">
                        {{ $day }}
                    </span>
                @endfor
            </div>
        </div>
    </div>

    {{-- Main Dark Wrapper Container (Sesuai card hitam besar di Figma) --}}
    <div class="rounded-[22px] bg-[#1c211e] p-5 sm:p-7 shadow-lg">
        {{-- Top Bar inside Dark Container: Tombol Tambah & Summary Badge --}}
        <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <a
                href="{{ route('admin.pertandingan.create') }}"
                class="inline-flex items-center justify-center gap-2 rounded-[12px] bg-[#f28c28] px-5 py-3 font-display text-sm font-bold uppercase tracking-wider text-white shadow-sm transition hover:bg-[#d97719]"
            >
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                <span>Tambah Pertandingan</span>
            </a>

            {{-- White Summary Stat Card (Mirip card "67% Kehadiran" di Figma) --}}
            @php
                $totalPertandingan = $pertandingan->total();
                $totalSelesai = $pertandingan->where('status', 'selesai')->count();
            @endphp
            <div class="flex items-center gap-3.5 rounded-[14px] bg-white px-5 py-3 shadow-sm">
                <div class="flex h-10 w-10 items-center justify-center rounded-[10px] bg-emerald-100 text-emerald-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <div class="flex items-baseline gap-2">
                    <span class="font-display text-3xl font-extrabold text-[#1c211e]">
                        {{ $totalPertandingan }}
                    </span>
                    <span class="text-xs font-bold text-[#6e6e6e]">Total Laga</span>
                </div>
            </div>
        </div>

        {{-- Inner White Card Container --}}
        <div class="rounded-[18px] bg-white p-5 sm:p-7 shadow-sm">
            {{-- Search & Filter Bar --}}
            <form method="GET" action="{{ url()->current() }}" class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center">
                <div class="relative w-full sm:w-72">
                    <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-gray-400">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 1010.5 18a7.5 7.5 0 006.15-3.35z"/>
                        </svg>
                    </span>
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari nama lawan..."
                        class="w-full rounded-[10px] border border-gray-200 bg-gray-50/50 py-2.5 pl-10 pr-4 text-xs font-medium text-gray-800 placeholder-gray-400 focus:border-[#f28c28] focus:bg-white focus:outline-none"
                    >
                </div>

                <select
                    name="jenis"
                    onchange="this.form.submit()"
                    class="w-full rounded-[10px] border border-gray-200 bg-white px-4 py-2.5 text-xs font-semibold text-gray-700 focus:border-[#f28c28] focus:outline-none sm:w-48"
                >
                    <option value="">Semua Jenis</option>
                    <option value="friendly" {{ request('jenis') === 'friendly' ? 'selected' : '' }}>Friendly</option>
                    <option value="turnamen" {{ request('jenis') === 'turnamen' ? 'selected' : '' }}>Turnamen</option>
                    <option value="liga" {{ request('jenis') === 'liga' ? 'selected' : '' }}>Liga</option>
                </select>
            </form>

            <hr class="mb-5 border-gray-200">

            {{-- Clean Minimalist Table (Header abu-abu tipis dengan divider vertikal seperti Figma) --}}
            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left text-xs">
                    <thead>
                        <tr class="border-b border-gray-200 text-[10px] font-bold uppercase tracking-wider text-gray-400">
                            <th class="py-3 pr-4">
                                <span class="border-r border-gray-200 pr-4">Tanggal</span>
                            </th>
                            <th class="px-4 py-3">
                                <span class="border-r border-gray-200 pr-4">Lawan</span>
                            </th>
                            <th class="px-4 py-3">
                                <span class="border-r border-gray-200 pr-4">Skor</span>
                            </th>
                            <th class="px-4 py-3">
                                <span class="border-r border-gray-200 pr-4">Lokasi</span>
                            </th>
                            <th class="px-4 py-3">
                                <span class="border-r border-gray-200 pr-4">Jenis</span>
                            </th>
                            <th class="px-4 py-3">
                                <span class="border-r border-gray-200 pr-4">Status</span>
                            </th>
                            <th class="py-3 pl-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white">
                        @forelse($pertandingan as $p)
                            <tr class="transition-colors hover:bg-gray-50/70">
                                <td class="py-3.5 pr-4 font-bold text-gray-900">
                                    {{ $p->tanggal->format('d M Y') }}
                                </td>
                                <td class="px-4 py-3.5 font-bold text-gray-800">
                                    vs {{ $p->lawan }}
                                </td>
                                <td class="px-4 py-3.5">
                                    @if($p->status === 'selesai')
                                        <span class="rounded-md bg-gray-100 px-2.5 py-1 font-display text-sm font-extrabold text-[#1c211e]">
                                            {{ $p->skor_mampang3 }} - {{ $p->skor_lawan }}
                                        </span>
                                    @else
                                        <span class="font-semibold text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 font-medium text-gray-600">
                                    {{ $p->lokasi }}
                                </td>
                                <td class="px-4 py-3.5">
                                    <span class="inline-flex rounded-md bg-gray-100 px-2.5 py-1 text-[11px] font-bold text-gray-700">
                                        {{ ucfirst($p->jenis) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5">
                                    @php
                                        $statusClass = match($p->status) {
                                            'selesai' => 'bg-emerald-600 text-white',
                                            'berlangsung' => 'bg-[#f28c28] text-white',
                                            'dibatalkan' => 'bg-rose-600 text-white',
                                            default => 'bg-gray-200 text-gray-600',
                                        };
                                    @endphp
                                    <span class="inline-flex rounded-[6px] px-3 py-1 text-[11px] font-bold {{ $statusClass }}">
                                        {{ ucfirst($p->status) }}
                                    </span>
                                </td>
                                <td class="py-3.5 pl-4">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <a
                                            href="{{ route('admin.pertandingan.edit', $p->id) }}"
                                            title="Edit"
                                            class="rounded-[8px] bg-sky-100 p-1.5 text-sky-700 transition hover:bg-[#f28c28] hover:text-white"
                                        >
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                            </svg>
                                        </a>
                                        <form method="POST" action="{{ route('admin.pertandingan.destroy', $p->id) }}" onsubmit="return confirm('Yakin hapus pertandingan?');">
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                title="Hapus"
                                                class="cursor-pointer rounded-[8px] bg-rose-50 p-1.5 text-rose-600 transition hover:bg-rose-600 hover:text-white"
                                            >
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-10 text-center text-xs font-medium text-gray-400">
                                    Tidak ada data pertandingan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination Footer --}}
            @if($pertandingan->hasPages())
                <div class="mt-6 flex flex-col items-center justify-between gap-3 border-t border-gray-100 pt-4 text-xs text-gray-400 sm:flex-row">
                    <span>
                        Halaman {{ $pertandingan->currentPage() }} dari {{ $pertandingan->lastPage() }}
                    </span>
                    <div>
                        {{ $pertandingan->withQueryString()->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection