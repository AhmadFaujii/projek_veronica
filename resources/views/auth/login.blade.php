<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - VeroniCafè POS</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-veronicafe.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        serif: ['"Playfair Display"', 'Georgia', 'serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="min-h-screen bg-[#1A0E09] flex items-center justify-center p-4 relative overflow-hidden">
    <!-- Ambient Coffee Shop Glows -->
    <div class="absolute -top-32 -left-32 w-96 h-96 rounded-full bg-[#D99B26]/15 blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-32 -right-32 w-96 h-96 rounded-full bg-[#8D5B3C]/20 blur-3xl pointer-events-none"></div>

    <div class="w-full max-w-4xl relative z-10 grid grid-cols-1 md:grid-cols-12 bg-[#FAF6F0] rounded-3xl shadow-2xl overflow-hidden border border-[#E6D7C3]/30">
        <!-- Left Brand Panel -->
        <div class="md:col-span-5 bg-gradient-to-br from-[#3E2318] via-[#26140D] to-[#190C07] p-8 sm:p-10 text-white flex flex-col justify-between relative overflow-hidden">
            <div class="absolute -right-12 -bottom-12 w-48 h-48 rounded-full bg-[#D99B26]/15 blur-2xl pointer-events-none"></div>
            <div class="relative">
                <div class="w-20 h-20 rounded-2xl overflow-hidden ring-2 ring-[#EBB740]/50 shadow-xl bg-[#3E2318]">
                    <img src="{{ asset('images/logo-veronicafe.png') }}" alt="VeroniCafè Logo" class="w-full h-full object-cover">
                </div>
                <h1 class="mt-6 font-serif text-3xl font-bold tracking-tight text-white">
                    Veroni<span class="text-[#EBB740] italic">Cafè</span>
                </h1>
                <p class="mt-2 text-xs font-semibold uppercase tracking-[0.2em] text-[#D4B999]">
                    Artisan Coffee &amp; Kitchen
                </p>
                <p class="mt-5 text-sm text-[#E6D7C3]/80 leading-relaxed">
                    Kelola pesanan barista, menu makanan &amp; minuman, serta laporan penjualan harian dalam satu ruang kasir yang hangat dan cepat.
                </p>
            </div>

            <div class="relative mt-8 pt-6 border-t border-white/10 flex items-center gap-3 text-xs text-[#D4B999]">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                <span>Point of Sale System Ready</span>
            </div>
        </div>

        <!-- Right Login Form -->
        <div class="md:col-span-7 p-8 sm:p-10 bg-white flex flex-col justify-center">
            <div class="mb-7">
                <h2 class="font-serif text-2xl font-bold text-[#26140D]">Selamat Datang Kembali</h2>
                <p class="text-sm text-stone-500 mt-1">Masuk dengan akun Kasir atau Owner Anda</p>
            </div>

            @if(session('status'))
                <div class="mb-5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 text-sm font-medium">
                    {{ session('status') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-5 rounded-xl bg-red-50 border border-red-200 text-red-700 px-4 py-3 text-sm font-medium">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.attempt') }}" class="space-y-5">
                @csrf
                <div>
                    <label for="username" class="block text-xs font-bold uppercase tracking-wider text-[#5C3317] mb-2">Username</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-stone-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
                            </svg>
                        </span>
                        <input id="username" name="username" type="text" value="{{ old('username') }}" required autofocus
                               placeholder="Masukkan username"
                               class="w-full pl-11 pr-4 py-3 rounded-xl border border-[#E6D7C3] bg-[#FAF6F0]/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#D99B26] focus:border-transparent text-sm text-[#26140D] transition">
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold uppercase tracking-wider text-[#5C3317] mb-2">Password</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-stone-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
                            </svg>
                        </span>
                        <input id="password" name="password" type="password" required
                               placeholder="Masukkan password"
                               class="w-full pl-11 pr-11 py-3 rounded-xl border border-[#E6D7C3] bg-[#FAF6F0]/60 focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#D99B26] focus:border-transparent text-sm text-[#26140D] transition">
                        <button type="button" onclick="togglePassword()"
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-stone-400 hover:text-[#5C3317] transition"
                                aria-label="Tampilkan Password">
                            <svg id="eyeIcon" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between text-sm">
                    <label class="inline-flex items-center gap-2 text-stone-600 cursor-pointer select-none">
                        <input type="checkbox" name="remember" class="rounded border-stone-300 text-[#5C3317] focus:ring-[#D99B26]">
                        <span>Ingat sesi saya</span>
                    </label>
                </div>

                <button type="submit"
                        class="w-full py-3.5 rounded-xl bg-gradient-to-r from-[#3E2318] to-[#26140D] hover:from-[#5C3317] hover:to-[#3E2318] text-white font-bold text-sm tracking-wide transition-all duration-200 shadow-lg shadow-[#26140D]/20 active:scale-[0.99]">
                    Masuk ke Sistem
                </button>
            </form>

            <p class="text-center text-[11px] text-stone-400 mt-8">&copy; {{ date('Y') }} VeroniCafè. Crafted with care.</p>
        </div>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            input.type = input.type === 'password' ? 'text' : 'password';
        }
    </script>
</body>
</html>
