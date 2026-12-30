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

<!-- Grafik Laporan Interaktif -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
    <div class="lg:col-span-2 bg-white rounded-3xl border border-espresso-200/80 shadow-xs overflow-hidden flex flex-col">
        <div class="px-6 py-4 border-b border-espresso-100 bg-espresso-50/50 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h3 class="font-serif font-bold text-lg text-espresso-900">Grafik Pendapatan &amp; Transaksi Harian</h3>
                <p class="text-xs text-stone-500 mt-0.5">Mengikuti filter tanggal &amp; kasir aktif</p>
            </div>
            <div class="flex items-center gap-3 text-[11px] font-bold">
                <span class="inline-flex items-center gap-1.5 text-espresso-800"><span class="w-3 h-0.5 bg-caramel-500 rounded-full inline-block"></span> Pendapatan (Rp)</span>
                <span class="inline-flex items-center gap-1.5 text-espresso-800"><span class="w-2.5 h-2.5 bg-espresso-800/35 rounded-xs inline-block"></span> Transaksi</span>
            </div>
        </div>
        <div class="p-6 flex-1">
            @if(count($chartDaily['labels']) > 0)
                <div class="relative h-72">
                    <canvas id="reportDailyChart"></canvas>
                </div>
            @else
                <p class="text-sm text-stone-400 text-center py-12">Tidak ada data transaksi pada periode ini.</p>
            @endif
        </div>
    </div>

    <div class="bg-white rounded-3xl border border-espresso-200/80 shadow-xs overflow-hidden flex flex-col">
        <div class="px-6 py-4 border-b border-espresso-100 bg-espresso-50/50">
            <h3 class="font-serif font-bold text-lg text-espresso-900">Distribusi Pembayaran</h3>
            <p class="text-xs text-stone-500 mt-0.5">Perbandingan Cash vs QRIS</p>
        </div>
        @php $rPayTotal = array_sum($chartPayments['totals']); @endphp
        <div class="p-6 flex-1 flex flex-col justify-between gap-4">
            <div class="relative h-48">
                <canvas id="reportPaymentChart"></canvas>
                <div class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Transaksi</span>
                    <span class="text-2xl font-extrabold text-espresso-900 tabular-nums">{{ $totalTransactions }}</span>
                </div>
            </div>
            <div class="space-y-2 text-xs">
                @foreach([['idx' => 0, 'label' => 'Tunai (Cash)', 'color' => 'bg-espresso-800'], ['idx' => 1, 'label' => 'QRIS', 'color' => 'bg-caramel-500']] as $p)
                    @php
                        $val = $chartPayments['totals'][$p['idx']];
                        $cnt = $chartPayments['counts'][$p['idx']];
                        $pct = $rPayTotal > 0 ? round(($val / $rPayTotal) * 100) : 0;
                    @endphp
                    <div class="flex items-center justify-between px-3 py-2 rounded-xl bg-espresso-50/70 border border-espresso-100">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full {{ $p['color'] }}"></span>
                            <span class="font-semibold text-espresso-900">{{ $p['label'] }}</span>
                            <span class="text-stone-400">({{ $cnt }})</span>
                        </div>
                        <div class="text-right">
                            <span class="font-extrabold text-espresso-900 tabular-nums">Rp {{ number_format($val, 0, ',', '.') }}</span>
                            <span class="ml-1 text-[10px] font-bold text-caramel-600">{{ $pct }}%</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    <div class="bg-white rounded-3xl border border-espresso-200/80 shadow-xs overflow-hidden flex flex-col">
        <div class="px-6 py-4 border-b border-espresso-100 bg-espresso-50/50 flex items-center justify-between gap-2">
            <div>
                <h3 class="font-serif font-bold text-lg text-espresso-900">Top 10 Menu Terlaris</h3>
                <p class="text-xs text-stone-500 mt-0.5">Ubah tampilan jumlah atau omzet</p>
            </div>
            <div class="inline-flex rounded-xl bg-espresso-100/80 p-1 text-xs font-bold">
                <button type="button" data-rtop="qty" onclick="setReportTopMode('qty')"
                        class="report-top-btn px-3 py-1 rounded-lg transition bg-caramel-500 text-espresso-950 shadow-xs">Qty</button>
                <button type="button" data-rtop="sales" onclick="setReportTopMode('sales')"
                        class="report-top-btn px-3 py-1 rounded-lg transition text-espresso-700 hover:text-espresso-950">Omzet</button>
            </div>
        </div>
        <div class="p-6 flex-1">
            @if(count($chartTopMenus['labels']) > 0)
                <div class="relative h-72">
                    <canvas id="reportTopMenusChart"></canvas>
                </div>
            @else
                <p class="text-sm text-stone-400 text-center py-12">Belum ada data penjualan menu.</p>
            @endif
        </div>
    </div>

    <div class="bg-white rounded-3xl border border-espresso-200/80 shadow-xs overflow-hidden flex flex-col">
        <div class="px-6 py-4 border-b border-espresso-100 bg-espresso-50/50 flex items-center justify-between gap-2">
            <div>
                <h3 class="font-serif font-bold text-lg text-espresso-900">Performa per Kasir</h3>
                <p class="text-xs text-stone-500 mt-0.5">Kontribusi selama periode laporan</p>
            </div>
            <div class="inline-flex rounded-xl bg-espresso-100/80 p-1 text-xs font-bold">
                <button type="button" data-rcash="revenue" onclick="setReportCashierMode('revenue')"
                        class="report-cash-btn px-3 py-1 rounded-lg transition bg-espresso-900 text-caramel-300 shadow-xs">Omzet</button>
                <button type="button" data-rcash="counts" onclick="setReportCashierMode('counts')"
                        class="report-cash-btn px-3 py-1 rounded-lg transition text-espresso-700 hover:text-espresso-950">Transaksi</button>
            </div>
        </div>
        <div class="p-6 flex-1">
            @if(count($chartCashiers['labels']) > 0)
                <div class="relative h-72">
                    <canvas id="reportCashierChart"></canvas>
                </div>
            @else
                <p class="text-sm text-stone-400 text-center py-12">Belum ada transaksi kasir pada periode ini.</p>
            @endif
        </div>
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

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (!window.Chart) return;

    const dailyData = @json($chartDaily);
    const payData = @json($chartPayments);
    const topData = @json($chartTopMenus);
    const cashierData = @json($chartCashiers);

    // 1. Combo Chart Harian (Dual Y-Axis)
    const dailyCanvas = document.getElementById('reportDailyChart');
    if (dailyCanvas && dailyData.labels.length > 0) {
        const ctx = dailyCanvas.getContext('2d');
        const grad = ctx.createLinearGradient(0, 0, 0, 290);
        grad.addColorStop(0, 'rgba(217, 155, 38, 0.36)');
        grad.addColorStop(1, 'rgba(217, 155, 38, 0.02)');

        new Chart(ctx, {
            data: {
                labels: dailyData.labels,
                datasets: [
                    {
                        type: 'bar',
                        label: 'Jumlah Transaksi',
                        data: dailyData.counts,
                        yAxisID: 'yCount',
                        backgroundColor: 'rgba(62, 35, 24, 0.25)',
                        hoverBackgroundColor: 'rgba(62, 35, 24, 0.5)',
                        borderRadius: 6,
                        maxBarThickness: 28,
                        order: 2,
                    },
                    {
                        type: 'line',
                        label: 'Pendapatan',
                        data: dailyData.revenue,
                        yAxisID: 'yRev',
                        borderColor: '#D99B26',
                        backgroundColor: grad,
                        borderWidth: 3,
                        fill: true,
                        tension: 0.35,
                        pointRadius: dailyData.labels.length > 35 ? 2 : 3.5,
                        pointHoverRadius: 6,
                        pointBackgroundColor: '#FFFFFF',
                        pointBorderColor: '#D99B26',
                        pointBorderWidth: 2,
                        order: 1,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            title: (items) => dailyData.fullDates[items[0].dataIndex] || items[0].label,
                            label: (c) => c.dataset.yAxisID === 'yRev'
                                ? ' Pendapatan: ' + vcFormatRupiah(c.raw)
                                : ' Transaksi: ' + c.raw + ' trx'
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { font: { size: 11, weight: '600' }, maxRotation: 0, autoSkip: true, maxTicksLimit: 12 }
                    },
                    yRev: {
                        position: 'left',
                        beginAtZero: true,
                        border: { display: false },
                        grid: { color: '#F3EAE0' },
                        ticks: { font: { size: 11, weight: '600' }, callback: (v) => vcShortRupiah(v) }
                    },
                    yCount: {
                        position: 'right',
                        beginAtZero: true,
                        border: { display: false },
                        grid: { display: false },
                        ticks: { font: { size: 10, weight: '600' }, precision: 0, color: '#8D5B3C' }
                    }
                }
            }
        });
    }

    // 2. Doughnut Metode Pembayaran
    const paySum = payData.totals.reduce((a, b) => a + b, 0);
    new Chart(document.getElementById('reportPaymentChart'), {
        type: 'doughnut',
        data: {
            labels: paySum > 0 ? payData.labels : ['Belum ada transaksi'],
            datasets: [{
                data: paySum > 0 ? payData.totals : [1],
                backgroundColor: paySum > 0 ? ['#3E2318', '#D99B26'] : ['#EFE7DC'],
                hoverOffset: paySum > 0 ? 8 : 0,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '68%',
            plugins: {
                legend: { display: false },
                tooltip: {
                    enabled: paySum > 0,
                    callbacks: {
                        label: (c) => {
                            const v = payData.totals[c.dataIndex];
                            const cnt = payData.counts[c.dataIndex];
                            const pct = paySum > 0 ? Math.round((v / paySum) * 100) : 0;
                            return ' ' + c.label + ': ' + vcFormatRupiah(v) + ' (' + pct + '%, ' + cnt + ' trx)';
                        }
                    }
                }
            }
        }
    });

    // 3. Top 10 Menu Horizontal Bar
    const topCanvas = document.getElementById('reportTopMenusChart');
    if (topCanvas && topData.labels.length > 0) {
        let topMode = 'qty';
        const shorten = (s) => s.length > 22 ? s.slice(0, 21) + '…' : s;
        const colors = ['#D99B26', '#EBB740', '#B87D14', '#8D5B3C', '#5C3317', '#6E4326', '#3E2318', '#4F2F1D', '#7A5035', '#9C7355'];

        const topChart = new Chart(topCanvas, {
            type: 'bar',
            data: {
                labels: topData.labels.map(shorten),
                datasets: [{
                    label: 'Qty Terjual',
                    data: topData.qty,
                    backgroundColor: topData.labels.map((_, i) => colors[i % colors.length]),
                    borderRadius: 7,
                    borderSkipped: false,
                    maxBarThickness: 22,
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            title: (items) => topData.labels[items[0].dataIndex],
                            label: (c) => {
                                const i = c.dataIndex;
                                return topMode === 'qty'
                                    ? ' ' + topData.qty[i] + ' terjual (' + vcFormatRupiah(topData.sales[i]) + ')'
                                    : ' ' + vcFormatRupiah(topData.sales[i]) + ' (' + topData.qty[i] + ' terjual)';
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        border: { display: false },
                        grid: { color: '#F3EAE0' },
                        ticks: {
                            font: { size: 10, weight: '600' },
                            callback: (v) => topMode === 'sales' ? vcShortRupiah(v) : (Number.isInteger(v) ? v : '')
                        }
                    },
                    y: { grid: { display: false }, ticks: { font: { size: 11, weight: '600' } } }
                }
            }
        });

        window.setReportTopMode = function (mode) {
            topMode = mode;
            document.querySelectorAll('.report-top-btn').forEach(btn => {
                const active = btn.dataset.rtop === mode;
                btn.className = 'report-top-btn px-3 py-1 rounded-lg transition ' + (active ? 'bg-caramel-500 text-espresso-950 shadow-xs' : 'text-espresso-700 hover:text-espresso-950');
            });
            topChart.data.datasets[0].data = mode === 'qty' ? topData.qty : topData.sales;
            topChart.data.datasets[0].label = mode === 'qty' ? 'Qty Terjual' : 'Omzet';
            topChart.update();
        };
    }

    // 4. Performa Kasir Bar Chart
    const cashCanvas = document.getElementById('reportCashierChart');
    if (cashCanvas && cashierData.labels.length > 0) {
        let cashMode = 'revenue';
        const cChart = new Chart(cashCanvas, {
            type: 'bar',
            data: {
                labels: cashierData.labels,
                datasets: [{
                    label: 'Omzet',
                    data: cashierData.revenue,
                    backgroundColor: ['#3E2318', '#D99B26', '#8D5B3C', '#EBB740', '#5C3317'],
                    borderRadius: 12,
                    borderSkipped: false,
                    maxBarThickness: 56,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: (c) => {
                                const i = c.dataIndex;
                                return cashMode === 'revenue'
                                    ? ' Omzet: ' + vcFormatRupiah(cashierData.revenue[i]) + ' (' + cashierData.counts[i] + ' trx)'
                                    : ' Transaksi: ' + cashierData.counts[i] + ' (' + vcFormatRupiah(cashierData.revenue[i]) + ')';
                            }
                        }
                    }
                },
                scales: {
                    x: { grid: { display: false }, ticks: { font: { size: 12, weight: '600' } } },
                    y: {
                        beginAtZero: true,
                        border: { display: false },
                        grid: { color: '#F3EAE0' },
                        ticks: {
                            font: { size: 11, weight: '600' },
                            callback: (v) => cashMode === 'revenue' ? vcShortRupiah(v) : (Number.isInteger(v) ? v : '')
                        }
                    }
                }
            }
        });

        window.setReportCashierMode = function (mode) {
            cashMode = mode;
            document.querySelectorAll('.report-cash-btn').forEach(btn => {
                const active = btn.dataset.rcash === mode;
                btn.className = 'report-cash-btn px-3 py-1 rounded-lg transition ' + (active ? 'bg-espresso-900 text-caramel-300 shadow-xs' : 'text-espresso-700 hover:text-espresso-950');
            });
            cChart.data.datasets[0].data = mode === 'revenue' ? cashierData.revenue : cashierData.counts;
            cChart.data.datasets[0].label = mode === 'revenue' ? 'Omzet' : 'Transaksi';
            cChart.update();
        };
    }
});
</script>
@endpush
