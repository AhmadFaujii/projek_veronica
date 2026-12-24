@extends('layouts.app')

@section('title', 'Dashboard Owner - VeroniCafè POS')

@section('content')
<div class="mb-7 rounded-3xl bg-gradient-to-r from-espresso-950 via-espresso-900 to-espresso-800 text-white p-6 shadow-xl relative overflow-hidden border border-espresso-700/40">
    <div class="absolute -right-10 -top-10 w-44 h-44 rounded-full bg-caramel-500/15 blur-3xl pointer-events-none"></div>
    <div class="relative flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-caramel-300">Ringkasan Bisnis</p>
            <h2 class="font-serif text-2xl sm:text-3xl font-bold tracking-tight mt-1">Dashboard Owner</h2>
            <p class="text-xs sm:text-sm text-espresso-200/85 mt-1">Pantau performa penjualan &amp; operasional VeroniCafè Coffee Shop</p>
        </div>
        <a href="{{ route('owner.reports.index') }}"
           class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-caramel-500 to-caramel-400 hover:from-caramel-600 hover:to-caramel-500 text-espresso-950 text-sm font-extrabold shadow-md transition">
            <span>Lihat Laporan Penjualan</span>
        </a>
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="bg-white rounded-2xl p-5 border border-espresso-200/80 shadow-xs hover:shadow-md transition">
        <p class="text-[11px] font-bold uppercase tracking-wider text-espresso-500">Pendapatan Hari Ini</p>
        <p class="mt-2 text-2xl font-extrabold text-espresso-900 tabular-nums">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</p>
        <p class="mt-1.5 text-xs text-stone-500">{{ $todayTransactions }} transaksi hari ini</p>
    </div>
    <div class="bg-white rounded-2xl p-5 border border-espresso-200/80 shadow-xs hover:shadow-md transition">
        <p class="text-[11px] font-bold uppercase tracking-wider text-espresso-500">Pendapatan Bulan Ini</p>
        <p class="mt-2 text-2xl font-extrabold text-caramel-600 tabular-nums">Rp {{ number_format($monthRevenue, 0, ',', '.') }}</p>
        <p class="mt-1.5 text-xs text-stone-500">{{ now()->translatedFormat('F Y') }}</p>
    </div>
    <div class="bg-white rounded-2xl p-5 border border-espresso-200/80 shadow-xs hover:shadow-md transition">
        <p class="text-[11px] font-bold uppercase tracking-wider text-espresso-500">Menu &amp; Kategori</p>
        <p class="mt-2 text-2xl font-extrabold text-espresso-900 tabular-nums">{{ $totalMenus }} Menu</p>
        <p class="mt-1.5 text-xs text-stone-500">Dalam {{ $totalCategories }} kategori</p>
    </div>
    <div class="bg-white rounded-2xl p-5 border border-espresso-200/80 shadow-xs hover:shadow-md transition">
        <p class="text-[11px] font-bold uppercase tracking-wider text-espresso-500">Akun Kasir Aktif</p>
        <p class="mt-2 text-2xl font-extrabold text-emerald-600 tabular-nums">{{ $activeCashiers }} Kasir</p>
        <p class="mt-1.5 text-xs text-stone-500">Siap melayani transaksi</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 bg-white rounded-3xl border border-espresso-200/80 shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-espresso-100 flex items-center justify-between bg-espresso-50/50">
            <h3 class="font-serif font-bold text-lg text-espresso-900">Transaksi Terbaru</h3>
            <a href="{{ route('transactions.index') }}" class="text-xs font-bold text-caramel-600 hover:underline">Lihat Semua &rarr;</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-espresso-50/70 text-espresso-700 text-[11px] uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-3">Invoice</th>
                        <th class="px-6 py-3">Kasir</th>
                        <th class="px-6 py-3">Metode</th>
                        <th class="px-6 py-3 text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-espresso-100">
                    @forelse($recentTransactions as $trx)
                        <tr class="hover:bg-espresso-50/50 transition">
                            <td class="px-6 py-3.5 font-bold text-espresso-900">
                                <a href="{{ route('transactions.show', $trx) }}" class="hover:text-caramel-600 hover:underline">{{ $trx->invoice_number }}</a>
                            </td>
                            <td class="px-6 py-3.5 text-stone-600">{{ $trx->user->name ?? '-' }}</td>
                            <td class="px-6 py-3.5">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase bg-espresso-100 text-espresso-800">{{ $trx->payment_method }}</span>
                            </td>
                            <td class="px-6 py-3.5 text-right font-extrabold text-espresso-900 tabular-nums">Rp {{ number_format($trx->total_amount, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-stone-400">Belum ada transaksi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($recentTransactions->total() > 0)
            <div class="px-6 py-4 border-t border-espresso-100 bg-espresso-50/40">
                {{ $recentTransactions->links() }}
            </div>
        @endif
    </div>

    <div class="bg-white rounded-3xl border border-espresso-200/80 shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-espresso-100 bg-espresso-50/50">
            <h3 class="font-serif font-bold text-lg text-espresso-900">Menu Terlaris</h3>
        </div>
        <div class="p-6 space-y-4">
            @forelse($topMenus as $item)
                <div class="flex items-center justify-between gap-3 pb-3 border-b border-espresso-100/70 last:border-0 last:pb-0">
                    <div>
                        <p class="font-bold text-sm text-espresso-900">{{ $item->menu_name }}</p>
                        <p class="text-xs text-stone-500">{{ $item->total_qty }} terjual</p>
                    </div>
                    <p class="text-sm font-extrabold text-caramel-600 tabular-nums">Rp {{ number_format($item->total_sales, 0, ',', '.') }}</p>
                </div>
            @empty
                <p class="text-sm text-stone-400 text-center py-4">Belum ada data penjualan.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
