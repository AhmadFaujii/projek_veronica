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

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
    <!-- Aktivitas 7 Hari Terakhir -->
    <div class="lg:col-span-2 bg-white rounded-3xl border border-espresso-200/80 shadow-xs overflow-hidden flex flex-col">
        <div class="px-6 py-4 border-b border-espresso-100 bg-espresso-50/50 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h3 class="font-serif font-bold text-lg text-espresso-900">Aktivitas Penjualan Saya</h3>
                <p id="kasirTrendSubtitle" class="text-xs text-stone-500 mt-0.5">7 hari terakhir</p>
            </div>
            <div class="inline-flex rounded-xl bg-espresso-100/80 p-1 text-xs font-bold self-start sm:self-auto">
                <button type="button" data-kmetric="revenue" onclick="setKasirMetric('revenue')"
                        class="kasir-metric-btn px-3 py-1 rounded-lg transition bg-caramel-500 text-espresso-950 shadow-xs">Omzet</button>
                <button type="button" data-kmetric="counts" onclick="setKasirMetric('counts')"
                        class="kasir-metric-btn px-3 py-1 rounded-lg transition text-espresso-700 hover:text-espresso-950">Transaksi</button>
            </div>
        </div>
        <div class="p-6 flex-1">
            <div class="relative h-60">
                <canvas id="kasirSalesChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Metode Pembayaran Hari Ini -->
    <div class="bg-white rounded-3xl border border-espresso-200/80 shadow-xs overflow-hidden flex flex-col">
        <div class="px-6 py-4 border-b border-espresso-100 bg-espresso-50/50">
            <h3 class="font-serif font-bold text-lg text-espresso-900">Pembayaran Hari Ini</h3>
            <p class="text-xs text-stone-500 mt-0.5">Distribusi shift saya</p>
        </div>
        @php
            $myPayTotal = array_sum($myPaymentChart['totals']);
            $myPayTrxTotal = array_sum($myPaymentChart['counts']);
        @endphp
        <div class="p-6 flex-1 flex flex-col justify-between gap-4">
            <div class="relative h-44">
                <canvas id="kasirPaymentChart"></canvas>
                <div class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Hari Ini</span>
                    <span class="text-2xl font-extrabold text-espresso-900 tabular-nums">{{ $myPayTrxTotal }}</span>
                </div>
            </div>
            <div class="space-y-2 text-xs">
                @foreach([['idx' => 0, 'label' => 'Tunai (Cash)', 'color' => 'bg-espresso-800'], ['idx' => 1, 'label' => 'QRIS', 'color' => 'bg-caramel-500']] as $p)
                    @php
                        $val = $myPaymentChart['totals'][$p['idx']];
                        $cnt = $myPaymentChart['counts'][$p['idx']];
                    @endphp
                    <div class="flex items-center justify-between px-3 py-2 rounded-xl bg-espresso-50/70 border border-espresso-100">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full {{ $p['color'] }}"></span>
                            <span class="font-semibold text-espresso-900">{{ $p['label'] }}</span>
                            <span class="text-stone-400">({{ $cnt }})</span>
                        </div>
                        <span class="font-extrabold text-espresso-900 tabular-nums">Rp {{ number_format($val, 0, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>
        </div>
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

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (!window.Chart) return;

    const myTrend = @json($mySalesTrend);
    const myPay = @json($myPaymentChart);
    let myMetric = 'revenue';

    function updateKasirSubtitle() {
        const el = document.getElementById('kasirTrendSubtitle');
        if (myMetric === 'revenue') {
            const total = myTrend.revenue.reduce((a, b) => a + b, 0);
            el.innerHTML = '7 hari terakhir: <span class="font-bold text-espresso-900 tabular-nums">' + vcFormatRupiah(total) + '</span>';
        } else {
            const total = myTrend.counts.reduce((a, b) => a + b, 0);
            el.innerHTML = '7 hari terakhir: <span class="font-bold text-espresso-900 tabular-nums">' + total + ' transaksi</span>';
        }
    }
    updateKasirSubtitle();

    const kasirChart = new Chart(document.getElementById('kasirSalesChart'), {
        type: 'bar',
        data: {
            labels: myTrend.labels,
            datasets: [{
                label: 'Pendapatan',
                data: myTrend.revenue,
                backgroundColor: myTrend.labels.map((_, i) => i === myTrend.labels.length - 1 ? '#D99B26' : 'rgba(92, 51, 23, 0.78)'),
                hoverBackgroundColor: '#EBB740',
                borderRadius: 10,
                borderSkipped: false,
                maxBarThickness: 44,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        title: (items) => myTrend.fullDates[items[0].dataIndex] || items[0].label,
                        label: (ctx) => {
                            const i = ctx.dataIndex;
                            return myMetric === 'revenue'
                                ? ' Omzet: ' + vcFormatRupiah(myTrend.revenue[i]) + ' (' + myTrend.counts[i] + ' trx)'
                                : ' Transaksi: ' + myTrend.counts[i] + ' (' + vcFormatRupiah(myTrend.revenue[i]) + ')';
                        }
                    }
                }
            },
            scales: {
                x: { grid: { display: false }, ticks: { font: { size: 11, weight: '600' } } },
                y: {
                    beginAtZero: true,
                    border: { display: false },
                    grid: { color: '#F3EAE0' },
                    ticks: {
                        font: { size: 11, weight: '600' },
                        callback: (val) => myMetric === 'revenue' ? vcShortRupiah(val) : (Number.isInteger(val) ? val : '')
                    }
                }
            }
        }
    });

    window.setKasirMetric = function (metric) {
        myMetric = metric;
        document.querySelectorAll('.kasir-metric-btn').forEach(btn => {
            const active = btn.dataset.kmetric === metric;
            btn.className = 'kasir-metric-btn px-3 py-1 rounded-lg transition ' + (active ? 'bg-caramel-500 text-espresso-950 shadow-xs' : 'text-espresso-700 hover:text-espresso-950');
        });
        kasirChart.data.datasets[0].data = metric === 'revenue' ? myTrend.revenue : myTrend.counts;
        kasirChart.data.datasets[0].label = metric === 'revenue' ? 'Pendapatan' : 'Transaksi';
        updateKasirSubtitle();
        kasirChart.update();
    };

    const payTotal = myPay.totals.reduce((a, b) => a + b, 0);
    new Chart(document.getElementById('kasirPaymentChart'), {
        type: 'doughnut',
        data: {
            labels: payTotal > 0 ? myPay.labels : ['Belum ada transaksi'],
            datasets: [{
                data: payTotal > 0 ? myPay.totals : [1],
                backgroundColor: payTotal > 0 ? ['#3E2318', '#D99B26'] : ['#EFE7DC'],
                hoverOffset: payTotal > 0 ? 8 : 0,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '68%',
            plugins: {
                legend: { display: false },
                tooltip: {
                    enabled: payTotal > 0,
                    callbacks: {
                        label: (ctx) => {
                            const v = myPay.totals[ctx.dataIndex];
                            const c = myPay.counts[ctx.dataIndex];
                            const pct = payTotal > 0 ? Math.round((v / payTotal) * 100) : 0;
                            return ' ' + ctx.label + ': ' + vcFormatRupiah(v) + ' (' + pct + '%, ' + c + ' trx)';
                        }
                    }
                }
            }
        }
    });
});
</script>
@endpush
