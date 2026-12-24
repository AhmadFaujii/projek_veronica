@extends('layouts.app')

@section('title', 'Riwayat Transaksi - Veronicafe POS')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold text-espresso-900">Riwayat Transaksi</h2>
    <p class="text-sm text-stone-500">
        {{ auth()->user()->isOwner() ? 'Seluruh riwayat transaksi penjualan Veronicafe' : 'Riwayat transaksi yang Anda proses' }}
    </p>
</div>

<form method="GET" action="{{ route('transactions.index') }}" class="bg-white rounded-2xl border border-stone-200/80 p-4 mb-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari invoice / pelanggan..."
           class="lg:col-span-2 px-3.5 py-2 rounded-xl border border-stone-300 text-sm">

    <input type="date" name="start_date" value="{{ request('start_date') }}"
           class="px-3.5 py-2 rounded-xl border border-stone-300 text-sm">

    <input type="date" name="end_date" value="{{ request('end_date') }}"
           class="px-3.5 py-2 rounded-xl border border-stone-300 text-sm">

    <select name="payment_method" class="px-3.5 py-2 rounded-xl border border-stone-300 text-sm">
        <option value="">Semua Metode</option>
        <option value="cash" @selected(request('payment_method') === 'cash')>Cash</option>
        <option value="qris" @selected(request('payment_method') === 'qris')>QRIS</option>
    </select>

    @if(auth()->user()->isOwner())
        <select name="user_id" class="px-3.5 py-2 rounded-xl border border-stone-300 text-sm">
            <option value="">Semua Kasir</option>
            @foreach($cashiers as $c)
                <option value="{{ $c->id }}" @selected(request('user_id') == $c->id)>{{ $c->name }}</option>
            @endforeach
        </select>
    @endif

    <div class="flex flex-wrap items-center justify-between gap-2 {{ auth()->user()->isOwner() ? 'lg:col-span-6' : 'sm:col-span-2 lg:col-span-6' }}">
        <div class="flex items-center gap-2 text-xs font-semibold text-stone-600">
            <span>Tampilkan</span>
            <select name="per_page" onchange="this.form.submit()" class="px-2.5 py-1.5 rounded-xl border border-stone-300 bg-white text-xs font-bold text-espresso-900">
                @foreach([5, 10, 15, 25, 50] as $size)
                    <option value="{{ $size }}" @selected(($perPage ?? 10) == $size)>{{ $size }} / halaman</option>
                @endforeach
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="px-4 py-2 rounded-xl bg-espresso-900 hover:bg-espresso-800 text-caramel-300 text-sm font-semibold transition">Filter</button>
            @if(request()->hasAny(['search', 'start_date', 'end_date', 'payment_method', 'user_id', 'per_page']))
                <a href="{{ route('transactions.index') }}" class="px-4 py-2 rounded-xl border border-stone-300 text-sm font-semibold text-stone-600 hover:bg-stone-50 transition">Reset</a>
            @endif
        </div>
    </div>
</form>

<div class="bg-white rounded-2xl border border-stone-200/80 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-stone-50 text-stone-500 text-xs uppercase">
                <tr>
                    <th class="px-6 py-3">Invoice</th>
                    <th class="px-6 py-3">Waktu</th>
                    @if(auth()->user()->isOwner())
                        <th class="px-6 py-3">Kasir</th>
                    @endif
                    <th class="px-6 py-3">Pelanggan</th>
                    <th class="px-6 py-3">Metode</th>
                    <th class="px-6 py-3 text-right">Total</th>
                    <th class="px-6 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
                @forelse($transactions as $trx)
                    <tr class="hover:bg-stone-50/70">
                        <td class="px-6 py-3.5 font-semibold text-espresso-900">{{ $trx->invoice_number }}</td>
                        <td class="px-6 py-3.5 text-stone-600">{{ $trx->created_at->format('d/m/Y H:i') }}</td>
                        @if(auth()->user()->isOwner())
                            <td class="px-6 py-3.5 text-stone-600">{{ $trx->user->name ?? '-' }}</td>
                        @endif
                        <td class="px-6 py-3.5 text-stone-600">{{ $trx->customer_name ?: '-' }}</td>
                        <td class="px-6 py-3.5 uppercase text-xs font-semibold text-stone-600">{{ $trx->payment_method }}</td>
                        <td class="px-6 py-3.5 text-right font-bold text-espresso-900">Rp {{ number_format($trx->total_amount, 0, ',', '.') }}</td>
                        <td class="px-6 py-3.5 text-right space-x-2">
                            <a href="{{ route('transactions.show', $trx) }}" class="text-xs font-semibold text-espresso-700 hover:underline">Detail</a>
                            <a href="{{ route('transactions.receipt', $trx) }}" target="_blank" class="text-xs font-semibold text-caramel-600 hover:underline">Struk</a>
                            @if(auth()->user()->isOwner())
                                <form method="POST" action="{{ route('owner.transactions.destroy', $trx) }}" class="inline"
                                      onsubmit="return confirm('Yakin ingin menghapus transaksi {{ $trx->invoice_number }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-red-600 hover:underline">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ auth()->user()->isOwner() ? 7 : 6 }}" class="px-6 py-8 text-center text-stone-400">
                            Tidak ada transaksi ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($transactions->total() > 0)
        <div class="px-6 py-4 border-t border-espresso-100 bg-espresso-50/40">
            {{ $transactions->links() }}
        </div>
    @endif
</div>
@endsection
