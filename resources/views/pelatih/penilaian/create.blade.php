@extends('layouts.pelatih')

@section('title', 'Tambah Penilaian')
@section('page-title', 'TAMBAH PENILAIAN')

@section('content')
    <div class="mb-6 flex flex-col gap-4 px-2 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-[10px] font-bold uppercase tracking-[2.16px] text-[#f28c28]">
                FORM EVALUASI PEMAIN
            </p>
            <h2 class="mt-1 font-display text-4xl font-bold leading-tight text-black">
                Tambah Penilaian
            </h2>
            <p class="mt-1 text-[13px] font-bold text-[#6e6e6e]">
                Beri skor teknik dasar pemain pada skala 1 sampai 5.
            </p>
        </div>

        <a
            href="{{ route('pelatih.penilaian.index') }}"
            class="inline-flex items-center justify-center gap-2 rounded-[10px] bg-[#1c211e] px-5 py-2.5 font-display text-sm font-bold uppercase tracking-wider text-white transition hover:bg-black"
        >
            &larr; Kembali
        </a>
    </div>

    <div class="rounded-[16px] bg-white p-6 sm:p-8 shadow-sm">
        @if ($errors->any())
            <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-medium text-rose-800">
                <ul class="list-disc pl-4 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('pelatih.penilaian.store') }}" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-gray-600">
                        Siswa <span class="text-rose-500">*</span>
                    </label>
                    <select
                        name="siswa_id"
                        required
                        class="w-full rounded-[10px] border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm font-medium text-black focus:border-[#f28c28] focus:bg-white focus:outline-none"
                    >
                        @foreach($siswaList as $siswa)
                            <option value="{{ $siswa->id }}" {{ old('siswa_id') == $siswa->id ? 'selected' : '' }}>
                                {{ $siswa->nama }} ({{ $siswa->kelas }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-gray-600">
                        Tanggal <span class="text-rose-500">*</span>
                    </label>
                    <input
                        type="date"
                        name="tanggal"
                        value="{{ old('tanggal', date('Y-m-d')) }}"
                        required
                        class="w-full rounded-[10px] border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm font-medium text-black focus:border-[#f28c28] focus:bg-white focus:outline-none"
                    >
                </div>
            </div>

            <div class="rounded-[14px] border border-gray-200 bg-gray-50/60 p-5">
                <h3 class="font-display text-lg font-bold uppercase text-black mb-4">
                    Nilai Keterampilan (Skala 1–5)
                </h3>
                <div class="grid grid-cols-2 gap-4 md:grid-cols-4">
                    @foreach([
                        'passing' => 'Passing',
                        'dribbling' => 'Dribbling',
                        'shooting' => 'Shooting',
                        'ball_control' => 'Ball Control',
                    ] as $field => $label)
                        <div>
                            <label class="mb-1.5 block text-xs font-bold text-gray-700">
                                {{ $label }} <span class="text-rose-500">*</span>
                            </label>
                            <select
                                name="{{ $field }}"
                                required
                                class="w-full rounded-[10px] border border-gray-200 bg-white px-3.5 py-2.5 text-sm font-bold text-black focus:border-[#f28c28] focus:outline-none"
                            >
                                @for($i = 1; $i <= 5; $i++)
                                    <option value="{{ $i }}" {{ old($field, 3) == $i ? 'selected' : '' }}>{{ $i }}</option>
                                @endfor
                            </select>
                        </div>
                    @endforeach
                </div>
            </div>

            <div>
                <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-gray-600">
                    Keterangan / Catatan Pelatih
                </label>
                <textarea
                    name="keterangan"
                    rows="3"
                    placeholder="Catatan perkembangan atau fokus latihan berikutnya..."
                    class="w-full rounded-[10px] border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-black placeholder:text-gray-400 focus:border-[#f28c28] focus:bg-white focus:outline-none"
                >{{ old('keterangan') }}</textarea>
            </div>

            <div class="flex flex-wrap items-center gap-3 pt-2">
                <button
                    type="submit"
                    class="inline-flex items-center gap-2 rounded-[10px] bg-[#f28c28] px-6 py-2.5 font-display text-base font-bold uppercase tracking-wider text-white shadow-sm transition hover:bg-[#d97719] cursor-pointer"
                >
                    Simpan Penilaian
                </button>
                <a
                    href="{{ route('pelatih.penilaian.index') }}"
                    class="inline-flex items-center gap-2 rounded-[10px] border border-gray-300 bg-white px-5 py-2.5 text-xs font-bold text-gray-700 transition hover:bg-gray-50"
                >
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
