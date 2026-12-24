<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk {{ $transaction->invoice_number }} - Veronicafe</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: #fff !important; }
            .receipt-box { box-shadow: none !important; border: none !important; margin: 0 !important; }
        }
    </style>
</head>
<body class="bg-stone-100 min-h-screen py-8 px-4 flex flex-col items-center">
    <div class="no-print mb-4 flex flex-wrap gap-2 justify-center">
        <button type="button" onclick="window.print()"
                class="px-5 py-2.5 rounded-xl bg-[#3E2723] hover:bg-[#5D4037] text-white text-sm font-semibold shadow">
            Cetak Struk
        </button>
        @if(auth()->user()->isKasir())
            <a href="{{ route('pos.index') }}"
               class="px-5 py-2.5 rounded-xl bg-[#C88A4B] hover:bg-[#B07336] text-white text-sm font-semibold shadow">
                Transaksi Baru (POS)
            </a>
        @endif
        <a href="{{ route('transactions.index') }}"
           class="px-5 py-2.5 rounded-xl bg-white border border-stone-300 text-stone-700 text-sm font-semibold">
            Riwayat Transaksi
        </a>
    </div>

    <div class="receipt-box w-full max-w-xs bg-white border border-stone-200 rounded-xl shadow-md p-5 font-mono text-xs text-stone-800">
        <div class="text-center border-b border-dashed border-stone-300 pb-3 mb-3">
            <img src="{{ asset('images/logo-veronicafe.png') }}" alt="VeroniCafè" class="w-16 h-16 mx-auto rounded-xl object-cover mb-2">
            <h1 class="text-base font-bold tracking-wide uppercase">VeroniCafè</h1>
            <p class="text-[11px] text-stone-500">Coffee Shop &amp; Eatery</p>
            <p class="text-[11px] text-stone-500 mt-1">{{ $transaction->created_at->format('d/m/Y H:i') }}</p>
        </div>

        <div class="space-y-1 border-b border-dashed border-stone-300 pb-3 mb-3 text-[11px]">
            <div class="flex justify-between">
                <span>No. Invoice</span>
                <span class="font-bold">{{ $transaction->invoice_number }}</span>
            </div>
            <div class="flex justify-between">
                <span>Kasir</span>
                <span>{{ $transaction->user->name ?? '-' }}</span>
            </div>
            @if($transaction->customer_name)
                <div class="flex justify-between">
                    <span>Pelanggan</span>
                    <span>{{ $transaction->customer_name }}</span>
                </div>
            @endif
        </div>

        <div class="space-y-2 border-b border-dashed border-stone-300 pb-3 mb-3">
            @foreach($transaction->items as $item)
                <div>
                    <div class="font-semibold">{{ $item->menu_name }}</div>
                    <div class="flex justify-between text-[11px] text-stone-600">
                        <span>{{ $item->quantity }} x Rp {{ number_format($item->unit_price, 0, ',', '.') }}</span>
                        <span class="font-semibold text-stone-800">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="space-y-1 text-[11px]">
            <div class="flex justify-between text-xs font-bold">
                <span>TOTAL</span>
                <span>Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between">
                <span>Bayar ({{ strtoupper($transaction->payment_method) }})</span>
                <span>Rp {{ number_format($transaction->paid_amount, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between">
                <span>Kembalian</span>
                <span>Rp {{ number_format($transaction->change_amount, 0, ',', '.') }}</span>
            </div>
        </div>

        @if($transaction->notes)
            <div class="mt-3 pt-2 border-t border-dashed border-stone-300 text-[11px] text-stone-600">
                Catatan: {{ $transaction->notes }}
            </div>
        @endif

        <div class="mt-4 pt-3 border-t border-dashed border-stone-300 text-center text-[11px] text-stone-500">
            <p>Terima kasih telah berkunjung!</p>
            <p>Nikmati kopi Anda di Veronicafe</p>
        </div>
    </div>
</body>
</html>
