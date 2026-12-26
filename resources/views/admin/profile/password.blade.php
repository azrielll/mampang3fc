@extends('layouts.admin')

@section('title', 'Ganti Password')
@section('page-title', 'GANTI PASSWORD')

@section('content')
<div class="mx-auto max-w-[640px]">
    <div class="rounded-[15px] bg-white p-8 shadow-sm sm:p-10">
        <div class="flex items-start justify-between gap-4">
            <div>
                <h2 class="font-display text-[28px] font-bold leading-tight text-[#1c211e]">
                    Ganti Password
                </h2>
                <p class="mt-1 text-[13px] text-[#6e6e6e]">
                    Perbarui password akun admin Anda
                </p>
            </div>
            <a href="{{ route('admin.dashboard') }}"
               class="flex size-[40px] shrink-0 items-center justify-center rounded-full bg-[#f0f0f0] text-[#1c211e] transition hover:bg-gray-200"
               title="Kembali">
                <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
        </div>

        @if ($errors->any())
            <div class="mt-5 rounded-[10px] border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                <ul class="list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (auth()->user()->must_change_password)
            <div class="mt-5 rounded-[10px] border border-amber-200 bg-amber-50 p-4 text-sm font-medium text-amber-800">
                Anda masih menggunakan password default. Silakan ganti password terlebih dahulu sebelum melanjutkan.
            </div>
        @endif

        <form method="POST" action="{{ route('admin.password.update') }}" class="mt-6 space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="current_password" class="block text-[12px] font-bold text-[#1c211e]">
                    Password Saat Ini <span class="text-red-500">*</span>
                </label>
                <input type="password" id="current_password" name="current_password" required autocomplete="current-password"
                       class="mt-2 w-full rounded-[8px] border border-[#d9d9d9] bg-white px-3.5 py-2.5 text-sm text-[#1c211e] focus:border-[#f28c28] focus:outline-none">
            </div>

            <div>
                <label for="password" class="block text-[12px] font-bold text-[#1c211e]">
                    Password Baru <span class="text-red-500">*</span>
                </label>
                <input type="password" id="password" name="password" required autocomplete="new-password"
                       class="mt-2 w-full rounded-[8px] border border-[#d9d9d9] bg-white px-3.5 py-2.5 text-sm text-[#1c211e] focus:border-[#f28c28] focus:outline-none">
                <p class="mt-1 text-[11px] text-[#6e6e6e]">Minimal 8 karakter.</p>
            </div>

            <div>
                <label for="password_confirmation" class="block text-[12px] font-bold text-[#1c211e]">
                    Konfirmasi Password Baru <span class="text-red-500">*</span>
                </label>
                <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password"
                       class="mt-2 w-full rounded-[8px] border border-[#d9d9d9] bg-white px-3.5 py-2.5 text-sm text-[#1c211e] focus:border-[#f28c28] focus:outline-none">
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <a href="{{ route('admin.dashboard') }}"
                   class="inline-flex h-[44px] items-center justify-center rounded-[10px] border border-[#d9d9d9] bg-white px-6 text-[13px] font-bold text-[#1c211e] transition hover:bg-gray-50">
                    Batal
                </a>
                <button type="submit"
                        class="inline-flex h-[44px] cursor-pointer items-center justify-center rounded-[10px] bg-[#f28c28] px-6 text-[13px] font-bold text-white shadow-[0_4px_4px_rgba(242,140,40,0.25)] transition hover:bg-[#d97719]">
                    Simpan Password
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
