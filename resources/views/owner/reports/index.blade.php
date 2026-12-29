@extends('layouts.app')

@section('title', 'Laporan Penjualan - Veronicafe POS')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
    <div>
        <h2 class="text-2xl font-bold text-espresso-900">Laporan Penjualan & Pendapatan</h2>
        <p class="text-sm text-stone-500">Periode {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}</p>
    </div>
    <a href="{{ route('owner.reports.print', ['start_date' => $startDate, 'end_date' => $endDate, 'user_id' => $cashierId]) }}" target="_blank"
       class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-espresso-900 hover:bg-espresso-700 text-white text-sm font-semibold transition">
        Cetak Laporan
    </a>
</div>

<form method="GET" action="{{ route('owner.reports.index') }}" class="bg-white rounded-2xl border border-stone-200/80 p-4 mb-6 flex flex-col sm:flex-row flex-wrap items-end gap-3">
    <div class="w-full sm:w-auto">
        <label class="block text-xs font-semibold text-stone-600 mb-1">Tanggal Mulai</label>
        <input type="date" name="start_date" value="{{ $startDate }}" class="w-full px-3.5 py-2 rounded-xl border border-stone-300 text-sm">
    </div>
    <div class="w-full sm:w-auto">
        <label class="block text-xs font-semibold text-stone-600 mb-1">Tanggal Akhir</label>
        <input type="date" name="end_date" value="{{ $endDate }}" class="w-full px-3.5 py-2 rounded-xl border border-stone-300 text-sm">
    </div>
    <div class="w-full sm:w-56">
        <label class="block text-xs font-semibold text-stone-600 mb-1">Kasir yang Melayani</label>
        <select name="user_id" class="w-full px-3.5 py-2 rounded-xl border border-stone-300 text-sm bg-white">
            <option value="">Semua Kasir</option>
            @foreach($cashiers as $c)
                <option value="{{ $c->id }}" @selected($cashierId == $c->id)>{{ $c->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="flex gap-2">
        <button type="submit" class="px-5 py-2 rounded-xl bg-caramel-500 hover:bg-caramel-600 text-white text-sm font-semibold">
            Tampilkan
        </button>
        @if($cashierId)
            <a href="{{ route('owner.reports.index', ['start_date' => $startDate, 'end_date' => $endDate]) }}"
               class="px-4 py-2 rounded-xl border border-stone-300 text-sm font-semibold text-stone-600 hover:bg-stone-50">
                Reset Kasir
            </a>
        @endif
    </div>
</form>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-2xl p-5 border border-stone-200/80 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-wider text-stone-400">Total Pendapatan</p>
        <p class="mt-2 text-2xl font-extrabold text-espresso-900">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
    </div>
    <div class="bg-white rounded-2xl p-5 border border-stone-200/80 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-wider text-stone-400">Total Transaksi</p>
        <p class="mt-2 text-2xl font-extrabold text-caramel-600">{{ $totalTransactions }}</p>
    </div>
    <div class="bg-white rounded-2xl p-5 border border-stone-200/80 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-wider text-stone-400">Total Item Terjual</p>
        <p class="mt-2 text-2xl font-extrabold text-espresso-900">{{ $totalItemsSold }}</p>
    </div>
    <div class="bg-white rounded-2xl p-5 border border-stone-200/80 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-wider text-stone-400">Rata-rata / Transaksi</p>
        <p class="mt-2 text-2xl font-extrabold text-emerald-600">Rp {{ number_format($averageTransaction, 0, ',', '.') }}</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    <div class="bg-white rounded-2xl border border-stone-200/80 shadow-sm overflow-hidden flex flex-col">
        <div class="px-6 py-4 border-b border-stone-100">
            <h3 class="font-bold text-espresso-900">Ringkasan Harian</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-stone-50 text-stone-500 text-xs uppercase">
                    <tr>
                        <th class="px-6 py-3">Tanggal</th>
                        <th class="px-6 py-3 text-center">Transaksi</th>
                        <th class="px-6 py-3 text-right">Pendapatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse($dailySummary as $day)
                        <tr>
                            <td class="px-6 py-3 font-medium text-espresso-900">{{ \Carbon\Carbon::parse($day->trx_date)->format('d/m/Y') }}</td>
                            <td class="px-6 py-3 text-center text-stone-600">{{ $day->trx_count }}</td>
                            <td class="px-6 py-3 text-right font-bold text-espresso-900">Rp {{ number_format($day->total_revenue, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-6 py-6 text-center text-stone-400">Tidak ada penjualan pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($dailySummary->total() > 0)
    <div class="mt-auto px-6 py-5 border-t border-espresso-100 bg-espresso-50/40">
                {{ $dailySummary->links() }}
            </div>
        @endif
    </div>

    <div class="bg-white rounded-2xl border border-stone-200/80 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-stone-100 flex items-center justify-between">
            <h3 class="font-bold text-espresso-900">Menu Terlaris</h3>
            <span class="text-xs font-semibold text-caramel-600 bg-espresso-50 px-2.5 py-1 rounded-full">Top 10</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-stone-50 text-stone-500 text-xs uppercase">
                    <tr>
                        <th class="px-6 py-3">Menu</th>
                        <th class="px-6 py-3 text-center">Qty</th>
                        <th class="px-6 py-3 text-right">Penjualan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse($topMenus as $item)
                        <tr>
                            <td class="px-6 py-3 font-medium text-espresso-900">{{ $item->menu_name }}</td>
                            <td class="px-6 py-3 text-center text-stone-600">{{ $item->total_qty }}</td>
                            <td class="px-6 py-3 text-right font-bold text-caramel-600">Rp {{ number_format($item->total_sales, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-6 py-6 text-center text-stone-400">Belum ada data.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="bg-white rounded-2xl border border-stone-200/80 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-stone-100">
        <h3 class="font-bold text-espresso-900">Rincian Metode Pembayaran</h3>
    </div>
    <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
        @foreach(['cash' => 'Tunai (Cash)', 'qris' => 'QRIS'] as $key => $label)
            @php $row = $paymentBreakdown->get($key); @endphp
            <div class="p-4 rounded-xl bg-espresso-50 border border-espresso-100">
                <p class="text-xs font-semibold uppercase text-stone-500">{{ $label }}</p>
                <p class="mt-1 text-lg font-extrabold text-espresso-900">Rp {{ number_format($row->total ?? 0, 0, ',', '.') }}</p>
                <p class="text-xs text-stone-500 mt-0.5">{{ $row->trx_count ?? 0 }} transaksi</p>
            </div>
        @endforeach
    </div>
</div>
@endsection
