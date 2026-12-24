@extends('layouts.app')

@section('title', 'Dashboard Kasir - VeroniCafè POS')

@section('content')
<div class="mb-7 rounded-3xl bg-gradient-to-r from-espresso-950 via-espresso-900 to-espresso-800 text-white p-6 shadow-xl relative overflow-hidden border border-espresso-700/40">
    <div class="absolute -right-10 -top-10 w-44 h-44 rounded-full bg-caramel-500/15 blur-3xl pointer-events-none"></div>
    <div class="relative flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-caramel-300">Shift Kasir</p>
            <h2 class="font-serif text-2xl sm:text-3xl font-bold tracking-tight mt-1">Selamat Bertugas, {{ auth()->user()->name }}</h2>
            <p class="text-xs sm:text-sm text-espresso-200/85 mt-1">Siap melayani pesanan kopi &amp; hidangan VeroniCafè hari ini</p>
        </div>
        <a href="{{ route('pos.index') }}"
           class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-gradient-to-r from-caramel-500 to-caramel-400 hover:from-caramel-600 hover:to-caramel-500 text-espresso-950 text-sm font-extrabold shadow-lg transition">
            <span>+ Mulai Transaksi Baru (POS)</span>
        </a>
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
    <div class="bg-white rounded-2xl p-5 border border-espresso-200/80 shadow-xs hover:shadow-md transition">
        <p class="text-[11px] font-bold uppercase tracking-wider text-espresso-500">Penjualan Saya Hari Ini</p>
        <p class="mt-2 text-2xl font-extrabold text-espresso-900 tabular-nums">Rp {{ number_format($myTodayRevenue, 0, ',', '.') }}</p>
    </div>
    <div class="bg-white rounded-2xl p-5 border border-espresso-200/80 shadow-xs hover:shadow-md transition">
        <p class="text-[11px] font-bold uppercase tracking-wider text-espresso-500">Transaksi Saya Hari Ini</p>
        <p class="mt-2 text-2xl font-extrabold text-caramel-600 tabular-nums">{{ $myTodayTransactions }} Transaksi</p>
    </div>
    <div class="bg-white rounded-2xl p-5 border border-espresso-200/80 shadow-xs hover:shadow-md transition">
        <p class="text-[11px] font-bold uppercase tracking-wider text-espresso-500">Menu Tersedia</p>
        <p class="mt-2 text-2xl font-extrabold text-emerald-600 tabular-nums">{{ $availableMenus }} Menu</p>
    </div>
</div>

<div class="bg-white rounded-3xl border border-espresso-200/80 shadow-xs overflow-hidden">
    <div class="px-6 py-4 border-b border-espresso-100 flex items-center justify-between bg-espresso-50/50">
        <h3 class="font-serif font-bold text-lg text-espresso-900">Transaksi Terakhir Saya</h3>
        <a href="{{ route('transactions.index') }}" class="text-xs font-bold text-caramel-600 hover:underline">Lihat Semua &rarr;</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-espresso-50/70 text-espresso-700 text-[11px] uppercase tracking-wider">
                <tr>
                    <th class="px-6 py-3">Invoice</th>
                    <th class="px-6 py-3">Pelanggan</th>
                    <th class="px-6 py-3">Metode</th>
                    <th class="px-6 py-3 text-right">Total</th>
                    <th class="px-6 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-espresso-100">
                @forelse($recentTransactions as $trx)
                    <tr class="hover:bg-espresso-50/50 transition">
                        <td class="px-6 py-3.5 font-bold text-espresso-900">{{ $trx->invoice_number }}</td>
                        <td class="px-6 py-3.5 text-stone-600">{{ $trx->customer_name ?: '-' }}</td>
                        <td class="px-6 py-3.5">
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase bg-espresso-100 text-espresso-800">{{ $trx->payment_method }}</span>
                        </td>
                        <td class="px-6 py-3.5 text-right font-extrabold text-espresso-900 tabular-nums">Rp {{ number_format($trx->total_amount, 0, ',', '.') }}</td>
                        <td class="px-6 py-3.5 text-right">
                            <a href="{{ route('transactions.receipt', $trx) }}" target="_blank"
                               class="text-xs font-bold text-caramel-600 hover:underline">Cetak Struk</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-stone-400">Belum ada transaksi hari ini.</td>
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
@endsection
