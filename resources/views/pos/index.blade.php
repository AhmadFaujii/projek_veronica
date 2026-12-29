@extends('layouts.app')

@section('title', 'Kasir (POS) - VeroniCafè')

@section('content')
<!-- Coffee Shop POS Header Banner -->
<div class="mb-6 rounded-3xl bg-gradient-to-r from-espresso-950 via-espresso-900 to-espresso-800 text-white p-5 sm:p-6 shadow-xl relative overflow-hidden border border-espresso-700/40">
    <div class="absolute -right-10 -top-10 w-48 h-48 rounded-full bg-caramel-500/15 blur-3xl pointer-events-none"></div>
    <div class="absolute left-1/3 -bottom-12 w-40 h-40 rounded-full bg-caramel-400/10 blur-2xl pointer-events-none"></div>
    <div class="relative flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-caramel-500/20 border border-caramel-400/40 flex items-center justify-center text-caramel-300 shrink-0 shadow-inner">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 8h1a4 4 0 010 8h-1M2 8h16v9a4 4 0 01-4 4H6a4 4 0 01-4-4V8zm4-5v2m4-2v2m4-2v2"/>
                </svg>
            </div>
            <div>
                <div class="flex items-center gap-2">
                    <h2 class="font-serif text-xl sm:text-2xl font-bold tracking-tight">Point of Sale — Veroni<span class="text-caramel-400 italic">Cafè</span></h2>
                </div>
                <p class="text-xs sm:text-sm text-espresso-200/85 mt-0.5">Pilih sajian kopi &amp; hidangan favorit pelanggan, lalu proses pembayaran dengan cepat.</p>
            </div>
        </div>
        <div class="flex items-center gap-2.5 self-start sm:self-auto">
            <span id="posClock" class="px-3 py-1.5 rounded-xl bg-black/25 border border-white/10 text-xs font-semibold text-espresso-200 tabular-nums">
                --:--
            </span>
            <span id="visibleMenuCount" class="px-3.5 py-1.5 rounded-xl bg-caramel-500/20 border border-caramel-400/30 text-xs font-bold text-caramel-300">
                {{ $menus->count() }} Menu Tersedia
            </span>
        </div>
    </div>
</div>

<!-- Toast Feedback -->
<div id="posToast" class="fixed bottom-5 right-5 z-50 pointer-events-none opacity-0 translate-y-2 transition-all duration-200">
    <div class="px-4 py-2.5 rounded-2xl bg-espresso-950 text-white text-xs font-semibold shadow-2xl border border-caramel-400/40 flex items-center gap-2.5">
        <span class="w-2 h-2 rounded-full bg-caramel-400"></span>
        <span id="posToastText">Ditambahkan ke keranjang</span>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    <!-- Kiri: Pencarian, Kategori, Daftar Menu -->
    <div class="lg:col-span-7 xl:col-span-8 space-y-5">
        <div class="bg-white rounded-2xl border border-espresso-200/80 p-4 shadow-xs space-y-3.5">
            <!-- Search Input -->
            <div class="relative">
                <svg class="w-4 h-4 text-espresso-500 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input id="menuSearch" type="text" placeholder="Cari kopi, matcha, nasi goreng, cemilan, atau jus... (tekan /)"
                       class="w-full pl-10 pr-10 py-2.5 rounded-xl border border-espresso-200 bg-espresso-50/60 text-sm text-espresso-900 placeholder:text-stone-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-caramel-500 transition">
                <button id="clearSearchBtn" type="button" onclick="clearSearch()"
                        class="hidden absolute right-3 top-1/2 -translate-y-1/2 w-5 h-5 rounded-full bg-espresso-200 hover:bg-espresso-300 text-espresso-900 text-xs font-bold flex items-center justify-center transition">
                    &times;
                </button>
            </div>

            <!-- Category Tabs -->
            <div class="flex flex-wrap items-center gap-2" id="categoryTabs">
                <button type="button" data-category="all"
                        class="cat-tab px-4 py-2 rounded-xl text-xs font-bold bg-espresso-900 text-caramel-300 shadow-xs transition-all flex items-center gap-1.5">
                    <span>Semua Menu</span>
                    <span class="px-1.5 py-0.5 rounded-md bg-white/15 text-[10px]">{{ $menus->count() }}</span>
                </button>
                @foreach($categories as $category)
                    @php $catCount = $menus->where('category_id', $category->id)->count(); @endphp
                    <button type="button" data-category="{{ $category->id }}"
                            class="cat-tab px-4 py-2 rounded-xl text-xs font-bold bg-espresso-50 text-espresso-800 hover:bg-espresso-100 border border-espresso-200/80 transition-all flex items-center gap-1.5">
                        <span>{{ $category->name }}</span>
                        <span class="px-1.5 py-0.5 rounded-md bg-espresso-200/70 text-espresso-900 text-[10px]">{{ $catCount }}</span>
                    </button>
                @endforeach
            </div>
        </div>

        <!-- Menu Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4" id="menuGrid">
            @forelse($menus as $menu)
                @php $isOutOfStock = (int) $menu->stock <= 0; @endphp
                <button type="button"
                        id="menu-card-{{ $menu->id }}"
                        data-id="{{ $menu->id }}"
                        data-name="{{ $menu->name }}"
                        data-price="{{ (int) $menu->price }}"
                        data-stock="{{ (int) $menu->stock }}"
                        data-category="{{ $menu->category_id }}"
                        data-image="{{ $menu->image_url ?? '' }}"
                        @if($isOutOfStock) disabled @endif
                        onclick="addToCart({{ $menu->id }}, @js($menu->name), {{ (int) $menu->price }}, @js($menu->image_url ?? ''), {{ (int) $menu->stock }})"
                        class="menu-card text-left rounded-2xl overflow-hidden shadow-xs transition-all duration-200 group flex flex-col justify-between border {{ $isOutOfStock ? 'bg-stone-100 border-stone-200 opacity-65 grayscale cursor-not-allowed' : 'bg-white hover:border-caramel-500 hover:shadow-xl hover:shadow-espresso-900/10 hover:-translate-y-0.5 active:scale-[0.98] border-espresso-200/80' }}">
                    <div>
                        <div class="relative h-40 w-full bg-espresso-100 overflow-hidden">
                            @if($menu->image_url)
                                <img src="{{ $menu->image_url }}" alt="{{ $menu->name }}"
                                     class="w-full h-full object-cover {{ $isOutOfStock ? '' : 'group-hover:scale-105' }} transition duration-500" loading="lazy">
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-espresso-900 to-espresso-700 text-caramel-300 text-xs font-semibold">
                                    VeroniCafè
                                </div>
                            @endif
                            <div class="absolute inset-x-0 bottom-0 h-14 bg-gradient-to-t from-black/50 via-black/15 to-transparent pointer-events-none"></div>
                            <span class="absolute top-2.5 left-2.5 inline-block text-[10px] font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-full shadow-xs backdrop-blur-xs {{ ($menu->category->name ?? '') === 'Food' ? 'bg-caramel-400 text-espresso-950' : 'bg-espresso-950/85 text-caramel-300 border border-white/15' }}">
                                {{ $menu->category->name ?? 'Menu' }}
                            </span>
                            @if($isOutOfStock)
                                <div class="absolute inset-0 bg-stone-900/45 flex items-center justify-center">
                                    <span class="px-3.5 py-1 rounded-full bg-stone-800/90 text-white text-xs font-extrabold uppercase tracking-wider border border-white/25 shadow">
                                        Habis
                                    </span>
                                </div>
                            @else
                                <span class="absolute bottom-2 right-2 px-2 py-0.5 rounded-full text-[10px] font-bold shadow-xs {{ $menu->stock <= 5 ? 'bg-amber-500 text-white' : 'bg-white/90 text-espresso-900' }}">
                                    Stok: {{ $menu->stock }}
                                </span>
                            @endif
                            <span id="badge-{{ $menu->id }}"
                                  class="hidden absolute top-2.5 right-2.5 px-2.5 py-0.5 rounded-full bg-emerald-600 text-white text-[11px] font-extrabold shadow-md ring-2 ring-white">
                                0x
                            </span>
                        </div>
                        <div class="p-3.5 pb-0">
                            <h4 class="font-bold {{ $isOutOfStock ? 'text-stone-500' : 'text-espresso-900 group-hover:text-caramel-600' }} transition leading-snug line-clamp-1">{{ $menu->name }}</h4>
                            @if($menu->description)
                                <p class="mt-1 text-xs text-stone-500 line-clamp-2 leading-relaxed">{{ $menu->description }}</p>
                            @endif
                        </div>
                    </div>
                    <div class="p-3.5 pt-3 mt-3 border-t {{ $isOutOfStock ? 'border-stone-200' : 'border-espresso-100' }} flex items-center justify-between">
                        <span class="font-extrabold {{ $isOutOfStock ? 'text-stone-500' : 'text-espresso-900' }} tabular-nums">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
                        @if($isOutOfStock)
                            <span class="text-xs font-bold text-stone-500 bg-stone-200 px-3 py-1.5 rounded-xl">
                                Stok Habis
                            </span>
                        @else
                            <span class="text-xs font-bold text-espresso-900 bg-espresso-100 group-hover:bg-caramel-400 group-hover:text-espresso-950 px-3 py-1.5 rounded-xl transition-colors">
                                + Tambah
                            </span>
                        @endif
                    </div>
                </button>
            @empty
                <div class="col-span-full bg-white rounded-2xl p-8 text-center text-stone-400 border border-espresso-200">
                    Belum ada menu tersedia. Hubungi Owner untuk menambahkan menu.
                </div>
            @endforelse

            <!-- Empty Filter State -->
            <div id="noMenuMatch" class="hidden col-span-full bg-white rounded-2xl p-10 text-center border border-espresso-200/80 shadow-xs">
                <p class="text-sm font-bold text-espresso-900">Menu tidak ditemukan</p>
                <p class="text-xs text-stone-500 mt-1">Coba kata kunci lain atau tampilkan semua kategori.</p>
                <button type="button" onclick="resetFilters()" class="mt-3 px-4 py-2 rounded-xl bg-espresso-900 text-caramel-300 text-xs font-bold hover:bg-espresso-800 transition">
                    Reset Filter
                </button>
            </div>
        </div>
    </div>

    <!-- Kanan: Keranjang & Pembayaran -->
    <div class="lg:col-span-5 xl:col-span-4 bg-white rounded-3xl border border-espresso-200/90 shadow-lg overflow-hidden sticky top-4">
        <div class="bg-gradient-to-r from-espresso-950 via-espresso-900 to-espresso-800 px-5 py-4 text-white flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <h3 class="font-serif font-bold text-lg tracking-tight">Pesanan Aktif</h3>
                <span id="cartCountBadge" class="px-2.5 py-0.5 rounded-full bg-caramel-400 text-espresso-950 text-xs font-extrabold tabular-nums">0 item</span>
            </div>
            <button type="button" onclick="clearCart()" class="text-xs font-semibold text-espresso-200 hover:text-caramel-300 hover:underline transition">
                Kosongkan
            </button>
        </div>

        <div class="p-5">
            <!-- Cart Items Wrapper (empty message kept separate so innerHTML never destroys it) -->
            <div class="max-h-72 overflow-y-auto pr-1">
                <div id="emptyCartMsg" class="py-8 text-center">
                    <div class="w-12 h-12 mx-auto rounded-2xl bg-espresso-50 border border-espresso-200 flex items-center justify-center text-espresso-500 mb-2.5">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z"/>
                        </svg>
                    </div>
                    <p class="text-sm font-semibold text-espresso-900">Keranjang masih kosong</p>
                    <p class="text-xs text-stone-400 mt-0.5">Klik kartu menu di sebelah kiri untuk menambahkan.</p>
                </div>
                <div id="cartItemsList" class="divide-y divide-espresso-100"></div>
            </div>

            <div class="border-t border-dashed border-espresso-200 pt-4 mt-3 space-y-3.5">
                <div class="rounded-2xl bg-espresso-50 border border-espresso-200/80 px-4 py-3 flex items-center justify-between">
                    <span class="text-sm font-bold text-espresso-800">Total Tagihan</span>
                    <span id="cartTotalDisplay" class="text-xl font-extrabold text-espresso-900 tabular-nums">Rp 0</span>
                </div>

                <div>
                    <label class="block text-xs font-bold text-espresso-800 mb-1">Pelanggan / Meja (Opsional)</label>
                    <input id="customerName" type="text" placeholder="Contoh: Meja 04 / Takeaway"
                           class="w-full px-3.5 py-2 rounded-xl border border-espresso-200 bg-espresso-50/40 focus:bg-white text-sm focus:outline-none focus:ring-2 focus:ring-caramel-500 transition">
                </div>

                <!-- Interactive Payment Method Selector -->
                <div>
                    <label class="block text-xs font-bold text-espresso-800 mb-1.5">Metode Pembayaran</label>
                    <input type="hidden" id="paymentMethod" value="cash">
                    <div class="grid grid-cols-2 gap-2">
                        <button type="button" data-method="cash" onclick="selectPaymentMethod('cash')"
                                class="pay-method-btn py-2 px-2 rounded-xl border-2 border-espresso-900 bg-espresso-900 text-caramel-300 text-xs font-bold transition">
                            Cash (Tunai)
                        </button>
                        <button type="button" data-method="qris" onclick="selectPaymentMethod('qris')"
                                class="pay-method-btn py-2 px-2 rounded-xl border border-espresso-200 bg-white text-espresso-800 hover:bg-espresso-50 text-xs font-bold transition">
                            QRIS
                        </button>
                    </div>
                </div>

                <div id="cashPaymentSection" class="space-y-2.5 rounded-2xl bg-espresso-50/70 border border-espresso-200/70 p-3.5">
                    <label class="block text-xs font-bold text-espresso-800">Nominal Bayar (Rp)</label>
                    <input id="paidAmount" type="text" inputmode="numeric" autocomplete="off" oninput="handlePaidInput(this)" placeholder="0"
                           class="w-full px-3 py-2 rounded-xl border border-espresso-200 bg-white text-sm font-bold text-espresso-900 tabular-nums focus:outline-none focus:ring-2 focus:ring-caramel-500">
                    <div class="grid grid-cols-4 gap-1.5">
                        <button type="button" onclick="setExactPaid()" class="px-2 py-1.5 rounded-lg bg-caramel-400/25 hover:bg-caramel-400/45 text-[11px] font-bold text-espresso-900 transition">Pas</button>
                        <button type="button" onclick="setPaid(20000)" class="px-2 py-1.5 rounded-lg bg-white border border-espresso-200 hover:bg-espresso-100 text-[11px] font-bold text-espresso-800 transition">20rb</button>
                        <button type="button" onclick="setPaid(50000)" class="px-2 py-1.5 rounded-lg bg-white border border-espresso-200 hover:bg-espresso-100 text-[11px] font-bold text-espresso-800 transition">50rb</button>
                        <button type="button" onclick="setPaid(100000)" class="px-2 py-1.5 rounded-lg bg-white border border-espresso-200 hover:bg-espresso-100 text-[11px] font-bold text-espresso-800 transition">100rb</button>
                    </div>
                    <div class="flex items-center justify-between text-sm pt-1">
                        <span class="text-stone-600 font-semibold">Kembalian</span>
                        <span id="changeDisplay" class="font-extrabold text-emerald-600 tabular-nums">Rp 0</span>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-espresso-800 mb-1">Catatan (Opsional)</label>
                    <input id="orderNotes" type="text" placeholder="Contoh: Less sugar, extra ice"
                           class="w-full px-3.5 py-2 rounded-xl border border-espresso-200 bg-espresso-50/40 focus:bg-white text-sm focus:outline-none focus:ring-2 focus:ring-caramel-500 transition">
                </div>

                <div id="checkoutError" class="hidden rounded-xl bg-red-50 border border-red-200 text-red-700 px-3 py-2 text-xs font-semibold"></div>

                <button id="checkoutBtn" type="button" onclick="openConfirmModal()" disabled
                        class="w-full py-3.5 rounded-xl bg-gradient-to-r from-caramel-500 to-caramel-400 hover:from-caramel-600 hover:to-caramel-500 disabled:opacity-45 disabled:cursor-not-allowed text-espresso-950 font-extrabold text-sm shadow-md hover:shadow-lg active:scale-[0.99] transition-all">
                    Konfirmasi &amp; Bayar
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Akhir Pesanan -->
<div id="confirmOrderModal" onclick="if (event.target === this) closeConfirmModal()"
     class="hidden fixed inset-0 z-50 bg-black/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full overflow-hidden shadow-2xl border border-espresso-200">
        <div class="bg-gradient-to-r from-espresso-950 to-espresso-800 px-6 py-4 text-white flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-caramel-300">Verifikasi Pesanan</p>
                <h3 class="font-serif font-bold text-lg">Konfirmasi Pembayaran</h3>
            </div>
            <button type="button" onclick="closeConfirmModal()" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-white text-lg flex items-center justify-center transition">&times;</button>
        </div>

        <div class="p-6 space-y-4">
            <div class="grid grid-cols-2 gap-3 rounded-2xl bg-espresso-50 border border-espresso-200/80 p-3.5 text-xs">
                <div>
                    <p class="text-stone-500 font-semibold">Pelanggan / Meja</p>
                    <p id="confirmCustomer" class="font-bold text-espresso-900 mt-0.5">-</p>
                </div>
                <div>
                    <p class="text-stone-500 font-semibold">Metode Bayar</p>
                    <p id="confirmMethod" class="font-bold text-espresso-900 mt-0.5">-</p>
                </div>
                <div class="col-span-2 pt-2 border-t border-espresso-200/60">
                    <p class="text-stone-500 font-semibold">Catatan</p>
                    <p id="confirmNotes" class="font-medium text-espresso-800 mt-0.5">-</p>
                </div>
            </div>

            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-espresso-700 mb-2">Rincian Orderan</p>
                <div id="confirmItemsList" class="max-h-48 overflow-y-auto divide-y divide-espresso-100 border border-espresso-200/80 rounded-2xl px-3.5 bg-white"></div>
            </div>

            <div class="rounded-2xl bg-espresso-50/80 border border-espresso-200/80 p-4 space-y-1.5 text-sm">
                <div class="flex justify-between">
                    <span class="text-stone-600 font-semibold">Total Tagihan</span>
                    <span id="confirmTotal" class="font-extrabold text-espresso-900 tabular-nums">Rp 0</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-stone-600 font-semibold">Nominal Bayar</span>
                    <span id="confirmPaid" class="font-bold text-espresso-800 tabular-nums">Rp 0</span>
                </div>
                <div class="flex justify-between pt-1.5 border-t border-espresso-200/70">
                    <span class="text-stone-600 font-semibold">Kembalian</span>
                    <span id="confirmChange" class="font-extrabold text-emerald-600 tabular-nums">Rp 0</span>
                </div>
            </div>

            <div id="confirmModalError" class="hidden rounded-xl bg-red-50 border border-red-200 text-red-700 px-3 py-2 text-xs font-semibold"></div>

            <div class="flex gap-2.5 pt-1">
                <button id="confirmCancelBtn" type="button" onclick="closeConfirmModal()"
                        class="flex-1 py-3 rounded-xl border border-espresso-200 bg-white hover:bg-espresso-50 text-espresso-800 font-bold text-sm transition">
                    Periksa Lagi
                </button>
                <button id="confirmSubmitBtn" type="button" onclick="confirmAndSaveOrder()"
                        class="flex-1 py-3 rounded-xl bg-gradient-to-r from-caramel-500 to-caramel-400 hover:from-caramel-600 hover:to-caramel-500 disabled:opacity-50 text-espresso-950 font-extrabold text-sm shadow-md transition">
                    Ya, Simpan &amp; Bayar
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const cart = [];
    let activeCategory = 'all';
    let toastTimer = null;

    function updateClock() {
        const el = document.getElementById('posClock');
        if (!el) return;
        const now = new Date();
        el.textContent = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }) + ' WIB';
    }
    updateClock();
    setInterval(updateClock, 15000);

    function formatRupiah(num) {
        return 'Rp ' + Number(num).toLocaleString('id-ID');
    }

    function showToast(message) {
        const toast = document.getElementById('posToast');
        document.getElementById('posToastText').textContent = message;
        toast.classList.remove('opacity-0', 'translate-y-2');
        toast.classList.add('opacity-100', 'translate-y-0');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => {
            toast.classList.add('opacity-0', 'translate-y-2');
            toast.classList.remove('opacity-100', 'translate-y-0');
        }, 1600);
    }

    const searchInput = document.getElementById('menuSearch');
    const clearSearchBtn = document.getElementById('clearSearchBtn');

    searchInput.addEventListener('input', () => {
        clearSearchBtn.classList.toggle('hidden', searchInput.value.trim() === '');
        filterMenus();
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === '/' && !['INPUT', 'TEXTAREA', 'SELECT'].includes(document.activeElement.tagName)) {
            e.preventDefault();
            searchInput.focus();
        }
    });

    function clearSearch() {
        searchInput.value = '';
        clearSearchBtn.classList.add('hidden');
        filterMenus();
        searchInput.focus();
    }

    function resetFilters() {
        searchInput.value = '';
        clearSearchBtn.classList.add('hidden');
        const allTab = document.querySelector('.cat-tab[data-category="all"]');
        if (allTab) {
            allTab.click();
        }
    }

    document.querySelectorAll('.cat-tab').forEach(btn => {
        btn.addEventListener('click', () => {
            activeCategory = btn.dataset.category;
            document.querySelectorAll('.cat-tab').forEach(b => {
                b.classList.remove('bg-espresso-900', 'text-caramel-300', 'shadow-xs');
                b.classList.add('bg-espresso-50', 'text-espresso-800', 'border', 'border-espresso-200/80');
            });
            btn.classList.remove('bg-espresso-50', 'text-espresso-800', 'border', 'border-espresso-200/80');
            btn.classList.add('bg-espresso-900', 'text-caramel-300', 'shadow-xs');
            filterMenus();
        });
    });

    function filterMenus() {
        const keyword = searchInput.value.trim().toLowerCase();
        let visibleCount = 0;
        document.querySelectorAll('.menu-card').forEach(card => {
            const name = card.dataset.name.toLowerCase();
            const cat = card.dataset.category;
            const matchCat = activeCategory === 'all' || cat === activeCategory;
            const matchSearch = name.includes(keyword);
            const show = matchCat && matchSearch;
            card.classList.toggle('hidden', !show);
            if (show) visibleCount++;
        });
        document.getElementById('visibleMenuCount').textContent = visibleCount + ' Menu Tersedia';
        document.getElementById('noMenuMatch').classList.toggle('hidden', visibleCount > 0);
    }

    function selectPaymentMethod(method) {
        document.getElementById('paymentMethod').value = method;
        document.querySelectorAll('.pay-method-btn').forEach(btn => {
            const isActive = btn.dataset.method === method;
            btn.classList.toggle('border-2', isActive);
            btn.classList.toggle('border-espresso-900', isActive);
            btn.classList.toggle('bg-espresso-900', isActive);
            btn.classList.toggle('text-caramel-300', isActive);
            btn.classList.toggle('border', !isActive);
            btn.classList.toggle('border-espresso-200', !isActive);
            btn.classList.toggle('bg-white', !isActive);
            btn.classList.toggle('text-espresso-800', !isActive);
        });
        handlePaymentMethodChange();
    }

    function syncMenuCardBadges() {
        document.querySelectorAll('.menu-card').forEach(card => {
            const id = parseInt(card.dataset.id, 10);
            const item = cart.find(i => i.menu_id === id);
            const badge = document.getElementById('badge-' + id);
            if (item && item.quantity > 0) {
                card.classList.add('ring-2', 'ring-caramel-500', 'border-caramel-500');
                if (badge) {
                    badge.textContent = item.quantity + 'x';
                    badge.classList.remove('hidden');
                }
            } else {
                card.classList.remove('ring-2', 'ring-caramel-500', 'border-caramel-500');
                if (badge) {
                    badge.classList.add('hidden');
                }
            }
        });
    }

    function addToCart(id, name, price, image = '', stock = 0) {
        if (stock <= 0) {
            showToast('Stok ' + name + ' sedang habis');
            return;
        }
        const existing = cart.find(item => item.menu_id === id);
        if (existing) {
            if (existing.quantity >= existing.stock) {
                showToast('Stok ' + name + ' maksimal ' + existing.stock);
                return;
            }
            existing.quantity += 1;
        } else {
            cart.push({ menu_id: id, name, price, image, stock, quantity: 1 });
        }
        renderCart();
        showToast('+1 ' + name);
    }

    function updateQty(id, delta) {
        const item = cart.find(i => i.menu_id === id);
        if (!item) return;
        const nextQty = item.quantity + delta;
        if (nextQty <= 0) {
            removeFromCart(id);
            return;
        }
        if (nextQty > item.stock) {
            showToast('Stok ' + item.name + ' maksimal ' + item.stock);
            return;
        }
        item.quantity = nextQty;
        renderCart();
    }

    function setQty(id, value) {
        const qty = parseInt(value, 10);
        if (isNaN(qty) || qty <= 0) {
            removeFromCart(id);
            return;
        }
        const item = cart.find(i => i.menu_id === id);
        if (item) {
            if (qty > item.stock) {
                item.quantity = item.stock;
                showToast('Stok ' + item.name + ' maksimal ' + item.stock);
            } else {
                item.quantity = qty;
            }
            renderCart();
        }
    }

    function removeFromCart(id) {
        const idx = cart.findIndex(i => i.menu_id === id);
        if (idx !== -1) {
            const removedName = cart[idx].name;
            cart.splice(idx, 1);
            renderCart();
            showToast('Dihapus: ' + removedName);
        }
    }

    function clearCart() {
        if (cart.length === 0) {
            document.getElementById('paidAmount').value = '';
            updateTotals();
            return;
        }
        cart.length = 0;
        document.getElementById('paidAmount').value = '';
        renderCart();
        showToast('Pesanan dikosongkan');
    }

    function getCartTotal() {
        return cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    function renderCart() {
        const list = document.getElementById('cartItemsList');
        const emptyMsg = document.getElementById('emptyCartMsg');
        const checkoutBtn = document.getElementById('checkoutBtn');
        const errorBox = document.getElementById('checkoutError');
        const totalQty = cart.reduce((sum, item) => sum + item.quantity, 0);

        document.getElementById('cartCountBadge').textContent = totalQty + ' item';
        syncMenuCardBadges();

        if (cart.length === 0) {
            list.innerHTML = '';
            emptyMsg.classList.remove('hidden');
            document.getElementById('paidAmount').value = '';
            errorBox.classList.add('hidden');
            checkoutBtn.disabled = true;
            updateTotals();
            return;
        }

        emptyMsg.classList.add('hidden');
        checkoutBtn.disabled = false;

        list.innerHTML = cart.map(item => `
            <div class="py-3 flex items-center justify-between gap-2.5">
                ${item.image ? `<img src="${item.image}" alt="${escapeHtml(item.name)}" class="w-11 h-11 rounded-xl object-cover border border-espresso-200 shrink-0">` : ''}
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-bold text-espresso-900 truncate">${escapeHtml(item.name)}</p>
                    <p class="text-xs text-stone-500 tabular-nums">${formatRupiah(item.price)} &times; ${item.quantity} = <span class="font-bold text-espresso-800">${formatRupiah(item.price * item.quantity)}</span></p>
                </div>
                <div class="flex items-center gap-1">
                    <button type="button" onclick="updateQty(${item.menu_id}, -1)" class="w-7 h-7 rounded-lg bg-espresso-100 hover:bg-espresso-200 text-espresso-900 font-bold text-sm transition">-</button>
                    <input type="number" min="1" max="${item.stock}" value="${item.quantity}" onchange="setQty(${item.menu_id}, this.value)"
                           class="w-10 text-center py-1 border border-espresso-200 rounded-lg text-xs font-bold text-espresso-900 tabular-nums">
                    <button type="button" onclick="updateQty(${item.menu_id}, 1)" ${item.quantity >= item.stock ? 'disabled' : ''} class="w-7 h-7 rounded-lg bg-espresso-100 hover:bg-espresso-200 disabled:opacity-40 disabled:cursor-not-allowed text-espresso-900 font-bold text-sm transition">+</button>
                    <button type="button" onclick="removeFromCart(${item.menu_id})" title="Hapus item" class="ml-1 w-6 h-6 rounded-lg text-red-500 hover:bg-red-50 hover:text-red-700 text-sm font-bold transition">&times;</button>
                </div>
            </div>
        `).join('');

        if (document.getElementById('paymentMethod').value !== 'cash') {
            setPaidValue(getCartTotal());
        }

        updateTotals();
    }

    function parseNominal(val) {
        const digits = String(val ?? '').replace(/\D/g, '');
        return digits ? parseInt(digits, 10) : 0;
    }

    function formatThousands(num) {
        return num > 0 ? Number(num).toLocaleString('id-ID') : '';
    }

    function setPaidValue(amount) {
        document.getElementById('paidAmount').value = formatThousands(amount);
    }

    function handlePaidInput(input) {
        const selectionStart = input.selectionStart ?? input.value.length;
        const digitsBeforeCursor = input.value.slice(0, selectionStart).replace(/\D/g, '').length;

        const numeric = parseNominal(input.value);
        const formatted = formatThousands(numeric);
        input.value = formatted;

        if (formatted.length > 0) {
            let pos = 0;
            let digitsSeen = 0;
            while (pos < formatted.length && digitsSeen < digitsBeforeCursor) {
                if (/\d/.test(formatted[pos])) {
                    digitsSeen++;
                }
                pos++;
            }
            input.setSelectionRange(pos, pos);
        }

        updateTotals();
    }

    function handlePaymentMethodChange() {
        const method = document.getElementById('paymentMethod').value;
        const cashSection = document.getElementById('cashPaymentSection');
        if (method === 'cash') {
            cashSection.classList.remove('hidden');
        } else {
            cashSection.classList.add('hidden');
            setPaidValue(getCartTotal());
        }
        updateTotals();
    }

    function setExactPaid() {
        setPaidValue(getCartTotal());
        updateTotals();
    }

    function setPaid(amount) {
        setPaidValue(amount);
        updateTotals();
    }

    function updateTotals() {
        const total = getCartTotal();
        document.getElementById('cartTotalDisplay').textContent = formatRupiah(total);

        const method = document.getElementById('paymentMethod').value;
        const paidInput = document.getElementById('paidAmount');
        const paid = method === 'cash' ? parseNominal(paidInput.value) : total;
        const change = total === 0 ? 0 : (paid - total);

        const changeEl = document.getElementById('changeDisplay');
        if (total > 0 && change < 0) {
            changeEl.textContent = 'Kurang ' + formatRupiah(Math.abs(change));
            changeEl.classList.remove('text-emerald-600');
            changeEl.classList.add('text-red-600');
        } else {
            changeEl.textContent = formatRupiah(Math.max(0, change));
            changeEl.classList.remove('text-red-600');
            changeEl.classList.add('text-emerald-600');
        }
    }

    function openConfirmModal() {
        const errorBox = document.getElementById('checkoutError');
        errorBox.classList.add('hidden');

        if (cart.length === 0) {
            errorBox.textContent = 'Keranjang belanja masih kosong.';
            errorBox.classList.remove('hidden');
            return;
        }

        const total = getCartTotal();
        const method = document.getElementById('paymentMethod').value;
        const paid = method === 'cash' ? parseNominal(document.getElementById('paidAmount').value) : total;

        if (paid < total) {
            errorBox.textContent = 'Nominal pembayaran kurang dari total harga.';
            errorBox.classList.remove('hidden');
            return;
        }

        const customer = document.getElementById('customerName').value.trim();
        const notes = document.getElementById('orderNotes').value.trim();
        const change = Math.max(0, paid - total);

        document.getElementById('confirmCustomer').textContent = customer || 'Umum / Tanpa Nama';
        document.getElementById('confirmMethod').textContent = method === 'cash' ? 'Cash (Tunai)' : 'QRIS';
        document.getElementById('confirmNotes').textContent = notes || '-';

        document.getElementById('confirmItemsList').innerHTML = cart.map(item => `
            <div class="py-2.5 flex items-center justify-between gap-2 text-xs">
                <div class="min-w-0">
                    <p class="font-bold text-espresso-900 truncate">${escapeHtml(item.name)}</p>
                    <p class="text-stone-500 tabular-nums">${item.quantity} &times; ${formatRupiah(item.price)}</p>
                </div>
                <span class="font-extrabold text-espresso-900 tabular-nums shrink-0">${formatRupiah(item.price * item.quantity)}</span>
            </div>
        `).join('');

        document.getElementById('confirmTotal').textContent = formatRupiah(total);
        document.getElementById('confirmPaid').textContent = formatRupiah(paid);
        document.getElementById('confirmChange').textContent = formatRupiah(change);
        document.getElementById('confirmModalError').classList.add('hidden');
        document.getElementById('confirmOrderModal').classList.remove('hidden');
    }

    function closeConfirmModal() {
        document.getElementById('confirmOrderModal').classList.add('hidden');
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeConfirmModal();
        }
    });

    async function confirmAndSaveOrder() {
        const modalError = document.getElementById('confirmModalError');
        modalError.classList.add('hidden');

        const total = getCartTotal();
        const method = document.getElementById('paymentMethod').value;
        const paid = method === 'cash' ? parseNominal(document.getElementById('paidAmount').value) : total;

        const submitBtn = document.getElementById('confirmSubmitBtn');
        const cancelBtn = document.getElementById('confirmCancelBtn');
        submitBtn.disabled = true;
        cancelBtn.disabled = true;
        submitBtn.textContent = 'Menyimpan...';

        try {
            const response = await fetch("{{ route('pos.checkout') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    items: cart.map(i => ({ menu_id: i.menu_id, quantity: i.quantity })),
                    payment_method: method,
                    paid_amount: paid,
                    customer_name: document.getElementById('customerName').value,
                    notes: document.getElementById('orderNotes').value
                })
            });

            const data = await response.json();
            if (!response.ok) {
                throw new Error(data.message || 'Gagal memproses transaksi.');
            }

            window.location.href = data.receipt_url;
        } catch (err) {
            modalError.textContent = err.message;
            modalError.classList.remove('hidden');
            submitBtn.disabled = false;
            cancelBtn.disabled = false;
            submitBtn.textContent = 'Ya, Simpan & Bayar';
        }
    }
</script>
@endpush
