@extends('layouts.app')

@section('title', 'Kelola Menu & Harga - Veronicafe POS')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
    <div>
        <h2 class="text-2xl font-bold text-espresso-900">Kelola Menu & Harga</h2>
        <p class="text-sm text-stone-500">Tambah, ubah, dan kelola daftar menu VeroniCafè</p>
    </div>
    <button type="button" onclick="document.getElementById('addMenuModal').classList.remove('hidden')"
            class="px-4 py-2.5 rounded-xl bg-espresso-900 hover:bg-espresso-700 text-white text-sm font-semibold transition">
        + Tambah Menu
    </button>
</div>

<!-- Filter -->
<form method="GET" action="{{ route('owner.menus.index') }}" class="bg-white rounded-2xl border border-stone-200/80 p-4 mb-6 flex flex-col sm:flex-row gap-3">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama menu..."
           class="flex-1 px-3.5 py-2 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-caramel-500">
    <select name="category_id" class="px-3.5 py-2 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-caramel-500">
        <option value="">Semua Kategori</option>
        @foreach($categories as $cat)
            <option value="{{ $cat->id }}" @selected(request('category_id') == $cat->id)>{{ $cat->name }}</option>
        @endforeach
    </select>
    <button type="submit" class="px-4 py-2 rounded-xl bg-caramel-500 hover:bg-caramel-600 text-white text-sm font-semibold">Filter</button>
    @if(request()->hasAny(['search', 'category_id']))
        <a href="{{ route('owner.menus.index') }}" class="px-4 py-2 rounded-xl border border-stone-300 text-sm font-semibold text-stone-600 text-center">Reset</a>
    @endif
</form>

<!-- Tabel Menu -->
<div class="bg-white rounded-2xl border border-stone-200/80 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-stone-50 text-stone-500 text-xs uppercase">
                <tr>
                    <th class="px-6 py-3">Foto</th>
                    <th class="px-6 py-3">Menu</th>
                    <th class="px-6 py-3">Kategori</th>
                    <th class="px-6 py-3 text-right">Harga</th>
                    <th class="px-6 py-3 text-center">Stok</th>
                    <th class="px-6 py-3 text-center">Status</th>
                    <th class="px-6 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
                @forelse($menus as $menu)
                    @php $isOutOfStock = (int) $menu->stock <= 0; @endphp
                    <tr class="transition {{ $isOutOfStock ? 'bg-stone-100/80 text-stone-400' : 'hover:bg-stone-50/70' }}">
                        <td class="px-6 py-3.5">
                            @if($menu->image_url)
                                <img src="{{ $menu->image_url }}" alt="{{ $menu->name }}" class="w-12 h-12 rounded-xl object-cover border border-stone-200 {{ $isOutOfStock ? 'grayscale opacity-60' : '' }}">
                            @else
                                <div class="w-12 h-12 rounded-xl bg-stone-100 border border-stone-200 flex items-center justify-center text-stone-400 text-xs">No Img</div>
                            @endif
                        </td>
                        <td class="px-6 py-3.5">
                            <p class="font-semibold {{ $isOutOfStock ? 'text-stone-500' : 'text-espresso-900' }}">{{ $menu->name }}</p>
                            @if($menu->description)
                                <p class="text-xs text-stone-500 mt-0.5">{{ $menu->description }}</p>
                            @endif
                        </td>
                        <td class="px-6 py-3.5 text-stone-600 whitespace-nowrap">{{ $menu->category->name ?? '-' }}</td>
                        <td class="px-6 py-3.5 text-right font-bold whitespace-nowrap {{ $isOutOfStock ? 'text-stone-500' : 'text-espresso-900' }}">Rp {{ number_format($menu->price, 0, ',', '.') }}</td>
                        <td class="px-6 py-3.5 text-center whitespace-nowrap">
                            @if($isOutOfStock)
                                <span class="inline-flex items-center whitespace-nowrap px-2.5 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700">Habis (0)</span>
                            @elseif($menu->stock <= 5)
                                <span class="inline-flex items-center whitespace-nowrap px-2.5 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800">Sisa {{ $menu->stock }}</span>
                            @else
                                <span class="inline-flex items-center whitespace-nowrap px-2.5 py-1 rounded-full text-xs font-bold bg-espresso-100 text-espresso-800">{{ $menu->stock }}</span>
                            @endif
                        </td>
                        <td class="px-6 py-3.5 text-center whitespace-nowrap">
                            @if(! $menu->is_available)
                                <span class="inline-flex items-center whitespace-nowrap px-2.5 py-1 rounded-full text-xs font-semibold bg-stone-200 text-stone-600">Nonaktif</span>
                            @elseif($isOutOfStock)
                                <span class="inline-flex items-center whitespace-nowrap px-2.5 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">Tidak Tersedia</span>
                            @elseif($menu->stock <= 5)
                                <span class="inline-flex items-center whitespace-nowrap px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">Menipis</span>
                            @else
                                <span class="inline-flex items-center whitespace-nowrap px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">Tersedia</span>
                            @endif
                        </td>
                        <td class="px-6 py-3.5 text-right space-x-2 whitespace-nowrap">
                            <button type="button" onclick='openRestockModal(@json($menu))'
                                    class="px-2.5 py-1 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition">+ Stok</button>
                            <button type="button" onclick='openEditMenu(@json($menu))'
                                    class="text-xs font-semibold text-caramel-600 hover:underline">Edit</button>
                            <form method="POST" action="{{ route('owner.menus.destroy', $menu) }}" class="inline"
                                  onsubmit="return confirm('Yakin ingin menghapus menu ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-semibold text-red-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-8 text-center text-stone-400">Belum ada data menu.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah Menu -->
<div id="addMenuModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-bold text-lg text-espresso-900">Tambah Menu Baru</h3>
            <button type="button" onclick="document.getElementById('addMenuModal').classList.add('hidden')" class="text-stone-400 hover:text-stone-600 text-xl">&times;</button>
        </div>
        <form method="POST" action="{{ route('owner.menus.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-stone-700 mb-1">Kategori</label>
                <select name="category_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-semibold text-stone-700 mb-1">Nama Menu</label>
                <input type="text" name="name" required placeholder="Contoh: Hazelnut Latte"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-stone-700 mb-1">Harga (Rp)</label>
                <input type="text" name="price" inputmode="numeric" autocomplete="off" required placeholder="25.000"
                       oninput="formatPriceInput(this)"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm font-semibold tabular-nums">
            </div>
            <div>
                <label class="block text-sm font-semibold text-stone-700 mb-1">Stok Awal</label>
                <input type="number" name="stock" min="0" required value="20" placeholder="20"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm font-semibold tabular-nums">
            </div>
            <div>
                <label class="block text-sm font-semibold text-stone-700 mb-1">Deskripsi (Opsional)</label>
                <textarea name="description" rows="2" class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm"></textarea>
            </div>
            <div>
                <label class="block text-sm font-semibold text-stone-700 mb-1">Foto Menu (Opsional)</label>
                <input type="file" name="image" accept="image/*" class="w-full text-xs text-stone-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-stone-100 file:text-stone-700 hover:file:bg-stone-200">
            </div>
            <label class="inline-flex items-center gap-2 text-sm text-stone-700">
                <input type="checkbox" name="is_available" value="1" checked class="rounded border-stone-300">
                <span>Tersedia di kasir</span>
            </label>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="document.getElementById('addMenuModal').classList.add('hidden')"
                        class="px-4 py-2 rounded-xl border border-stone-300 text-sm font-semibold text-stone-600">Batal</button>
                <button type="submit" class="px-4 py-2 rounded-xl bg-espresso-900 text-white text-sm font-semibold">Simpan Menu</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Menu -->
<div id="editMenuModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-bold text-lg text-espresso-900">Edit Menu</h3>
            <button type="button" onclick="document.getElementById('editMenuModal').classList.add('hidden')" class="text-stone-400 hover:text-stone-600 text-xl">&times;</button>
        </div>
        <form id="editMenuForm" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm font-semibold text-stone-700 mb-1">Kategori</label>
                <select id="edit_menu_category" name="category_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-semibold text-stone-700 mb-1">Nama Menu</label>
                <input id="edit_menu_name" type="text" name="name" required class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-stone-700 mb-1">Harga (Rp)</label>
                <input id="edit_menu_price" type="text" name="price" inputmode="numeric" autocomplete="off" required
                       oninput="formatPriceInput(this)"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm font-semibold tabular-nums">
            </div>
            <div>
                <label class="block text-sm font-semibold text-stone-700 mb-1">Stok</label>
                <input id="edit_menu_stock" type="number" name="stock" min="0" required
                       class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm font-semibold tabular-nums">
            </div>
            <div>
                <label class="block text-sm font-semibold text-stone-700 mb-1">Deskripsi</label>
                <textarea id="edit_menu_desc" name="description" rows="2" class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm"></textarea>
            </div>
            <div>
                <label class="block text-sm font-semibold text-stone-700 mb-1">Ganti Foto Menu (Opsional)</label>
                <input type="file" name="image" accept="image/*" class="w-full text-xs text-stone-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-stone-100 file:text-stone-700 hover:file:bg-stone-200">
            </div>
            <label class="inline-flex items-center gap-2 text-sm text-stone-700">
                <input id="edit_menu_available" type="checkbox" name="is_available" value="1" class="rounded border-stone-300">
                <span>Tersedia di kasir</span>
            </label>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="document.getElementById('editMenuModal').classList.add('hidden')"
                        class="px-4 py-2 rounded-xl border border-stone-300 text-sm font-semibold text-stone-600">Batal</button>
                <button type="submit" class="px-4 py-2 rounded-xl bg-espresso-900 text-white text-sm font-semibold">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
<!-- Modal Restok / Tambah Stok -->
<div id="restockModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-sm w-full p-6 shadow-xl">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="font-bold text-lg text-espresso-900">Tambah Stok (Restok)</h3>
                <p id="restockMenuName" class="text-xs text-stone-500 mt-0.5">-</p>
            </div>
            <button type="button" onclick="document.getElementById('restockModal').classList.add('hidden')" class="text-stone-400 hover:text-stone-600 text-xl">&times;</button>
        </div>
        <form id="restockForm" method="POST" class="space-y-4">
            @csrf
            <div class="rounded-xl bg-espresso-50 border border-espresso-200 px-4 py-2.5 flex items-center justify-between text-sm">
                <span class="text-stone-600 font-medium">Stok Saat Ini</span>
                <span id="restockCurrentStock" class="font-extrabold text-espresso-900">0</span>
            </div>
            <div>
                <label class="block text-sm font-semibold text-stone-700 mb-1">Jumlah Tambahan Stok</label>
                <input id="restockAmount" type="number" name="amount" min="1" max="99999" required value="10"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm font-bold tabular-nums">
                <div class="flex gap-1.5 mt-2">
                    <button type="button" onclick="document.getElementById('restockAmount').value = 5" class="px-2.5 py-1 rounded-lg bg-stone-100 hover:bg-stone-200 text-xs font-bold text-stone-700">+5</button>
                    <button type="button" onclick="document.getElementById('restockAmount').value = 10" class="px-2.5 py-1 rounded-lg bg-stone-100 hover:bg-stone-200 text-xs font-bold text-stone-700">+10</button>
                    <button type="button" onclick="document.getElementById('restockAmount').value = 20" class="px-2.5 py-1 rounded-lg bg-stone-100 hover:bg-stone-200 text-xs font-bold text-stone-700">+20</button>
                    <button type="button" onclick="document.getElementById('restockAmount').value = 50" class="px-2.5 py-1 rounded-lg bg-stone-100 hover:bg-stone-200 text-xs font-bold text-stone-700">+50</button>
                </div>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="document.getElementById('restockModal').classList.add('hidden')"
                        class="px-4 py-2 rounded-xl border border-stone-300 text-sm font-semibold text-stone-600">Batal</button>
                <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold">Simpan Stok</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openRestockModal(menu) {
        document.getElementById('restockForm').action = "{{ url('/owner/menus') }}/" + menu.id + "/restock";
        document.getElementById('restockMenuName').textContent = menu.name;
        document.getElementById('restockCurrentStock').textContent = parseInt(menu.stock ?? 0, 10);
        document.getElementById('restockAmount').value = 10;
        document.getElementById('restockModal').classList.remove('hidden');
    }
    function formatPriceNumber(val) {
        const digits = String(val ?? '').replace(/\D/g, '');
        return digits ? Number(digits).toLocaleString('id-ID') : '';
    }

    function formatPriceInput(input) {
        const selectionStart = input.selectionStart ?? input.value.length;
        const digitsBeforeCursor = input.value.slice(0, selectionStart).replace(/\D/g, '').length;
        const formatted = formatPriceNumber(input.value);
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
    }

    function openEditMenu(menu) {
        document.getElementById('editMenuForm').action = "{{ url('/owner/menus') }}/" + menu.id;
        document.getElementById('edit_menu_category').value = menu.category_id;
        document.getElementById('edit_menu_name').value = menu.name;
        document.getElementById('edit_menu_price').value = formatPriceNumber(parseInt(menu.price, 10));
        document.getElementById('edit_menu_stock').value = parseInt(menu.stock ?? 0, 10);
        document.getElementById('edit_menu_desc').value = menu.description ?? '';
        document.getElementById('edit_menu_available').checked = Boolean(menu.is_available);
        document.getElementById('editMenuModal').classList.remove('hidden');
    }
</script>
@endpush
