@extends('layouts.admin')

@section('title', 'Data Pelatih')
@section('page-title', 'DATA PELATIH')

@section('content')
    <div class="mb-6 flex flex-col gap-4 px-2 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-[10px] font-bold uppercase tracking-[2.16px] text-[#f28c28]">
                {{ now()->locale('id')->translatedFormat('l, d F Y') }}
            </p>
            <h2 class="mt-1 font-display text-4xl font-bold leading-tight text-black">
                Data Pelatih
            </h2>
            <p class="mt-1 text-[13px] font-bold text-[#6e6e6e]">
                Kelola data pelatih, lisensi kepelatihan, dan kelompok usia binaan.
            </p>
        </div>

        <a
            href="{{ route('admin.pelatih.create') }}"
            class="inline-flex items-center justify-center gap-2 rounded-[10px] bg-[#f28c28] px-5 py-2.5 font-display text-base font-bold uppercase tracking-wider text-white shadow-sm transition hover:bg-[#d97719]"
        >
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            <span>Tambah Pelatih</span>
        </a>
    </div>

    <div class="rounded-[15px] bg-white p-6 sm:p-8 shadow-sm">
        <div class="overflow-x-auto rounded-[12px] border border-gray-200">
            <table class="w-full border-collapse text-left text-sm">
                <thead class="bg-[#1c211e] text-white">
                    <tr>
                        <th class="px-4 py-3.5 font-display text-sm font-bold uppercase tracking-wider">Nama</th>
                        <th class="px-4 py-3.5 font-display text-sm font-bold uppercase tracking-wider">Email</th>
                        <th class="px-4 py-3.5 font-display text-sm font-bold uppercase tracking-wider">Posisi</th>
                        <th class="px-4 py-3.5 font-display text-sm font-bold uppercase tracking-wider">Kelompok</th>
                        <th class="px-4 py-3.5 font-display text-sm font-bold uppercase tracking-wider">Lisensi</th>
                        <th class="px-4 py-3.5 font-display text-sm font-bold uppercase tracking-wider">Status</th>
                        <th class="px-4 py-3.5 font-display text-sm font-bold uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white">
                    @forelse($pelatih as $p)
                        <tr class="hover:bg-gray-50/80 transition-colors">
                            <td class="px-4 py-3.5">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#1c211e] font-display text-sm font-bold text-[#f28c28]">
                                        {{ strtoupper(substr($p->user->name, 0, 1)) }}
                                    </div>
                                    <span class="font-semibold text-gray-900">{{ $p->user->name }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3.5 text-gray-600">{{ $p->user->email }}</td>
                            <td class="px-4 py-3.5 text-gray-700">{{ $p->posisi }}</td>
                            <td class="px-4 py-3.5">
                                <span class="inline-flex rounded-md bg-gray-100 px-2.5 py-1 text-xs font-semibold text-gray-700">
                                    {{ $p->kelompokUsia->nama ?? '-' }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-gray-700">{{ $p->lisensi ?? '-' }}</td>
                            <td class="px-4 py-3.5">
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $p->user->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                                    {{ $p->user->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5">
                                <div class="flex items-center justify-end gap-1.5">
                                    <a
                                        href="{{ route('admin.pelatih.edit', $p->id) }}"
                                        title="Edit"
                                        class="rounded-lg bg-amber-50 p-2 text-amber-700 transition hover:bg-[#f28c28] hover:text-white"
                                    >
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </a>
                                    <form method="POST" action="{{ route('admin.pelatih.destroy', $p->id) }}" onsubmit="return confirm('Yakin hapus pelatih?');">
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            title="Hapus"
                                            class="rounded-lg bg-rose-50 p-2 text-rose-600 transition hover:bg-rose-600 hover:text-white cursor-pointer"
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
                            <td colspan="7" class="px-4 py-10 text-center text-sm text-gray-500">
                                Tidak ada data pelatih.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
