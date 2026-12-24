@extends('layouts.app')

@section('title', 'Detail Transaksi ' . $transaction->invoice_number)

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
    <div>
        <h2 class="text-2xl font-bold text-espresso-900">Detail Transaksi</h2>
        <p class="text-sm text-stone-500">{{ $transaction->invoice_number }}</p>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('transactions.index') }}"
           class="px-4 py-2.5 rounded-xl border border-stone-300 text-sm font-semibold text-stone-700 bg-white">
            Kembali
        </a>
        <a href="{{ route('transactions.receipt', $transaction) }}" target="_blank"
           class="px-4 py-2.5 rounded-xl bg-caramel-500 hover:bg-caramel-600 text-white text-sm font-semibold">
            Cetak Struk
        </a>
    </div>
</div>

<div class="bg-white rounded-2xl border border-stone-200/80 shadow-sm p-6 max-w-3xl">
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 pb-5 border-b border-stone-100 text-sm">
        <div>
            <p class="text-xs text-stone-400 font-semibold uppercase">Tanggal</p>
            <p class="font-semibold text-espresso-900 mt-1">{{ $transaction->created_at->format('d/m/Y H:i') }}</p>
        </div>
        <div>
            <p class="text-xs text-stone-400 font-semibold uppercase">Kasir</p>
            <p class="font-semibold text-espresso-900 mt-1">{{ $transaction->user->name ?? '-' }}</p>
        </div>
        <div>
            <p class="text-xs text-stone-400 font-semibold uppercase">Pelanggan</p>
            <p class="font-semibold text-espresso-900 mt-1">{{ $transaction->customer_name ?: '-' }}</p>
        </div>
        <div>
            <p class="text-xs text-stone-400 font-semibold uppercase">Pembayaran</p>
            <p class="font-semibold uppercase text-espresso-900 mt-1">{{ $transaction->payment_method }}</p>
        </div>
    </div>

    <div class="my-5 overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-stone-50 text-stone-500 text-xs uppercase">
                <tr>
                    <th class="px-4 py-2.5">Menu</th>
                    <th class="px-4 py-2.5 text-right">Harga</th>
                    <th class="px-4 py-2.5 text-center">Qty</th>
                    <th class="px-4 py-2.5 text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
                @foreach($transaction->items as $item)
                    <tr>
                        <td class="px-4 py-3 font-semibold text-espresso-900">{{ $item->menu_name }}</td>
                        <td class="px-4 py-3 text-right text-stone-600">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-center text-stone-600">{{ $item->quantity }}</td>
                        <td class="px-4 py-3 text-right font-semibold text-espresso-900">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="border-t border-stone-200 pt-4 space-y-2 text-sm max-w-xs ml-auto">
        <div class="flex justify-between font-bold text-base text-espresso-900">
            <span>Total</span>
            <span>Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</span>
        </div>
        <div class="flex justify-between text-stone-600">
            <span>Bayar</span>
            <span>Rp {{ number_format($transaction->paid_amount, 0, ',', '.') }}</span>
        </div>
        <div class="flex justify-between text-emerald-600 font-semibold">
            <span>Kembalian</span>
            <span>Rp {{ number_format($transaction->change_amount, 0, ',', '.') }}</span>
        </div>
    </div>

    @if($transaction->notes)
        <div class="mt-4 pt-4 border-t border-stone-100 text-sm text-stone-600">
            <span class="font-semibold">Catatan:</span> {{ $transaction->notes }}
        </div>
    @endif
</div>
@endsection
