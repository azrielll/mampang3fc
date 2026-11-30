@extends('layouts.admin')

@section('title', 'Edit Siswa')
@section('page-title', 'EDIT SISWA')

@section('content')
    <div class="mb-6 flex flex-col gap-4 px-2 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-[10px] font-bold uppercase tracking-[2.16px] text-[#f28c28]">
                {{ now()->locale('id')->translatedFormat('l, d F Y') }}
            </p>
            <h2 class="mt-1 font-display text-4xl font-bold leading-tight text-black">
                Edit Siswa
            </h2>
            <p class="mt-1 text-[13px] font-bold text-[#6e6e6e]">
                Perbarui biodata, kelompok usia, posisi, dan status pemain.
            </p>
        </div>

        <a
            href="{{ route('admin.siswa.index') }}"
            class="inline-flex items-center justify-center gap-2 rounded-[10px] bg-[#1c211e] px-5 py-2.5 text-xs font-bold uppercase tracking-wider text-white shadow-sm transition hover:bg-black"
        >
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            <span>Kembali</span>
        </a>
    </div>

    <div class="rounded-t-[16px] bg-[#1c211e] p-5 sm:p-8 shadow-lg">
        <div class="rounded-[16px] bg-white p-6 sm:p-8 shadow-sm">
            @if ($errors->any())
                <div class="mb-6 rounded-[12px] border border-rose-200 bg-rose-50 p-4 text-xs text-rose-700">
                    <ul class="list-inside list-disc space-y-1 font-semibold">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.siswa.update', $siswa->id) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <label for="nis" class="mb-1.5 block text-xs font-bold text-gray-800">
                            NIS <span class="text-rose-500">*</span>
                        </label>
                        <input
                            type="text"
                            id="nis"
                            name="nis"
                            value="{{ old('nis', $siswa->nis) }}"
                            required
                            class="w-full rounded-[10px] border border-gray-200 bg-gray-50/60 px-4 py-2.5 text-xs font-semibold text-gray-900 focus:border-[#f28c28] focus:bg-white focus:outline-none"
                        >
                    </div>

                    <div>
                        <label for="nama" class="mb-1.5 block text-xs font-bold text-gray-800">
                            Nama Lengkap <span class="text-rose-500">*</span>
                        </label>
                        <input
                            type="text"
                            id="nama"
                            name="nama"
                            value="{{ old('nama', $siswa->nama) }}"
                            required
                            class="w-full rounded-[10px] border border-gray-200 bg-gray-50/60 px-4 py-2.5 text-xs font-semibold text-gray-900 focus:border-[#f28c28] focus:bg-white focus:outline-none"
                        >
                    </div>

                    <div>
                        <label for="kelas" class="mb-1.5 block text-xs font-bold text-gray-800">
                            Kelas <span class="text-rose-500">*</span>
                        </label>
                        <input
                            type="text"
                            id="kelas"
                            name="kelas"
                            value="{{ old('kelas', $siswa->kelas) }}"
                            required
                            class="w-full rounded-[10px] border border-gray-200 bg-gray-50/60 px-4 py-2.5 text-xs font-semibold text-gray-900 focus:border-[#f28c28] focus:bg-white focus:outline-none"
                        >
                    </div>

                    <div>
                        <label for="kelompok_usia_id" class="mb-1.5 block text-xs font-bold text-gray-800">
                            Kelompok Usia <span class="text-rose-500">*</span>
                        </label>
                        <select
                            id="kelompok_usia_id"
                            name="kelompok_usia_id"
                            required
                            class="w-full rounded-[10px] border border-gray-200 bg-gray-50/60 px-4 py-2.5 text-xs font-semibold text-gray-900 focus:border-[#f28c28] focus:bg-white focus:outline-none"
                        >
                            <option value="">Pilih Kelompok Usia</option>
                            @foreach($kelompokList as $k)
                                <option value="{{ $k->id }}" {{ old('kelompok_usia_id', $siswa->kelompok_usia_id) == $k->id ? 'selected' : '' }}>
                                    {{ $k->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="jenis_kelamin" class="mb-1.5 block text-xs font-bold text-gray-800">
                            Jenis Kelamin <span class="text-rose-500">*</span>
                        </label>
                        <select
                            id="jenis_kelamin"
                            name="jenis_kelamin"
                            required
                            class="w-full rounded-[10px] border border-gray-200 bg-gray-50/60 px-4 py-2.5 text-xs font-semibold text-gray-900 focus:border-[#f28c28] focus:bg-white focus:outline-none"
                        >
                            <option value="laki-laki" {{ old('jenis_kelamin', $siswa->jenis_kelamin) === 'laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="perempuan" {{ old('jenis_kelamin', $siswa->jenis_kelamin) === 'perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>

                    <div>
                        <label for="status" class="mb-1.5 block text-xs font-bold text-gray-800">
                            Status <span class="text-rose-500">*</span>
                        </label>
                        <select
                            id="status"
                            name="status"
                            required
                            class="w-full rounded-[10px] border border-gray-200 bg-gray-50/60 px-4 py-2.5 text-xs font-semibold text-gray-900 focus:border-[#f28c28] focus:bg-white focus:outline-none"
                        >
                            <option value="aktif" {{ old('status', $siswa->status) === 'aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="tidak_aktif" {{ old('status', $siswa->status) === 'tidak_aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                            <option value="cedera" {{ old('status', $siswa->status) === 'cedera' ? 'selected' : '' }}>Cedera</option>
                        </select>
                    </div>

                    <div>
                        <label for="tempat_lahir" class="mb-1.5 block text-xs font-bold text-gray-800">
                            Tempat Lahir
                        </label>
                        <input
                            type="text"
                            id="tempat_lahir"
                            name="tempat_lahir"
                            value="{{ old('tempat_lahir', $siswa->tempat_lahir) }}"
                            class="w-full rounded-[10px] border border-gray-200 bg-gray-50/60 px-4 py-2.5 text-xs font-semibold text-gray-900 focus:border-[#f28c28] focus:bg-white focus:outline-none"
                        >
                    </div>

                    <div>
                        <label for="tanggal_lahir" class="mb-1.5 block text-xs font-bold text-gray-800">
                            Tanggal Lahir
                        </label>
                        <input
                            type="date"
                            id="tanggal_lahir"
                            name="tanggal_lahir"
                            value="{{ old('tanggal_lahir', $siswa->tanggal_lahir ? \Carbon\Carbon::parse($siswa->tanggal_lahir)->format('Y-m-d') : '') }}"
                            class="w-full rounded-[10px] border border-gray-200 bg-gray-50/60 px-4 py-2.5 text-xs font-semibold text-gray-900 focus:border-[#f28c28] focus:bg-white focus:outline-none"
                        >
                    </div>

                    <div>
                        <label for="posisi" class="mb-1.5 block text-xs font-bold text-gray-800">
                            Posisi
                        </label>
                        <input
                            type="text"
                            id="posisi"
                            name="posisi"
                            value="{{ old('posisi', $siswa->posisi) }}"
                            placeholder="Contoh: Striker, Midfielder, Goalkeeper"
                            class="w-full rounded-[10px] border border-gray-200 bg-gray-50/60 px-4 py-2.5 text-xs font-semibold text-gray-900 placeholder:text-gray-400 focus:border-[#f28c28] focus:bg-white focus:outline-none"
                        >
                    </div>

                    <div>
                        <label for="nomor_punggung" class="mb-1.5 block text-xs font-bold text-gray-800">
                            Nomor Punggung
                        </label>
                        <input
                            type="number"
                            id="nomor_punggung"
                            name="nomor_punggung"
                            value="{{ old('nomor_punggung', $siswa->nomor_punggung) }}"
                            class="w-full rounded-[10px] border border-gray-200 bg-gray-50/60 px-4 py-2.5 text-xs font-semibold text-gray-900 focus:border-[#f28c28] focus:bg-white focus:outline-none"
                        >
                    </div>

                    <div>
                        <label for="tinggi_badan" class="mb-1.5 block text-xs font-bold text-gray-800">
                            Tinggi Badan (cm)
                        </label>
                        <input
                            type="number"
                            step="0.1"
                            id="tinggi_badan"
                            name="tinggi_badan"
                            value="{{ old('tinggi_badan', $siswa->tinggi_badan) }}"
                            class="w-full rounded-[10px] border border-gray-200 bg-gray-50/60 px-4 py-2.5 text-xs font-semibold text-gray-900 focus:border-[#f28c28] focus:bg-white focus:outline-none"
                        >
                    </div>

                    <div>
                        <label for="berat_badan" class="mb-1.5 block text-xs font-bold text-gray-800">
                            Berat Badan (kg)
                        </label>
                        <input
                            type="number"
                            step="0.1"
                            id="berat_badan"
                            name="berat_badan"
                            value="{{ old('berat_badan', $siswa->berat_badan) }}"
                            class="w-full rounded-[10px] border border-gray-200 bg-gray-50/60 px-4 py-2.5 text-xs font-semibold text-gray-900 focus:border-[#f28c28] focus:bg-white focus:outline-none"
                        >
                    </div>

                    <div class="sm:col-span-2">
                        <label for="alamat" class="mb-1.5 block text-xs font-bold text-gray-800">
                            Alamat
                        </label>
                        <textarea
                            id="alamat"
                            name="alamat"
                            rows="3"
                            class="w-full rounded-[10px] border border-gray-200 bg-gray-50/60 px-4 py-2.5 text-xs font-semibold text-gray-900 focus:border-[#f28c28] focus:bg-white focus:outline-none"
                        >{{ old('alamat', $siswa->alamat) }}</textarea>
                    </div>

                    <div class="sm:col-span-2">
                        <label for="foto" class="mb-1.5 block text-xs font-bold text-gray-800">
                            Foto
                        </label>
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                            @if($siswa->foto)
                                <img
                                    src="{{ asset('storage/' . $siswa->foto) }}"
                                    alt="{{ $siswa->nama }}"
                                    class="h-14 w-14 shrink-0 rounded-full object-cover ring-2 ring-gray-200"
                                >
                            @endif
                            <input
                                type="file"
                                id="foto"
                                name="foto"
                                accept="image/*"
                                class="w-full rounded-[10px] border border-gray-200 bg-gray-50/60 px-3 py-2 text-xs font-medium text-gray-700 file:mr-3 file:cursor-pointer file:rounded-[8px] file:border-0 file:bg-[#1c211e] file:px-3.5 file:py-1.5 file:text-xs file:font-bold file:text-white hover:file:bg-black focus:border-[#f28c28] focus:bg-white focus:outline-none"
                            >
                        </div>
                    </div>
                </div>

                <hr class="my-6 border-gray-200">

                <div class="flex items-center justify-end gap-3">
                    <a
                        href="{{ route('admin.siswa.index') }}"
                        class="rounded-[10px] border border-gray-200 bg-white px-5 py-2.5 text-xs font-bold text-gray-700 transition hover:bg-gray-100"
                    >
                        Batal
                    </a>
                    <button
                        type="submit"
                        class="cursor-pointer rounded-[10px] bg-[#f28c28] px-6 py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-[#d97719]"
                    >
                        Update
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection