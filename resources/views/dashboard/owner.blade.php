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

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
    <!-- Tren Penjualan Interaktif -->
    <div class="lg:col-span-2 bg-white rounded-3xl border border-espresso-200/80 shadow-xs overflow-hidden flex flex-col">
        <div class="px-6 py-4 border-b border-espresso-100 bg-espresso-50/50 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h3 class="font-serif font-bold text-lg text-espresso-900">Tren Penjualan</h3>
                <p id="ownerTrendSubtitle" class="text-xs text-stone-500 mt-0.5">Total 7 hari terakhir: <span class="font-bold text-espresso-900 tabular-nums">-</span></p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <div class="inline-flex rounded-xl bg-espresso-100/80 p-1 text-xs font-bold">
                    <button type="button" data-range="7" onclick="setOwnerTrendRange(7)"
                            class="owner-range-btn px-3 py-1 rounded-lg transition bg-espresso-900 text-caramel-300 shadow-xs">7 Hari</button>
                    <button type="button" data-range="30" onclick="setOwnerTrendRange(30)"
                            class="owner-range-btn px-3 py-1 rounded-lg transition text-espresso-700 hover:text-espresso-950">30 Hari</button>
                </div>
                <div class="inline-flex rounded-xl bg-espresso-100/80 p-1 text-xs font-bold">
                    <button type="button" data-metric="revenue" onclick="setOwnerTrendMetric('revenue')"
                            class="owner-metric-btn px-3 py-1 rounded-lg transition bg-caramel-500 text-espresso-950 shadow-xs">Omzet</button>
                    <button type="button" data-metric="counts" onclick="setOwnerTrendMetric('counts')"
                            class="owner-metric-btn px-3 py-1 rounded-lg transition text-espresso-700 hover:text-espresso-950">Transaksi</button>
                </div>
            </div>
        </div>
        <div class="p-6 flex-1">
            <div class="relative h-64 sm:h-72">
                <canvas id="ownerSalesTrendChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Metode Pembayaran Bulan Ini -->
    <div class="bg-white rounded-3xl border border-espresso-200/80 shadow-xs overflow-hidden flex flex-col">
        <div class="px-6 py-4 border-b border-espresso-100 bg-espresso-50/50">
            <h3 class="font-serif font-bold text-lg text-espresso-900">Metode Pembayaran</h3>
            <p class="text-xs text-stone-500 mt-0.5">Periode {{ now()->translatedFormat('F Y') }}</p>
        </div>
        @php
            $payTotal = array_sum($paymentChart['totals']);
            $payTrxTotal = array_sum($paymentChart['counts']);
        @endphp
        <div class="p-6 flex-1 flex flex-col justify-between gap-4">
            <div class="relative h-48">
                <canvas id="ownerPaymentChart"></canvas>
                <div class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center text-center">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Total Trx</span>
                    <span class="text-2xl font-extrabold text-espresso-900 tabular-nums">{{ $payTrxTotal }}</span>
                </div>
            </div>
            <div class="space-y-2.5 text-xs">
                @foreach([['idx' => 0, 'label' => 'Tunai (Cash)', 'color' => 'bg-espresso-800'], ['idx' => 1, 'label' => 'QRIS', 'color' => 'bg-caramel-500']] as $p)
                    @php
                        $val = $paymentChart['totals'][$p['idx']];
                        $cnt = $paymentChart['counts'][$p['idx']];
                        $pct = $payTotal > 0 ? round(($val / $payTotal) * 100) : 0;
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

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
    <!-- Penjualan per Kategori -->
    <div class="bg-white rounded-3xl border border-espresso-200/80 shadow-xs overflow-hidden flex flex-col">
        <div class="px-6 py-4 border-b border-espresso-100 bg-espresso-50/50 flex items-center justify-between">
            <div>
                <h3 class="font-serif font-bold text-lg text-espresso-900">Per Kategori</h3>
                <p class="text-xs text-stone-500 mt-0.5">Omzet bulan ini</p>
            </div>
        </div>
        <div class="p-6 flex-1 flex flex-col justify-center">
            @if(count($categoryChart['labels']) > 0)
                <div class="relative h-52">
                    <canvas id="ownerCategoryChart"></canvas>
                </div>
            @else
                <p class="text-sm text-stone-400 text-center py-10">Belum ada penjualan kategori bulan ini.</p>
            @endif
        </div>
    </div>

    <!-- Status Stok Menu -->
    <div class="bg-white rounded-3xl border border-espresso-200/80 shadow-xs overflow-hidden flex flex-col">
        <div class="px-6 py-4 border-b border-espresso-100 bg-espresso-50/50 flex items-center justify-between">
            <div>
                <h3 class="font-serif font-bold text-lg text-espresso-900">Status Stok Menu</h3>
                <p class="text-xs text-stone-500 mt-0.5">Klik menu untuk restok</p>
            </div>
            <a href="{{ route('owner.menus.index') }}" class="text-xs font-bold text-caramel-600 hover:underline">Kelola &rarr;</a>
        </div>
        <div class="p-6 flex-1 flex flex-col justify-between gap-3">
            <div class="relative h-44">
                <canvas id="ownerStockChart"></canvas>
                <div class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Menu</span>
                    <span class="text-2xl font-extrabold text-espresso-900 tabular-nums">{{ $totalMenus }}</span>
                </div>
            </div>
            <div class="grid grid-cols-3 gap-2 text-center text-[11px]">
                <div class="rounded-xl bg-emerald-50 border border-emerald-100 py-1.5 px-2">
                    <p class="font-extrabold text-emerald-700 text-sm tabular-nums">{{ $stockHealth['safe'] }}</p>
                    <p class="text-emerald-700/80 font-semibold">Aman</p>
                </div>
                <div class="rounded-xl bg-amber-50 border border-amber-100 py-1.5 px-2">
                    <p class="font-extrabold text-amber-700 text-sm tabular-nums">{{ $stockHealth['low'] }}</p>
                    <p class="text-amber-700/80 font-semibold">Menipis</p>
                </div>
                <div class="rounded-xl bg-red-50 border border-red-100 py-1.5 px-2">
                    <p class="font-extrabold text-red-700 text-sm tabular-nums">{{ $stockHealth['empty'] }}</p>
                    <p class="text-red-700/80 font-semibold">Habis</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Top 5 Menu Chart -->
    <div class="bg-white rounded-3xl border border-espresso-200/80 shadow-xs overflow-hidden flex flex-col">
        <div class="px-6 py-4 border-b border-espresso-100 bg-espresso-50/50 flex items-center justify-between gap-2">
            <div>
                <h3 class="font-serif font-bold text-lg text-espresso-900">Top 5 Menu</h3>
                <p class="text-xs text-stone-500 mt-0.5">Perbandingan performa</p>
            </div>
            <div class="inline-flex rounded-xl bg-espresso-100/80 p-1 text-[11px] font-bold">
                <button type="button" data-top="qty" onclick="setOwnerTopMode('qty')"
                        class="owner-top-btn px-2.5 py-1 rounded-lg transition bg-caramel-500 text-espresso-950 shadow-xs">Qty</button>
                <button type="button" data-top="sales" onclick="setOwnerTopMode('sales')"
                        class="owner-top-btn px-2.5 py-1 rounded-lg transition text-espresso-700 hover:text-espresso-950">Omzet</button>
            </div>
        </div>
        <div class="p-6 flex-1 flex flex-col justify-center">
            @if(count($topMenusChart['labels']) > 0)
                <div class="relative h-56">
                    <canvas id="ownerTopMenusChart"></canvas>
                </div>
            @else
                <p class="text-sm text-stone-400 text-center py-10">Belum ada data menu terjual.</p>
            @endif
        </div>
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

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (!window.Chart) return;

    const trendData = @json($salesTrend);
    const paymentData = @json($paymentChart);
    const categoryData = @json($categoryChart);
    const stockData = @json($stockHealth);
    const topMenusData = @json($topMenusChart);

    let currentRange = 7;
    let currentMetric = 'revenue';

    const trendCtx = document.getElementById('ownerSalesTrendChart').getContext('2d');
    const caramelGrad = trendCtx.createLinearGradient(0, 0, 0, 280);
    caramelGrad.addColorStop(0, 'rgba(217, 155, 38, 0.38)');
    caramelGrad.addColorStop(1, 'rgba(217, 155, 38, 0.02)');

    const espressoGrad = trendCtx.createLinearGradient(0, 0, 0, 280);
    espressoGrad.addColorStop(0, 'rgba(62, 35, 24, 0.30)');
    espressoGrad.addColorStop(1, 'rgba(62, 35, 24, 0.02)');

    function sliceTrend() {
        const start = Math.max(0, trendData.labels.length - currentRange);
        return {
            labels: trendData.labels.slice(start),
            fullDates: trendData.fullDates.slice(start),
            revenue: trendData.revenue.slice(start),
            counts: trendData.counts.slice(start),
        };
    }

    function updateSubtitle(sliced) {
        const el = document.getElementById('ownerTrendSubtitle');
        if (currentMetric === 'revenue') {
            const total = sliced.revenue.reduce((a, b) => a + b, 0);
            el.innerHTML = 'Total ' + currentRange + ' hari terakhir: <span class="font-bold text-espresso-900 tabular-nums">' + vcFormatRupiah(total) + '</span>';
        } else {
            const total = sliced.counts.reduce((a, b) => a + b, 0);
            el.innerHTML = 'Total ' + currentRange + ' hari terakhir: <span class="font-bold text-espresso-900 tabular-nums">' + total + ' transaksi</span>';
        }
    }

    const initial = sliceTrend();
    updateSubtitle(initial);

    const trendChart = new Chart(trendCtx, {
        type: 'line',
        data: {
            labels: initial.labels,
            datasets: [{
                label: 'Pendapatan',
                data: initial.revenue,
                borderColor: '#D99B26',
                backgroundColor: caramelGrad,
                borderWidth: 3,
                fill: true,
                tension: 0.38,
                pointRadius: 4,
                pointHoverRadius: 7,
                pointBackgroundColor: '#FFFFFF',
                pointBorderColor: '#D99B26',
                pointBorderWidth: 2.5,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        title: (items) => sliceTrend().fullDates[items[0].dataIndex] || items[0].label,
                        label: (ctx) => {
                            const s = sliceTrend();
                            const idx = ctx.dataIndex;
                            return currentMetric === 'revenue'
                                ? ' Omzet: ' + vcFormatRupiah(s.revenue[idx]) + ' (' + s.counts[idx] + ' trx)'
                                : ' Transaksi: ' + s.counts[idx] + ' (' + vcFormatRupiah(s.revenue[idx]) + ')';
                        }
                    }
                }
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { font: { size: 11, weight: '600' }, maxRotation: 0, autoSkip: true, maxTicksLimit: 10 }
                },
                y: {
                    beginAtZero: true,
                    border: { display: false },
                    grid: { color: '#F3EAE0' },
                    ticks: {
                        font: { size: 11, weight: '600' },
                        callback: (val) => currentMetric === 'revenue' ? vcShortRupiah(val) : (Number.isInteger(val) ? val : '')
                    }
                }
            }
        }
    });

    function renderOwnerTrend() {
        const sliced = sliceTrend();
        trendChart.data.labels = sliced.labels;
        const ds = trendChart.data.datasets[0];
        if (currentMetric === 'revenue') {
            ds.label = 'Pendapatan';
            ds.data = sliced.revenue;
            ds.borderColor = '#D99B26';
            ds.backgroundColor = caramelGrad;
            ds.pointBorderColor = '#D99B26';
        } else {
            ds.label = 'Jumlah Transaksi';
            ds.data = sliced.counts;
            ds.borderColor = '#3E2318';
            ds.backgroundColor = espressoGrad;
            ds.pointBorderColor = '#3E2318';
        }
        ds.pointRadius = currentRange === 30 ? 2.5 : 4;
        updateSubtitle(sliced);
        trendChart.update();
    }

    window.setOwnerTrendRange = function (range) {
        currentRange = range;
        document.querySelectorAll('.owner-range-btn').forEach(btn => {
            const active = Number(btn.dataset.range) === range;
            btn.className = 'owner-range-btn px-3 py-1 rounded-lg transition ' + (active ? 'bg-espresso-900 text-caramel-300 shadow-xs' : 'text-espresso-700 hover:text-espresso-950');
        });
        renderOwnerTrend();
    };

    window.setOwnerTrendMetric = function (metric) {
        currentMetric = metric;
        document.querySelectorAll('.owner-metric-btn').forEach(btn => {
            const active = btn.dataset.metric === metric;
            btn.className = 'owner-metric-btn px-3 py-1 rounded-lg transition ' + (active ? 'bg-caramel-500 text-espresso-950 shadow-xs' : 'text-espresso-700 hover:text-espresso-950');
        });
        renderOwnerTrend();
    };

    // Metode Pembayaran Doughnut
    const payTotal = paymentData.totals.reduce((a, b) => a + b, 0);
    new Chart(document.getElementById('ownerPaymentChart'), {
        type: 'doughnut',
        data: {
            labels: payTotal > 0 ? paymentData.labels : ['Belum ada transaksi'],
            datasets: [{
                data: payTotal > 0 ? paymentData.totals : [1],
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
                            const val = paymentData.totals[ctx.dataIndex];
                            const cnt = paymentData.counts[ctx.dataIndex];
                            const pct = payTotal > 0 ? Math.round((val / payTotal) * 100) : 0;
                            return ' ' + ctx.label + ': ' + vcFormatRupiah(val) + ' (' + pct + '%, ' + cnt + ' trx)';
                        }
                    }
                }
            }
        }
    });

    // Penjualan per Kategori
    if (document.getElementById('ownerCategoryChart') && categoryData.labels.length > 0) {
        const catColors = ['#5C3317', '#D99B26', '#8D5B3C', '#EBB740', '#26140D'];
        const catTotal = categoryData.sales.reduce((a, b) => a + b, 0);
        new Chart(document.getElementById('ownerCategoryChart'), {
            type: 'doughnut',
            data: {
                labels: categoryData.labels,
                datasets: [{
                    data: categoryData.sales,
                    backgroundColor: categoryData.labels.map((_, i) => catColors[i % catColors.length]),
                    hoverOffset: 8,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '58%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { usePointStyle: true, pointStyle: 'circle', padding: 14, font: { size: 12, weight: '600' } }
                    },
                    tooltip: {
                        callbacks: {
                            label: (ctx) => {
                                const val = categoryData.sales[ctx.dataIndex];
                                const qty = categoryData.qty[ctx.dataIndex];
                                const pct = catTotal > 0 ? Math.round((val / catTotal) * 100) : 0;
                                return ' ' + ctx.label + ': ' + vcFormatRupiah(val) + ' (' + qty + ' item, ' + pct + '%)';
                            }
                        }
                    }
                }
            }
        });
    }

    // Status Stok Menu
    const stockArr = [stockData.safe, stockData.low, stockData.empty];
    const stockSum = stockArr.reduce((a, b) => a + b, 0);
    new Chart(document.getElementById('ownerStockChart'), {
        type: 'doughnut',
        data: {
            labels: ['Aman (>5)', 'Menipis (1-5)', 'Habis (0)'],
            datasets: [{
                data: stockSum > 0 ? stockArr : [1],
                backgroundColor: stockSum > 0 ? ['#10B981', '#F59E0B', '#EF4444'] : ['#EFE7DC'],
                hoverOffset: 8,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '68%',
            plugins: {
                legend: { display: false },
                tooltip: {
                    enabled: stockSum > 0,
                    callbacks: {
                        label: (ctx) => {
                            const v = stockArr[ctx.dataIndex];
                            const pct = stockSum > 0 ? Math.round((v / stockSum) * 100) : 0;
                            return ' ' + ctx.label + ': ' + v + ' menu (' + pct + '%)';
                        }
                    }
                }
            }
        }
    });

    // Top 5 Menu Chart
    const topCanvas = document.getElementById('ownerTopMenusChart');
    if (topCanvas && topMenusData.labels.length > 0) {
        const truncateLabel = (str) => str.length > 18 ? str.slice(0, 17) + '…' : str;
        const barPalette = ['#D99B26', '#EBB740', '#8D5B3C', '#5C3317', '#3E2318'];
        let topMode = 'qty';

        const topChart = new Chart(topCanvas, {
            type: 'bar',
            data: {
                labels: topMenusData.labels.map(truncateLabel),
                datasets: [{
                    label: 'Qty Terjual',
                    data: topMenusData.qty,
                    backgroundColor: topMenusData.labels.map((_, i) => barPalette[i % barPalette.length]),
                    borderRadius: 8,
                    borderSkipped: false,
                    maxBarThickness: 26,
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
                            title: (items) => topMenusData.labels[items[0].dataIndex],
                            label: (ctx) => {
                                const i = ctx.dataIndex;
                                return topMode === 'qty'
                                    ? ' ' + topMenusData.qty[i] + ' terjual (' + vcFormatRupiah(topMenusData.sales[i]) + ')'
                                    : ' ' + vcFormatRupiah(topMenusData.sales[i]) + ' (' + topMenusData.qty[i] + ' terjual)';
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        grid: { color: '#F3EAE0' },
                        border: { display: false },
                        ticks: {
                            font: { size: 10, weight: '600' },
                            callback: (val) => topMode === 'sales' ? vcShortRupiah(val) : (Number.isInteger(val) ? val : '')
                        }
                    },
                    y: {
                        grid: { display: false },
                        ticks: { font: { size: 11, weight: '600' } }
                    }
                }
            }
        });

        window.setOwnerTopMode = function (mode) {
            topMode = mode;
            document.querySelectorAll('.owner-top-btn').forEach(btn => {
                const active = btn.dataset.top === mode;
                btn.className = 'owner-top-btn px-2.5 py-1 rounded-lg transition ' + (active ? 'bg-caramel-500 text-espresso-950 shadow-xs' : 'text-espresso-700 hover:text-espresso-950');
            });
            topChart.data.datasets[0].data = mode === 'qty' ? topMenusData.qty : topMenusData.sales;
            topChart.data.datasets[0].label = mode === 'qty' ? 'Qty Terjual' : 'Omzet';
            topChart.update();
        };
    }
});
</script>
@endpush
