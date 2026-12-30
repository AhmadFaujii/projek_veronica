<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'VeroniCafè POS')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-veronicafe.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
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
                    },
                    colors: {
                        espresso: {
                            50: '#FAF6F0',
                            100: '#F3EAE0',
                            200: '#E6D7C3',
                            300: '#D4B999',
                            500: '#8D5B3C',
                            700: '#5C3317',
                            800: '#3E2318',
                            900: '#26140D',
                            950: '#190C07',
                        },
                        caramel: {
                            300: '#F5CD6B',
                            400: '#EBB740',
                            500: '#D99B26',
                            600: '#B87D14',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        /* Custom subtle scrollbar */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #D4B999; border-radius: 9999px; }
        ::-webkit-scrollbar-thumb:hover { background: #8D5B3C; }
    </style>
</head>
<body class="bg-espresso-50 text-espresso-900 font-sans antialiased selection:bg-caramel-400/30 selection:text-espresso-950">
<div class="min-h-screen flex flex-col lg:flex-row">
    <!-- Mobile Top Bar -->
    <header class="lg:hidden bg-espresso-950 text-white px-4 py-3 flex items-center justify-between shadow-md sticky top-0 z-40">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-xl overflow-hidden ring-1 ring-caramel-400/60 bg-espresso-800 shrink-0">
                <img src="{{ asset('images/logo-veronicafe.png') }}" alt="VeroniCafè" class="w-full h-full object-cover">
            </div>
            <div>
                <h1 class="font-serif font-bold text-base tracking-tight leading-none text-white">Veroni<span class="text-caramel-400 italic">Cafè</span></h1>
                <p class="text-[10px] text-espresso-300 mt-0.5 uppercase tracking-widest">Coffee &amp; Kitchen</p>
            </div>
        </div>
        <button type="button" onclick="toggleMobileSidebar()"
                class="p-2 rounded-xl bg-white/10 hover:bg-white/20 text-espresso-100 transition" aria-label="Toggle Menu">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/>
            </svg>
        </button>
    </header>

    <!-- Mobile Backdrop -->
    <div id="sidebarBackdrop" onclick="toggleMobileSidebar()"
         class="hidden fixed inset-0 bg-espresso-950/60 backdrop-blur-xs z-40 lg:hidden"></div>

    <!-- Sidebar -->
    <aside id="appSidebar"
           class="fixed inset-y-0 left-0 z-50 w-68 bg-gradient-to-b from-espresso-900 via-espresso-950 to-[#120804] text-white flex-shrink-0 flex flex-col justify-between shadow-2xl transform -translate-x-full lg:translate-x-0 lg:static transition-transform duration-300 ease-out w-64">
        <div>
            <!-- Brand Header -->
            <div class="px-5 py-6 border-b border-white/10 flex items-center gap-3.5 relative overflow-hidden">
                <div class="absolute -right-6 -top-6 w-24 h-24 rounded-full bg-caramel-500/10 blur-xl pointer-events-none"></div>
                <div class="w-12 h-12 rounded-2xl overflow-hidden ring-2 ring-caramel-400/50 shadow-lg flex-shrink-0 bg-espresso-800">
                    <img src="{{ asset('images/logo-veronicafe.png') }}" alt="VeroniCafè" class="w-full h-full object-cover">
                </div>
                <div class="relative">
                    <h1 class="font-serif font-bold text-xl tracking-tight leading-none text-white">Veroni<span class="text-caramel-400 italic">Cafè</span></h1>
                    <p class="text-[10px] text-espresso-300 mt-1.5 font-semibold tracking-[0.2em] uppercase">Artisan POS</p>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="p-4 space-y-1.5 text-sm">
                <a href="{{ route('dashboard') }}"
                   class="group flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all duration-200 {{ request()->routeIs('dashboard') ? 'bg-gradient-to-r from-caramel-500 to-caramel-400 text-espresso-950 font-bold shadow-md shadow-caramel-500/20' : 'text-espresso-100/85 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-5 h-5 flex-shrink-0 transition-transform group-hover:scale-105" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"/>
                    </svg>
                    <span>Dashboard</span>
                </a>

                @if(auth()->user()->isKasir())
                    <a href="{{ route('pos.index') }}"
                       class="group flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all duration-200 {{ request()->routeIs('pos.*') ? 'bg-gradient-to-r from-caramel-500 to-caramel-400 text-espresso-950 font-bold shadow-md shadow-caramel-500/20' : 'text-espresso-100/85 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-5 h-5 flex-shrink-0 transition-transform group-hover:scale-105" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z"/>
                        </svg>
                        <span>Kasir (POS)</span>
                    </a>
                    <a href="{{ route('stocks.index') }}"
                       class="group flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all duration-200 {{ request()->routeIs('stocks.*') ? 'bg-gradient-to-r from-caramel-500 to-caramel-400 text-espresso-950 font-bold shadow-md shadow-caramel-500/20' : 'text-espresso-100/85 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-5 h-5 flex-shrink-0 transition-transform group-hover:scale-105" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"/>
                        </svg>
                        <span>Stok Menu</span>
                    </a>
                @endif

                @if(auth()->user()->isOwner())
                    <div class="pt-5 pb-1.5 px-3 text-[10px] font-bold uppercase tracking-[0.18em] text-espresso-300/60">
                        Manajemen
                    </div>
                    <a href="{{ route('owner.categories.index') }}"
                       class="group flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all duration-200 {{ request()->routeIs('owner.categories.*') ? 'bg-gradient-to-r from-caramel-500 to-caramel-400 text-espresso-950 font-bold shadow-md shadow-caramel-500/20' : 'text-espresso-100/85 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-5 h-5 flex-shrink-0 transition-transform group-hover:scale-105" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z"/>
                        </svg>
                        <span>Kategori Menu</span>
                    </a>
                    <a href="{{ route('owner.menus.index') }}"
                       class="group flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all duration-200 {{ request()->routeIs('owner.menus.*') ? 'bg-gradient-to-r from-caramel-500 to-caramel-400 text-espresso-950 font-bold shadow-md shadow-caramel-500/20' : 'text-espresso-100/85 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-5 h-5 flex-shrink-0 transition-transform group-hover:scale-105" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"/>
                        </svg>
                        <span>Menu &amp; Harga</span>
                    </a>
                    <a href="{{ route('owner.cashiers.index') }}"
                       class="group flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all duration-200 {{ request()->routeIs('owner.cashiers.*') ? 'bg-gradient-to-r from-caramel-500 to-caramel-400 text-espresso-950 font-bold shadow-md shadow-caramel-500/20' : 'text-espresso-100/85 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-5 h-5 flex-shrink-0 transition-transform group-hover:scale-105" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/>
                        </svg>
                        <span>Akun Kasir</span>
                    </a>
                    <a href="{{ route('owner.reports.index') }}"
                       class="group flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all duration-200 {{ request()->routeIs('owner.reports.*') ? 'bg-gradient-to-r from-caramel-500 to-caramel-400 text-espresso-950 font-bold shadow-md shadow-caramel-500/20' : 'text-espresso-100/85 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-5 h-5 flex-shrink-0 transition-transform group-hover:scale-105" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/>
                        </svg>
                        <span>Laporan Penjualan</span>
                    </a>
                @endif

                <div class="pt-5 pb-1.5 px-3 text-[10px] font-bold uppercase tracking-[0.18em] text-espresso-300/60">
                    Transaksi
                </div>
                <a href="{{ route('transactions.index') }}"
                   class="group flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all duration-200 {{ request()->routeIs('transactions.*') ? 'bg-gradient-to-r from-caramel-500 to-caramel-400 text-espresso-950 font-bold shadow-md shadow-caramel-500/20' : 'text-espresso-100/85 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-5 h-5 flex-shrink-0 transition-transform group-hover:scale-105" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z"/>
                    </svg>
                    <span>Riwayat Transaksi</span>
                </a>
            </nav>
        </div>

        <!-- User Footer -->
        <div class="p-4 border-t border-white/10 bg-black/20">
            <div class="mb-3 px-2 flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-caramel-400/30 to-caramel-600/20 border border-caramel-400/40 flex items-center justify-center text-caramel-300 font-bold text-sm shrink-0">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div class="min-w-0">
                    <p class="text-sm font-semibold text-white truncate">{{ auth()->user()->name }}</p>
                    <span class="inline-block text-[10px] uppercase tracking-wider px-2 py-0.5 rounded-full bg-caramel-500/20 text-caramel-300 font-bold mt-0.5">
                        {{ auth()->user()->role }}
                    </span>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="w-full py-2.5 px-3 rounded-xl bg-white/8 hover:bg-red-600/90 text-espresso-100 hover:text-white text-xs font-semibold transition-all duration-200 flex items-center justify-center gap-2 border border-white/10 hover:border-red-500">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75"/>
                    </svg>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-4 sm:p-6 lg:p-8 overflow-y-auto">
        @if(session('success'))
            <div class="mb-5 rounded-2xl bg-emerald-50 border border-emerald-200/80 text-emerald-800 px-4 py-3 text-sm font-medium shadow-xs flex items-center gap-2.5">
                <span class="w-2 h-2 rounded-full bg-emerald-500 shrink-0"></span>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-5 rounded-2xl bg-red-50 border border-red-200/80 text-red-800 px-4 py-3 text-sm font-medium shadow-xs flex items-center gap-2.5">
                <span class="w-2 h-2 rounded-full bg-red-500 shrink-0"></span>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="mb-5 rounded-2xl bg-red-50 border border-red-200/80 text-red-800 px-4 py-3 text-sm shadow-xs">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</div>

<script>
    function toggleMobileSidebar() {
        const sidebar = document.getElementById('appSidebar');
        const backdrop = document.getElementById('sidebarBackdrop');
        const isClosed = sidebar.classList.contains('-translate-x-full');
        if (isClosed) {
            sidebar.classList.remove('-translate-x-full');
            backdrop.classList.remove('hidden');
        } else {
            sidebar.classList.add('-translate-x-full');
            backdrop.classList.add('hidden');
        }
    }

    // Shared VeroniCafè Chart.js theme & helpers
    window.vcFormatRupiah = function (value) {
        return 'Rp ' + Math.round(Number(value) || 0).toLocaleString('id-ID');
    };
    window.vcShortRupiah = function (value) {
        const n = Number(value) || 0;
        if (n >= 1000000) return 'Rp ' + (n / 1000000).toFixed(n % 1000000 === 0 ? 0 : 1).replace('.', ',') + ' jt';
        if (n >= 1000) return 'Rp ' + Math.round(n / 1000) + ' rb';
        return 'Rp ' + n;
    };
    if (window.Chart) {
        Chart.defaults.font.family = '"Plus Jakarta Sans", sans-serif';
        Chart.defaults.color = '#6B5548';
        Chart.defaults.plugins.tooltip.backgroundColor = 'rgba(25, 12, 7, 0.94)';
        Chart.defaults.plugins.tooltip.titleColor = '#F5CD6B';
        Chart.defaults.plugins.tooltip.bodyColor = '#FAF6F0';
        Chart.defaults.plugins.tooltip.borderColor = 'rgba(217, 155, 38, 0.4)';
        Chart.defaults.plugins.tooltip.borderWidth = 1;
        Chart.defaults.plugins.tooltip.padding = 12;
        Chart.defaults.plugins.tooltip.cornerRadius = 12;
        Chart.defaults.plugins.tooltip.displayColors = true;
        Chart.defaults.plugins.tooltip.boxPadding = 6;
        Chart.defaults.plugins.tooltip.titleFont = { family: '"Plus Jakarta Sans", sans-serif', size: 12, weight: '700' };
        Chart.defaults.plugins.tooltip.bodyFont = { family: '"Plus Jakarta Sans", sans-serif', size: 12, weight: '600' };
        Chart.defaults.elements.arc.borderWidth = 2;
        Chart.defaults.elements.arc.borderColor = '#FFFFFF';
    }
</script>
@stack('scripts')
</body>
</html>
