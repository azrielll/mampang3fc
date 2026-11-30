@extends('layouts.admin')

@section('title', 'Detail Siswa')
@section('page-title', 'DETAIL SISWA')

@section('content')
    <div class="mb-6 flex flex-col gap-4 px-2 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-[10px] font-bold uppercase tracking-[2.16px] text-[#f28c28]">
                NIS: {{ $siswa->nis }}
            </p>
            <h2 class="mt-1 font-display text-4xl font-bold leading-tight text-black">
                {{ $siswa->nama }}
            </h2>
            <p class="mt-1 text-[13px] font-bold text-[#6e6e6e]">
                {{ $siswa->kelompokUsia->nama ?? '-' }} &bull; Kelas {{ $siswa->kelas }}
            </p>
        </div>

        <div class="flex items-center gap-3">
            <a
                href="{{ route('admin.penilaian.create', ['siswa_id' => $siswa->id]) }}"
                class="inline-flex items-center justify-center gap-2 rounded-[10px] bg-[#197348] px-5 py-2.5 font-display text-sm font-bold uppercase tracking-wider text-white transition hover:bg-[#145c39]"
            >
                + Tambah Nilai
            </a>
            <a
                href="{{ route('admin.siswa.edit', $siswa->id) }}"
                class="inline-flex items-center justify-center gap-2 rounded-[10px] bg-[#f28c28] px-5 py-2.5 font-display text-sm font-bold uppercase tracking-wider text-white transition hover:bg-[#d97719]"
            >
                Edit Siswa
            </a>
            <a
                href="{{ route('admin.siswa.index') }}"
                class="inline-flex items-center justify-center gap-2 rounded-[10px] bg-[#1c211e] px-5 py-2.5 font-display text-sm font-bold uppercase tracking-wider text-white transition hover:bg-black"
            >
                &larr; Kembali
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        {{-- Profil Card --}}
        <div class="lg:col-span-4 rounded-[15px] bg-white p-6 shadow-sm">
            <div class="text-center border-b border-gray-100 pb-5">
                <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-[#1c211e] font-display text-3xl font-bold text-[#f28c28]">
                    {{ strtoupper(substr($siswa->nama, 0, 1)) }}
                </div>
                <h3 class="mt-3 font-display text-2xl font-bold text-black">{{ $siswa->nama }}</h3>
                <p class="text-xs font-mono text-gray-500">NIS: {{ $siswa->nis }}</p>
            </div>

            <dl class="mt-5 space-y-3 text-sm">
                <div class="flex justify-between">
                    <dt class="text-gray-500">Kelas</dt>
                    <dd class="font-semibold text-gray-900">{{ $siswa->kelas }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500">Kelompok</dt>
                    <dd class="font-semibold text-gray-900">{{ $siswa->kelompokUsia->nama ?? '-' }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500">Jenis Kelamin</dt>
                    <dd class="font-semibold text-gray-900">{{ $siswa->jenis_kelamin === 'laki-laki' ? 'Laki-laki' : 'Perempuan' }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500">Posisi</dt>
                    <dd class="font-semibold text-gray-900">{{ $siswa->posisi ?? '-' }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500">No. Punggung</dt>
                    <dd class="font-semibold text-gray-900">{{ $siswa->nomor_punggung ?? '-' }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500">Tinggi / Berat</dt>
                    <dd class="font-semibold text-gray-900">{{ $siswa->tinggi_badan ?? '-' }} cm / {{ $siswa->berat_badan ?? '-' }} kg</dd>
                </div>
                <div class="flex justify-between items-center">
                    <dt class="text-gray-500">Status</dt>
                    <dd>
                        <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $siswa->status === 'aktif' ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-700' }}">
                            {{ ucfirst(str_replace('_', ' ', $siswa->status)) }}
                        </span>
                    </dd>
                </div>
            </dl>
        </div>

        {{-- Right Column --}}
        <div class="lg:col-span-8 space-y-6">
            {{-- Penilaian Terakhir --}}
            <div class="rounded-[15px] bg-white p-6 shadow-sm">
                <h3 class="font-display text-xl font-bold uppercase tracking-wide text-black border-b border-gray-100 pb-3">
                    Penilaian Terakhir
                </h3>
                @if($siswa->penilaian->count() > 0)
                    @php $lastPenilaian = $siswa->penilaian->last(); @endphp
                    <div class="mt-4 grid grid-cols-2 gap-4 sm:grid-cols-4 text-center">
                        <div class="rounded-[12px] bg-[#1c211e] p-4 text-white">
                            <div class="font-display text-3xl font-bold text-[#f28c28]">{{ $lastPenilaian->passing }}</div>
                            <div class="mt-1 text-xs text-white/80">Passing</div>
                        </div>
                        <div class="rounded-[12px] bg-[#1c211e] p-4 text-white">
                            <div class="font-display text-3xl font-bold text-[#f28c28]">{{ $lastPenilaian->dribbling }}</div>
                            <div class="mt-1 text-xs text-white/80">Dribbling</div>
                        </div>
                        <div class="rounded-[12px] bg-[#1c211e] p-4 text-white">
                            <div class="font-display text-3xl font-bold text-[#f28c28]">{{ $lastPenilaian->shooting }}</div>
                            <div class="mt-1 text-xs text-white/80">Shooting</div>
                        </div>
                        <div class="rounded-[12px] bg-[#1c211e] p-4 text-white">
                            <div class="font-display text-3xl font-bold text-[#f28c28]">{{ $lastPenilaian->ball_control }}</div>
                            <div class="mt-1 text-xs text-white/80">Ball Control</div>
                        </div>
                    </div>
                    <p class="mt-4 text-center text-sm font-bold text-gray-700">
                        Rata-rata: <span class="text-[#f28c28]">{{ number_format($lastPenilaian->rataRata(), 1) }}</span>
                    </p>
                @else
                    <p class="py-6 text-center text-sm text-gray-500">Belum ada penilaian.</p>
                @endif
            </div>

            {{-- Riwayat Absensi --}}
            <div class="rounded-[15px] bg-white p-6 shadow-sm">
                <h3 class="font-display text-xl font-bold uppercase tracking-wide text-black border-b border-gray-100 pb-3">
                    Riwayat Absensi
                </h3>
                @if($siswa->presensi->count() > 0)
                    <div class="mt-4 overflow-x-auto rounded-[10px] border border-gray-200">
                        <table class="w-full border-collapse text-left text-sm">
                            <thead class="bg-[#1c211e] text-white">
                                <tr>
                                    <th class="px-4 py-2.5 font-display text-xs font-bold uppercase tracking-wider">Tanggal</th>
                                    <th class="px-4 py-2.5 font-display text-xs font-bold uppercase tracking-wider">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach($siswa->presensi->take(10) as $p)
                                    <tr>
                                        <td class="px-4 py-2.5 text-gray-800">{{ $p->jadwalLatihan->tanggal->format('d M Y') }}</td>
                                        <td class="px-4 py-2.5">
                                            @php
                                                $badge = match($p->status) {
                                                    'hadir' => 'bg-emerald-100 text-emerald-800',
                                                    'izin' => 'bg-sky-100 text-sky-800',
                                                    'sakit' => 'bg-amber-100 text-amber-800',
                                                    default => 'bg-rose-100 text-rose-800',
                                                };
                                            @endphp
                                            <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $badge }}">
                                                {{ ucfirst($p->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="py-6 text-center text-sm text-gray-500">Belum ada data absensi.</p>
                @endif
            </div>
        </div>
    </div>
@endsection
