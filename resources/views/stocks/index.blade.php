@extends('layouts.app')

@section('title', 'Stok Menu - VeroniCafè POS')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
    <div>
        <h2 class="font-serif text-2xl sm:text-3xl font-bold text-espresso-900">Kelola Stok Menu</h2>
        <p class="text-sm text-stone-500">Kasir hanya dapat menambah atau mengurangi jumlah stok menu</p>
    </div>
    <a href="{{ route('pos.index') }}"
       class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-espresso-900 hover:bg-espresso-800 text-caramel-300 text-sm font-bold transition">
        Kembali ke POS
    </a>
</div>

<!-- Ringkasan Visual Stok Interaktif -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
    <div class="bg-white rounded-3xl border border-espresso-200/80 shadow-xs overflow-hidden flex flex-col">
        <div class="px-6 py-4 border-b border-espresso-100 bg-espresso-50/50">
            <h3 class="font-serif font-bold text-lg text-espresso-900">Status Stok Menu</h3>
            <p class="text-xs text-stone-500 mt-0.5">Klik grafik untuk filter otomatis</p>
        </div>
        <div class="p-6 flex-1 flex flex-col justify-between gap-4">
            <div class="relative h-44">
                <canvas id="stockStatusChart" class="cursor-pointer"></canvas>
                <div class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Total</span>
                    <span class="text-2xl font-extrabold text-espresso-900 tabular-nums">{{ $stockStats['total'] }}</span>
                </div>
            </div>
            <div class="grid grid-cols-3 gap-2 text-center text-[11px]">
                <a href="{{ route('stocks.index') }}" class="rounded-xl bg-emerald-50 hover:bg-emerald-100 border border-emerald-200/70 py-2 px-1 transition">
                    <p class="font-extrabold text-emerald-700 text-sm tabular-nums">{{ $stockStats['safe'] }}</p>
                    <p class="text-emerald-700/80 font-semibold">Aman</p>
                </a>
                <a href="{{ route('stocks.index', ['status' => 'low']) }}" class="rounded-xl bg-amber-50 hover:bg-amber-100 border border-amber-200/70 py-2 px-1 transition">
                    <p class="font-extrabold text-amber-700 text-sm tabular-nums">{{ $stockStats['low'] }}</p>
                    <p class="text-amber-700/80 font-semibold">Menipis</p>
                </a>
                <a href="{{ route('stocks.index', ['status' => 'empty']) }}" class="rounded-xl bg-red-50 hover:bg-red-100 border border-red-200/70 py-2 px-1 transition">
                    <p class="font-extrabold text-red-700 text-sm tabular-nums">{{ $stockStats['empty'] }}</p>
                    <p class="text-red-700/80 font-semibold">Habis</p>
                </a>
            </div>
        </div>
    </div>

    <div class="lg:col-span-2 bg-white rounded-3xl border border-espresso-200/80 shadow-xs overflow-hidden flex flex-col">
        <div class="px-6 py-4 border-b border-espresso-100 bg-espresso-50/50 flex items-center justify-between">
            <div>
                <h3 class="font-serif font-bold text-lg text-espresso-900">8 Menu dengan Stok Terendah</h3>
                <p class="text-xs text-stone-500 mt-0.5">Klik batang grafik untuk mencari menu tersebut</p>
            </div>
            <div class="hidden sm:flex items-center gap-3 text-[11px] font-bold">
                <span class="inline-flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-full bg-red-500"></span>Habis</span>
                <span class="inline-flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>1–5</span>
                <span class="inline-flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>&gt;5</span>
            </div>
        </div>
        <div class="p-6 flex-1">
            <div class="relative h-60">
                <canvas id="lowestStockBarChart" class="cursor-pointer"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Filter -->
<form method="GET" action="{{ route('stocks.index') }}" class="bg-white rounded-2xl border border-espresso-200/80 p-4 mb-6 flex flex-col sm:flex-row gap-3 shadow-xs">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama menu..."
           class="flex-1 px-3.5 py-2 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-caramel-500">
    <select name="category_id" class="px-3.5 py-2 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-caramel-500">
        <option value="">Semua Kategori</option>
        @foreach($categories as $cat)
            <option value="{{ $cat->id }}" @selected(request('category_id') == $cat->id)>{{ $cat->name }}</option>
        @endforeach
    </select>
    <select name="status" class="px-3.5 py-2 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-caramel-500">
        <option value="">Semua Status Stok</option>
        <option value="empty" @selected(request('status') === 'empty')>Stok Habis (0)</option>
        <option value="low" @selected(request('status') === 'low')>Stok Menipis (1-5)</option>
    </select>
    <button type="submit" class="px-4 py-2 rounded-xl bg-caramel-500 hover:bg-caramel-600 text-espresso-950 text-sm font-bold transition">Filter</button>
    @if(request()->hasAny(['search', 'category_id', 'status']))
        <a href="{{ route('stocks.index') }}" class="px-4 py-2 rounded-xl border border-stone-300 text-sm font-semibold text-stone-600 text-center hover:bg-stone-50 transition">Reset</a>
    @endif
</form>

<!-- Tabel Stok Menu -->
<div class="bg-white rounded-2xl border border-espresso-200/80 shadow-xs overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-espresso-50/70 text-espresso-700 text-xs uppercase tracking-wider">
                <tr>
                    <th class="px-6 py-3">Foto</th>
                    <th class="px-6 py-3">Menu</th>
                    <th class="px-6 py-3">Kategori</th>
                    <th class="px-6 py-3 text-right">Harga</th>
                    <th class="px-6 py-3 text-center">Stok Saat Ini</th>
                    <th class="px-6 py-3 text-right">Ubah Stok</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-espresso-100">
                @forelse($menus as $menu)
                    @php $isOutOfStock = (int) $menu->stock <= 0; @endphp
                    <tr class="transition {{ $isOutOfStock ? 'bg-stone-100/85 text-stone-400' : 'hover:bg-espresso-50/40' }}">
                        <td class="px-6 py-3.5">
                            @if($menu->image_url)
                                <img src="{{ $menu->image_url }}" alt="{{ $menu->name }}" class="w-12 h-12 rounded-xl object-cover border border-stone-200 {{ $isOutOfStock ? 'grayscale opacity-60' : '' }}">
                            @else
                                <div class="w-12 h-12 rounded-xl bg-stone-100 border border-stone-200 flex items-center justify-center text-stone-400 text-xs">No Img</div>
                            @endif
                        </td>
                        <td class="px-6 py-3.5">
                            <p class="font-semibold {{ $isOutOfStock ? 'text-stone-500' : 'text-espresso-900' }}">{{ $menu->name }}</p>
                            @if(! $menu->is_available)
                                <span class="inline-block mt-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-stone-200 text-stone-600">Nonaktif oleh Owner</span>
                            @endif
                        </td>
                        <td class="px-6 py-3.5 text-stone-600">{{ $menu->category->name ?? '-' }}</td>
                        <td class="px-6 py-3.5 text-right font-semibold text-stone-600 tabular-nums">Rp {{ number_format($menu->price, 0, ',', '.') }}</td>
                        <td class="px-6 py-3.5 text-center">
                            @if($isOutOfStock)
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700">Habis (0)</span>
                            @elseif($menu->stock <= 5)
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800">Sisa {{ $menu->stock }}</span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">{{ $menu->stock }}</span>
                            @endif
                        </td>
                        <td class="px-6 py-3.5 text-right whitespace-nowrap space-x-1.5">
                            <button type="button" onclick='openAdjustModal(@json($menu), "add")'
                                    class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition">
                                + Tambah
                            </button>
                            <button type="button" onclick='openAdjustModal(@json($menu), "subtract")'
                                    @if($isOutOfStock) disabled @endif
                                    class="px-3 py-1.5 rounded-lg bg-red-600 hover:bg-red-700 disabled:bg-stone-300 disabled:cursor-not-allowed text-white text-xs font-bold transition">
                                - Kurangi
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-stone-400">Tidak ada menu ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah / Kurangi Stok -->
<div id="adjustStockModal" onclick="if (event.target === this) closeAdjustModal()"
     class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-sm w-full p-6 shadow-xl">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 id="adjustModalTitle" class="font-bold text-lg text-espresso-900">Tambah Stok</h3>
                <p id="adjustMenuName" class="text-xs text-stone-500 mt-0.5">-</p>
            </div>
            <button type="button" onclick="closeAdjustModal()" class="text-stone-400 hover:text-stone-600 text-xl">&times;</button>
        </div>

        <form id="adjustStockForm" method="POST" class="space-y-4">
            @csrf
            <input id="adjustActionInput" type="hidden" name="action" value="add">

            <div class="rounded-xl bg-espresso-50 border border-espresso-200 px-4 py-2.5 flex items-center justify-between text-sm">
                <span class="text-stone-600 font-medium">Stok Saat Ini</span>
                <span id="adjustCurrentStock" class="font-extrabold text-espresso-900">0</span>
            </div>

            <div>
                <label id="adjustAmountLabel" class="block text-sm font-semibold text-stone-700 mb-1">Jumlah Tambahan Stok</label>
                <input id="adjustAmountInput" type="number" name="amount" min="1" max="99999" required value="5"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm font-bold tabular-nums focus:outline-none focus:ring-2 focus:ring-caramel-500">
                <div class="flex gap-1.5 mt-2">
                    <button type="button" onclick="setAdjustAmount(1)" class="px-2.5 py-1 rounded-lg bg-stone-100 hover:bg-stone-200 text-xs font-bold text-stone-700">1</button>
                    <button type="button" onclick="setAdjustAmount(5)" class="px-2.5 py-1 rounded-lg bg-stone-100 hover:bg-stone-200 text-xs font-bold text-stone-700">5</button>
                    <button type="button" onclick="setAdjustAmount(10)" class="px-2.5 py-1 rounded-lg bg-stone-100 hover:bg-stone-200 text-xs font-bold text-stone-700">10</button>
                    <button type="button" onclick="setAdjustAmount(20)" class="px-2.5 py-1 rounded-lg bg-stone-100 hover:bg-stone-200 text-xs font-bold text-stone-700">20</button>
                </div>
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeAdjustModal()"
                        class="px-4 py-2 rounded-xl border border-stone-300 text-sm font-semibold text-stone-600">Batal</button>
                <button id="adjustSubmitBtn" type="submit"
                        class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold transition">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openAdjustModal(menu, action) {
        const currentStock = parseInt(menu.stock ?? 0, 10);
        const form = document.getElementById('adjustStockForm');
        const title = document.getElementById('adjustModalTitle');
        const label = document.getElementById('adjustAmountLabel');
        const submitBtn = document.getElementById('adjustSubmitBtn');
        const amountInput = document.getElementById('adjustAmountInput');

        form.action = "{{ url('/stocks') }}/" + menu.id;
        document.getElementById('adjustActionInput').value = action;
        document.getElementById('adjustMenuName').textContent = menu.name;
        document.getElementById('adjustCurrentStock').textContent = currentStock;

        if (action === 'subtract') {
            title.textContent = 'Kurangi Stok';
            label.textContent = 'Jumlah Pengurangan Stok';
            amountInput.max = currentStock;
            amountInput.value = Math.min(1, currentStock);
            submitBtn.textContent = 'Kurangi Stok';
            submitBtn.className = 'px-4 py-2 rounded-xl bg-red-600 hover:bg-red-700 text-white text-sm font-bold transition';
        } else {
            title.textContent = 'Tambah Stok (Restok)';
            label.textContent = 'Jumlah Tambahan Stok';
            amountInput.max = 99999;
            amountInput.value = 10;
            submitBtn.textContent = 'Tambah Stok';
            submitBtn.className = 'px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold transition';
        }

        document.getElementById('adjustStockModal').classList.remove('hidden');
    }

    function setAdjustAmount(val) {
        const input = document.getElementById('adjustAmountInput');
        const max = parseInt(input.max, 10);
        input.value = !isNaN(max) ? Math.min(val, max) : val;
    }

    function closeAdjustModal() {
        document.getElementById('adjustStockModal').classList.add('hidden');
    }

    document.addEventListener('DOMContentLoaded', function () {
        if (!window.Chart) return;

        const stats = @json($stockStats);
        const lowest = @json($lowestStockChart);
        const baseUrl = "{{ route('stocks.index') }}";

        const vals = [stats.safe, stats.low, stats.empty];
        const sum = vals.reduce((a, b) => a + b, 0);
        const statusRoutes = [baseUrl, baseUrl + '?status=low', baseUrl + '?status=empty'];

        new Chart(document.getElementById('stockStatusChart'), {
            type: 'doughnut',
            data: {
                labels: ['Aman (>5)', 'Menipis (1-5)', 'Habis (0)'],
                datasets: [{
                    data: sum > 0 ? vals : [1],
                    backgroundColor: sum > 0 ? ['#10B981', '#F59E0B', '#EF4444'] : ['#EFE7DC'],
                    hoverOffset: 8,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '68%',
                onClick: (_, elements) => {
                    if (elements.length > 0 && sum > 0) {
                        window.location.href = statusRoutes[elements[0].index];
                    }
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        enabled: sum > 0,
                        callbacks: {
                            label: (c) => {
                                const v = vals[c.dataIndex];
                                const pct = sum > 0 ? Math.round((v / sum) * 100) : 0;
                                return ' ' + c.label + ': ' + v + ' menu (' + pct + '%)';
                            }
                        }
                    }
                }
            }
        });

        if (lowest.labels.length > 0) {
            const shorten = (s) => s.length > 22 ? s.slice(0, 21) + '…' : s;
            new Chart(document.getElementById('lowestStockBarChart'), {
                type: 'bar',
                data: {
                    labels: lowest.labels.map(shorten),
                    datasets: [{
                        label: 'Sisa Stok',
                        data: lowest.stocks,
                        backgroundColor: lowest.stocks.map(s => s <= 0 ? '#EF4444' : (s <= 5 ? '#F59E0B' : '#10B981')),
                        borderRadius: 8,
                        borderSkipped: false,
                        maxBarThickness: 24,
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    onClick: (_, elements) => {
                        if (elements.length > 0) {
                            const menuName = lowest.labels[elements[0].index];
                            window.location.href = baseUrl + '?search=' + encodeURIComponent(menuName);
                        }
                    },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                title: (items) => lowest.labels[items[0].dataIndex],
                                label: (c) => ' Sisa stok: ' + c.raw + ' pcs (klik untuk cari)'
                            }
                        }
                    },
                    scales: {
                        x: {
                            beginAtZero: true,
                            border: { display: false },
                            grid: { color: '#F3EAE0' },
                            ticks: { font: { size: 11, weight: '600' }, precision: 0 }
                        },
                        y: {
                            grid: { display: false },
                            ticks: { font: { size: 11, weight: '600' } }
                        }
                    }
                }
            });
        }
    });
</script>
@endpush
