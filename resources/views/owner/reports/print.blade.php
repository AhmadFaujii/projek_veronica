<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan Penjualan - Veronicafe</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: #fff !important; }
        }
    </style>
</head>
<body class="bg-stone-100 text-stone-800 p-6 md:p-10">
    <div class="no-print max-w-4xl mx-auto mb-4 flex justify-between items-center">
        <a href="{{ route('owner.reports.index', ['start_date' => $startDate, 'end_date' => $endDate, 'user_id' => $cashierId]) }}"
           class="px-4 py-2 rounded-xl bg-white border border-stone-300 text-sm font-semibold">Kembali</a>
        <button type="button" onclick="window.print()"
                class="px-5 py-2 rounded-xl bg-[#3E2723] text-white text-sm font-semibold">Print / Simpan PDF</button>
    </div>

    <div class="max-w-4xl mx-auto bg-white rounded-2xl border border-stone-200 p-8 shadow-sm">
        <div class="border-b-2 border-stone-800 pb-4 mb-6 flex justify-between items-start">
            <div class="flex items-center gap-3.5">
                <img src="{{ asset('images/logo-veronicafe.png') }}" alt="VeroniCafè" class="w-14 h-14 rounded-xl object-cover">
                <div>
                    <h1 class="text-2xl font-extrabold uppercase tracking-tight">VeroniCafè</h1>
                    <p class="text-sm text-stone-600">Laporan Penjualan &amp; Pendapatan</p>
                </div>
            </div>
            <div class="text-right text-sm">
                <p class="font-semibold">Periode:</p>
                <p>{{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}</p>
                <p class="text-xs text-stone-500 mt-1">Dicetak: {{ now()->format('d/m/Y H:i') }}</p>
            </div>
        </div>

        <div class="grid grid-cols-4 gap-4 mb-6 text-sm">
            <div class="p-3 rounded-xl bg-stone-50 border border-stone-200">
                <p class="text-xs text-stone-500">Total Pendapatan</p>
                <p class="font-bold text-base mt-1">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
            </div>
            <div class="p-3 rounded-xl bg-stone-50 border border-stone-200">
                <p class="text-xs text-stone-500">Jumlah Transaksi</p>
                <p class="font-bold text-base mt-1">{{ $totalTransactions }}</p>
            </div>
            <div class="p-3 rounded-xl bg-stone-50 border border-stone-200">
                <p class="text-xs text-stone-500">Total Item Terjual</p>
                <p class="font-bold text-base mt-1">{{ $totalItemsSold }}</p>
            </div>
            <div class="p-3 rounded-xl bg-stone-50 border border-stone-200">
                <p class="text-xs text-stone-500">Rata-rata Transaksi</p>
                <p class="font-bold text-base mt-1">Rp {{ number_format($averageTransaction, 0, ',', '.') }}</p>
            </div>
        </div>

        <h2 class="font-bold text-sm uppercase tracking-wider text-stone-700 mb-2">Daftar Transaksi</h2>
        <table class="w-full text-xs text-left border border-stone-200 mb-6">
            <thead class="bg-stone-100 text-stone-700 uppercase">
                <tr>
                    <th class="px-3 py-2 border-b">Invoice</th>
                    <th class="px-3 py-2 border-b">Tanggal</th>
                    <th class="px-3 py-2 border-b">Kasir</th>
                    <th class="px-3 py-2 border-b">Metode</th>
                    <th class="px-3 py-2 border-b text-right">Total</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-200">
                @forelse($transactions as $trx)
                    <tr>
                        <td class="px-3 py-2 font-semibold">{{ $trx->invoice_number }}</td>
                        <td class="px-3 py-2">{{ $trx->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-3 py-2">{{ $trx->user->name ?? '-' }}</td>
                        <td class="px-3 py-2 uppercase">{{ $trx->payment_method }}</td>
                        <td class="px-3 py-2 text-right font-semibold">Rp {{ number_format($trx->total_amount, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-3 py-4 text-center text-stone-400">Tidak ada transaksi pada periode ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <h2 class="font-bold text-sm uppercase tracking-wider text-stone-700 mb-2">Menu Terlaris</h2>
        <table class="w-full text-xs text-left border border-stone-200">
            <thead class="bg-stone-100 text-stone-700 uppercase">
                <tr>
                    <th class="px-3 py-2 border-b">Menu</th>
                    <th class="px-3 py-2 border-b text-center">Jumlah Terjual</th>
                    <th class="px-3 py-2 border-b text-right">Total Penjualan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-200">
                @forelse($topMenus as $item)
                    <tr>
                        <td class="px-3 py-2 font-semibold">{{ $item->menu_name }}</td>
                        <td class="px-3 py-2 text-center">{{ $item->total_qty }}</td>
                        <td class="px-3 py-2 text-right font-semibold">Rp {{ number_format($item->total_sales, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-3 py-4 text-center text-stone-400">Belum ada data.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>
