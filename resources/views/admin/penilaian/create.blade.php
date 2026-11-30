@extends('layouts.admin')

@section('title', 'Tambah Nilai')
@section('page-title', 'TAMBAH NILAI')

@section('content')
<div class="mx-auto max-w-[740px]">
    <div class="rounded-[20px] bg-white p-8 shadow-sm sm:p-10"
         x-data="{
            ball_control: {{ old('ball_control', 1) }},
            passing: {{ old('passing', 1) }},
            dribbling: {{ old('dribbling', 1) }},
            shooting: {{ old('shooting', 1) }},
            defending: {{ old('defending', 1) }}
         }">
        <div class="flex items-start justify-between gap-4">
            <div>
                <h2 class="font-display text-[28px] font-bold leading-tight text-[#1c211e]">
                    Tambah Nilai
                </h2>
                <p class="mt-1 text-[13px] text-[#6e6e6e]">
                    Kasih Nilai dan Absen murid
                </p>
            </div>
            <a href="{{ url()->previous() !== url()->current() ? url()->previous() : ($selectedSiswa ? route('admin.siswa.show', $selectedSiswa->id) : route('admin.presensi.index')) }}"
               class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#f0f0f0] text-[#f28c28] transition hover:bg-gray-200"
               title="Kembali">
                <svg class="h-5 w-5" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
        </div>

        @if ($errors->any())
            <div class="mt-5 rounded-[10px] border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.penilaian.store') }}" class="mt-6 space-y-6">
            @csrf

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div>
                    <label for="siswa_id" class="block text-[12px] font-bold text-[#1c211e]">
                        Nama Siswa <span class="text-red-500">*</span>
                    </label>
                    <select id="siswa_id" name="siswa_id" required
                            class="mt-2 w-full rounded-[8px] border border-[#d9d9d9] bg-white px-3.5 py-2.5 text-sm text-[#1c211e] focus:border-[#f28c28] focus:outline-none">
                        <option value="">-- Pilih Siswa --</option>
                        @foreach($siswaList as $siswa)
                            <option value="{{ $siswa->id }}"
                                {{ (old('siswa_id', $selectedSiswa?->id) == $siswa->id) ? 'selected' : '' }}>
                                {{ $siswa->nama }} ({{ $siswa->kelompokUsia->nama ?? 'Kelas ' . $siswa->kelas }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="tanggal" class="block text-[12px] font-bold text-[#1c211e]">
                        Tanggal Penilaian <span class="text-red-500">*</span>
                    </label>
                    <input type="date" id="tanggal" name="tanggal"
                           value="{{ old('tanggal', request('tanggal', date('Y-m-d'))) }}" required
                           class="mt-2 w-full rounded-[8px] border border-[#d9d9d9] bg-white px-3.5 py-2.5 text-sm text-[#1c211e] focus:border-[#f28c28] focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 gap-x-10 gap-y-6 sm:grid-cols-2">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="text-[12px] font-bold text-[#1c211e]">Controll</span>
                        <img src="{{ asset('icons/penilaian-defending.svg') }}" alt="" class="h-[18px] w-[14px]">
                        <span class="ml-auto text-xs font-bold text-[#f28c28]" x-text="ball_control + '/5'"></span>
                    </div>
                    <input type="hidden" name="ball_control" :value="ball_control">
                    <div class="mt-2.5 flex h-[26px] w-full overflow-hidden rounded-[10px] bg-[#d9d9d9] shadow-[inset_0px_4px_4px_0px_rgba(0,0,0,0.25)]">
                        <template x-for="n in 5" :key="n">
                            <button type="button"
                                    @click="ball_control = n"
                                    :class="n <= ball_control ? 'bg-[#f28c28]' : 'bg-[#d9d9d9] hover:bg-[#c8c8c8]'"
                                    class="h-full flex-1 border-r border-white/60 last:border-r-0 transition-colors cursor-pointer"
                                    :title="'Nilai ' + n">
                            </button>
                        </template>
                    </div>
                </div>

                <div>
                    <div class="flex items-center gap-2">
                        <span class="text-[12px] font-bold text-[#1c211e]">Passing</span>
                        <img src="{{ asset('icons/penilaian-passing.svg') }}" alt="" style="width: 18px; height: 18px;">
                        <span class="ml-auto text-xs font-bold text-[#f28c28]" x-text="passing + '/5'"></span>
                    </div>
                    <input type="hidden" name="passing" :value="passing">
                    <div class="mt-2.5 flex h-[26px] w-full overflow-hidden rounded-[10px] bg-[#d9d9d9] shadow-[inset_0px_4px_4px_0px_rgba(0,0,0,0.25)]">
                        <template x-for="n in 5" :key="n">
                            <button type="button"
                                    @click="passing = n"
                                    :class="n <= passing ? 'bg-[#f28c28]' : 'bg-[#d9d9d9] hover:bg-[#c8c8c8]'"
                                    class="h-full flex-1 border-r border-white/60 last:border-r-0 transition-colors cursor-pointer"
                                    :title="'Nilai ' + n">
                            </button>
                        </template>
                    </div>
                </div>

                <div>
                    <div class="flex items-center gap-2">
                        <span class="text-[12px] font-bold text-[#1c211e]">Dribbling</span>
                        <img src="{{ asset('icons/penilaian-dribbling.svg') }}" alt="" style="width: 18px; height: 18px;">
                        <span class="ml-auto text-xs font-bold text-[#f28c28]" x-text="dribbling + '/5'"></span>
                    </div>
                    <input type="hidden" name="dribbling" :value="dribbling">
                    <div class="mt-2.5 flex h-[26px] w-full overflow-hidden rounded-[10px] bg-[#d9d9d9] shadow-[inset_0px_4px_4px_0px_rgba(0,0,0,0.25)]">
                        <template x-for="n in 5" :key="n">
                            <button type="button"
                                    @click="dribbling = n"
                                    :class="n <= dribbling ? 'bg-[#f28c28]' : 'bg-[#d9d9d9] hover:bg-[#c8c8c8]'"
                                    class="h-full flex-1 border-r border-white/60 last:border-r-0 transition-colors cursor-pointer"
                                    :title="'Nilai ' + n">
                            </button>
                        </template>
                    </div>
                </div>

                <div>
                    <div class="flex items-center gap-2">
                        <span class="text-[12px] font-bold text-[#1c211e]">Shooting</span>
                        <img src="{{ asset('icons/penilaian-shooting.svg') }}" alt="" style="width: 18px; height: 18px;">
                        <span class="ml-auto text-xs font-bold text-[#f28c28]" x-text="shooting + '/5'"></span>
                    </div>
                    <input type="hidden" name="shooting" :value="shooting">
                    <div class="mt-2.5 flex h-[26px] w-full overflow-hidden rounded-[10px] bg-[#d9d9d9] shadow-[inset_0px_4px_4px_0px_rgba(0,0,0,0.25)]">
                        <template x-for="n in 5" :key="n">
                            <button type="button"
                                    @click="shooting = n"
                                    :class="n <= shooting ? 'bg-[#f28c28]' : 'bg-[#d9d9d9] hover:bg-[#c8c8c8]'"
                                    class="h-full flex-1 border-r border-white/60 last:border-r-0 transition-colors cursor-pointer"
                                    :title="'Nilai ' + n">
                            </button>
                        </template>
                    </div>
                </div>

                <div>
                    <div class="flex items-center gap-2">
                        <span class="text-[12px] font-bold text-[#1c211e]">Defending</span>
                        <svg style="width: 16px; height: 16px;" class="shrink-0 text-[#f28c28]" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                        </svg>
                        <span class="ml-auto text-xs font-bold text-[#f28c28]" x-text="defending + '/5'"></span>
                    </div>
                    <input type="hidden" name="defending" :value="defending">
                    <div class="mt-2.5 flex h-[26px] w-full overflow-hidden rounded-[10px] bg-[#d9d9d9] shadow-[inset_0px_4px_4px_0px_rgba(0,0,0,0.25)]">
                        <template x-for="n in 5" :key="n">
                            <button type="button"
                                    @click="defending = n"
                                    :class="n <= defending ? 'bg-[#f28c28]' : 'bg-[#d9d9d9] hover:bg-[#c8c8c8]'"
                                    class="h-full flex-1 border-r border-white/60 last:border-r-0 transition-colors cursor-pointer"
                                    :title="'Nilai ' + n">
                            </button>
                        </template>
                    </div>
                </div>

                <div>
                    <label for="keterangan" class="block text-[12px] font-bold text-[#1c211e]">
                        Catatan
                    </label>
                    <input type="text" id="keterangan" name="keterangan"
                           value="{{ old('keterangan') }}"
                           placeholder="Tambahkan Catatan..."
                           class="mt-2.5 h-[36px] w-full rounded-[8px] border border-[#d9d9d9] bg-white px-3.5 text-sm text-[#1c211e] placeholder:text-black/30 focus:border-[#f28c28] focus:outline-none">
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <a href="{{ url()->previous() !== url()->current() ? url()->previous() : ($selectedSiswa ? route('admin.siswa.show', $selectedSiswa->id) : route('admin.presensi.index')) }}"
                   class="inline-flex h-[44px] items-center justify-center rounded-[10px] border border-[#d9d9d9] bg-white px-6 text-[13px] font-bold text-[#1c211e] transition hover:bg-gray-50">
                    Batal
                </a>
                <button type="submit"
                        class="inline-flex h-[44px] cursor-pointer items-center justify-center rounded-[10px] bg-[#f28c28] px-6 text-[13px] font-bold text-white shadow-[0_4px_4px_rgba(242,140,40,0.25)] transition hover:bg-[#d97719]">
                    Simpan Nilai
                </button>
            </div>
        </form>
    </div>
</div>
@endsection