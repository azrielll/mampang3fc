@extends('layouts.pelatih')

@section('title', 'Ganti Password')
@section('page-title', 'GANTI PASSWORD')

@section('content')
    <div class="mb-6 px-2">
        <p class="text-[10px] font-bold uppercase tracking-[2.16px] text-[#f28c28]">
            KEAMANAN AKUN
        </p>
        <h2 class="mt-1 font-display text-4xl font-bold leading-tight text-black">
            Ganti Password
        </h2>
        <p class="mt-1 text-[13px] font-bold text-[#6e6e6e]">
            Perbarui password akun pelatih Anda secara berkala.
        </p>
    </div>

    <div class="max-w-xl rounded-[16px] bg-white p-6 sm:p-8 shadow-sm">
        @if (auth()->user()->must_change_password)
            <div class="mb-5 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs font-semibold text-amber-800">
                Anda masih menggunakan password default. Silakan ganti password terlebih dahulu sebelum melanjutkan.
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-medium text-rose-800">
                <ul class="list-disc pl-4 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('pelatih.password.update') }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="current_password" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-gray-600">
                    Password Saat Ini <span class="text-rose-500">*</span>
                </label>
                <input
                    type="password"
                    id="current_password"
                    name="current_password"
                    required
                    autocomplete="current-password"
                    class="w-full rounded-[10px] border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm text-black focus:border-[#f28c28] focus:bg-white focus:outline-none"
                >
            </div>

            <div>
                <label for="password" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-gray-600">
                    Password Baru <span class="text-rose-500">*</span>
                </label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                    autocomplete="new-password"
                    class="w-full rounded-[10px] border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm text-black focus:border-[#f28c28] focus:bg-white focus:outline-none"
                >
                <p class="mt-1 text-[11px] text-gray-500">Minimal 8 karakter, mengandung huruf dan angka.</p>
            </div>

            <div>
                <label for="password_confirmation" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-gray-600">
                    Konfirmasi Password Baru <span class="text-rose-500">*</span>
                </label>
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    required
                    autocomplete="new-password"
                    class="w-full rounded-[10px] border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm text-black focus:border-[#f28c28] focus:bg-white focus:outline-none"
                >
            </div>

            <div class="pt-2">
                <button
                    type="submit"
                    class="inline-flex items-center gap-2 rounded-[10px] bg-[#f28c28] px-6 py-2.5 font-display text-base font-bold uppercase tracking-wider text-white shadow-sm transition hover:bg-[#d97719] cursor-pointer"
                >
                    Simpan Password
                </button>
            </div>
        </form>
    </div>
@endsection
