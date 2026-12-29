<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Mampang 3 FC</title>
    <link rel="icon" type="image/png" href="{{ asset('images/home/logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700;800&family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/public.js'])
</head>
<body class="flex min-h-screen flex-col bg-brand-canvas font-sans text-black antialiased">

    {{-- White TopBar --}}
    <header class="bg-white shadow-sm">
        <div class="mx-auto flex max-w-[1440px] items-center justify-between px-6 py-3 md:px-10">
            <a href="{{ route('home') }}" class="flex items-center gap-3.5">
                <img src="{{ asset('images/home/logo.png') }}" alt="Logo Mampang 3 FC" class="h-12 w-12 object-contain">
                <div>
                    <div class="font-display text-xl font-bold leading-none text-black">MAMPANG 3</div>
                    <div class="mt-0.5 text-[10px] font-bold text-[#6b6b6b]">Football Academy</div>
                </div>
            </a>

            <a href="{{ route('home') }}" class="text-xs font-bold text-[#6e6e6e] hover:text-brand-orange">
                &larr; Kembali ke Beranda
            </a>
        </div>
    </header>

    {{-- Centered Login Card --}}
    <main class="flex flex-1 items-center justify-center px-4 py-12">
        <div x-data="{ showPass: false }" class="relative w-full max-w-[380px] overflow-hidden rounded-[20px] bg-white p-8 md:p-10 shadow-xl">
            {{-- Subtle Watermark --}}
            <img src="{{ asset('images/home/logo.png') }}" alt="" aria-hidden="true" class="pointer-events-none absolute -right-12 -top-8 h-56 w-56 opacity-[0.06] object-contain">

            <div class="relative z-10 text-center">
                <img src="{{ asset('images/home/logo.png') }}" alt="Logo Mampang 3 FC" class="mx-auto h-16 w-16 object-contain">
                <h1 class="mt-3 font-display text-2xl font-bold tracking-wider text-brand-orange uppercase">
                    MASUK PORTAL
                </h1>
            </div>

            <form method="POST" action="{{ route('login') }}" class="relative z-10 mt-8 space-y-6">
                @csrf

                <div>
                    <div class="flex items-center gap-2 border-b pb-2 @error('email') border-rose-500 @else border-brand-orange/60 focus-within:border-brand-orange @enderror">
                        <svg class="h-4 w-4 shrink-0 text-brand-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        <input
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="Email Pengguna"
                            required
                            autofocus
                            class="w-full bg-transparent text-sm font-medium text-black placeholder:text-brand-orange/60 outline-none"
                        >
                    </div>
                    @error('email')
                        <p class="mt-1.5 text-xs font-semibold text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <div class="flex items-center gap-2 border-b pb-2 @error('password') border-rose-500 @else border-brand-orange/60 focus-within:border-brand-orange @enderror">
                        <svg class="h-4 w-4 shrink-0 text-brand-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                        <input
                            :type="showPass ? 'text' : 'password'"
                            name="password"
                            placeholder="Password"
                            required
                            class="w-full bg-transparent text-sm font-medium text-black placeholder:text-brand-orange/60 outline-none"
                        >
                        <button type="button" @click="showPass = !showPass" class="text-brand-orange/70 hover:text-brand-orange cursor-pointer">
                            <svg x-show="!showPass" class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                            </svg>
                            <svg x-show="showPass" x-cloak class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <p class="mt-1.5 text-xs font-semibold text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between text-xs">
                    <label for="remember" class="inline-flex items-center gap-1.5 font-semibold text-gray-500 cursor-pointer">
                        <input type="checkbox" id="remember" name="remember" class="h-3.5 w-3.5 rounded border-gray-300 text-brand-orange focus:ring-brand-orange">
                        <span>Ingat saya</span>
                    </label>
                    <a href="https://wa.me/{{ config('app.admin_wa') }}?text=Halo%20Admin%2C%20saya%20lupa%20password%20akun%20Mampang%203%20FC." target="_blank" rel="noopener noreferrer" class="font-semibold text-[#0095ff] hover:underline">
                        Lupa Password? Hubungi Admin
                    </a>
                </div>

                <div class="pt-2 text-center">
                    <button
                        type="submit"
                        class="inline-flex h-10 min-w-[120px] items-center justify-center rounded-xl bg-brand-orange px-8 text-sm font-bold text-black shadow-md transition hover:brightness-105 cursor-pointer"
                    >
                        Masuk
                    </button>
                </div>
            </form>
        </div>
    </main>

    {{-- Dark Footer --}}
    <footer class="bg-brand-dark py-6 text-white">
        <div class="mx-auto flex max-w-[1280px] flex-col items-center justify-between gap-4 px-6 sm:flex-row">
            <a href="https://wa.me/{{ config('app.admin_wa') }}" target="_blank" rel="noopener noreferrer" class="font-display text-2xl font-bold tracking-wide underline decoration-brand-orange underline-offset-4 hover:text-brand-orange">
                BUTUH BANTUAN?
            </a>
            <p class="text-xs font-bold text-[#6e6e6e]">
                &copy; {{ date('Y') }} SDN Mampang 3 Football Club. Platform informasi ekstrakurikuler sekolah.
            </p>
        </div>
    </footer>

</body>
</html>
