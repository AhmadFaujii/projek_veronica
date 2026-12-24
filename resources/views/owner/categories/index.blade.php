@extends('layouts.app')

@section('title', 'Kelola Kategori - Veronicafe POS')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold text-espresso-900">Kelola Kategori Menu</h2>
    <p class="text-sm text-stone-500">Tambah, ubah, dan hapus kategori produk Veronicafe</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Form Tambah Kategori -->
    <div class="bg-white rounded-2xl border border-stone-200/80 shadow-sm p-6 h-fit">
        <h3 class="font-bold text-espresso-900 mb-4">Tambah Kategori Baru</h3>
        <form method="POST" action="{{ route('owner.categories.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-stone-700 mb-1">Nama Kategori</label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Manual Brew"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-caramel-500">
            </div>
            <div>
                <label class="block text-sm font-semibold text-stone-700 mb-1">Deskripsi (Opsional)</label>
                <textarea name="description" rows="2" placeholder="Keterangan singkat kategori"
                          class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-caramel-500">{{ old('description') }}</textarea>
            </div>
            <button type="submit"
                    class="w-full py-2.5 rounded-xl bg-espresso-900 hover:bg-espresso-700 text-white text-sm font-semibold transition">
                Simpan Kategori
            </button>
        </form>
    </div>

    <!-- Daftar Kategori -->
    <div class="lg:col-span-2 bg-white rounded-2xl border border-stone-200/80 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-stone-100">
            <h3 class="font-bold text-espresso-900">Daftar Kategori ({{ $categories->count() }})</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-stone-50 text-stone-500 text-xs uppercase">
                    <tr>
                        <th class="px-6 py-3">Nama Kategori</th>
                        <th class="px-6 py-3">Deskripsi</th>
                        <th class="px-6 py-3 text-center">Jumlah Menu</th>
                        <th class="px-6 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse($categories as $category)
                        <tr class="hover:bg-stone-50/70">
                            <td class="px-6 py-3.5 font-semibold text-espresso-900">{{ $category->name }}</td>
                            <td class="px-6 py-3.5 text-stone-600">{{ $category->description ?: '-' }}</td>
                            <td class="px-6 py-3.5 text-center">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-espresso-100 text-espresso-800">
                                    {{ $category->menus_count }}
                                </span>
                            </td>
                            <td class="px-6 py-3.5 text-right space-x-2">
                                <button type="button"
                                        onclick='openEditCategory(@json($category))'
                                        class="text-xs font-semibold text-caramel-600 hover:underline">
                                    Edit
                                </button>
                                <form method="POST" action="{{ route('owner.categories.destroy', $category) }}" class="inline"
                                      onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-red-600 hover:underline">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-stone-400">Belum ada kategori.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Edit Kategori -->
<div id="editCategoryModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-bold text-lg text-espresso-900">Edit Kategori</h3>
            <button type="button" onclick="closeEditCategory()" class="text-stone-400 hover:text-stone-600 text-xl">&times;</button>
        </div>
        <form id="editCategoryForm" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm font-semibold text-stone-700 mb-1">Nama Kategori</label>
                <input id="edit_cat_name" type="text" name="name" required
                       class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-caramel-500">
            </div>
            <div>
                <label class="block text-sm font-semibold text-stone-700 mb-1">Deskripsi</label>
                <textarea id="edit_cat_desc" name="description" rows="2"
                          class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:ring-2 focus:ring-caramel-500"></textarea>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeEditCategory()"
                        class="px-4 py-2 rounded-xl border border-stone-300 text-sm font-semibold text-stone-600">Batal</button>
                <button type="submit"
                        class="px-4 py-2 rounded-xl bg-espresso-900 text-white text-sm font-semibold">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openEditCategory(cat) {
        document.getElementById('editCategoryForm').action = "{{ url('/owner/categories') }}/" + cat.id;
        document.getElementById('edit_cat_name').value = cat.name;
        document.getElementById('edit_cat_desc').value = cat.description ?? '';
        document.getElementById('editCategoryModal').classList.remove('hidden');
    }
    function closeEditCategory() {
        document.getElementById('editCategoryModal').classList.add('hidden');
    }
</script>
@endpush
