@extends('layouts.app')

@section('title', 'Kelola Akun Kasir - Veronicafe POS')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold text-espresso-900">Kelola Akun Kasir</h2>
    <p class="text-sm text-stone-500">Buat, ubah, dan aktifkan/nonaktifkan akun kasir Veronicafe</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Form Tambah Kasir -->
    <div class="bg-white rounded-2xl border border-stone-200/80 shadow-sm p-6 h-fit">
        <h3 class="font-bold text-espresso-900 mb-4">Buat Akun Kasir Baru</h3>
        <form method="POST" action="{{ route('owner.cashiers.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-stone-700 mb-1">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Sinta (Kasir)"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-stone-700 mb-1">Username</label>
                <input type="text" name="username" value="{{ old('username') }}" required placeholder="Contoh: kasir3"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-stone-700 mb-1">Email (Opsional)</label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="kasir@veronicafe.com"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-stone-700 mb-1">Password</label>
                <input type="password" name="password" required placeholder="Minimal 6 karakter"
                       class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm">
            </div>
            <button type="submit"
                    class="w-full py-2.5 rounded-xl bg-espresso-900 hover:bg-espresso-700 text-white text-sm font-semibold transition">
                Buat Akun Kasir
            </button>
        </form>
    </div>

    <!-- Daftar Akun Kasir -->
    <div class="lg:col-span-2 bg-white rounded-2xl border border-stone-200/80 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-stone-100">
            <h3 class="font-bold text-espresso-900">Daftar Kasir ({{ $cashiers->count() }})</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-stone-50 text-stone-500 text-xs uppercase">
                    <tr>
                        <th class="px-6 py-3">Nama</th>
                        <th class="px-6 py-3">Username</th>
                        <th class="px-6 py-3 text-center">Transaksi</th>
                        <th class="px-6 py-3 text-center">Status</th>
                        <th class="px-6 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse($cashiers as $cashier)
                        <tr class="hover:bg-stone-50/70">
                            <td class="px-6 py-3.5 font-semibold text-espresso-900">{{ $cashier->name }}</td>
                            <td class="px-6 py-3.5 text-stone-600"><code class="bg-stone-100 px-2 py-0.5 rounded">{{ $cashier->username }}</code></td>
                            <td class="px-6 py-3.5 text-center text-stone-600">{{ $cashier->transactions_count }}</td>
                            <td class="px-6 py-3.5 text-center">
                                @if($cashier->is_active)
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">Aktif</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">Nonaktif</span>
                                @endif
                            </td>
                            <td class="px-6 py-3.5 text-right space-x-2">
                                <button type="button" onclick='openEditCashier(@json($cashier))'
                                        class="text-xs font-semibold text-caramel-600 hover:underline">Edit</button>
                                <form method="POST" action="{{ route('owner.cashiers.toggle-status', $cashier) }}" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                            class="text-xs font-semibold {{ $cashier->is_active ? 'text-red-600' : 'text-emerald-600' }} hover:underline">
                                        {{ $cashier->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-stone-400">Belum ada akun kasir.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Edit Kasir -->
<div id="editCashierModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-bold text-lg text-espresso-900">Edit Akun Kasir</h3>
            <button type="button" onclick="document.getElementById('editCashierModal').classList.add('hidden')" class="text-stone-400 hover:text-stone-600 text-xl">&times;</button>
        </div>
        <form id="editCashierForm" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm font-semibold text-stone-700 mb-1">Nama Lengkap</label>
                <input id="edit_cashier_name" type="text" name="name" required class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-stone-700 mb-1">Username</label>
                <input id="edit_cashier_username" type="text" name="username" required class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-stone-700 mb-1">Email (Opsional)</label>
                <input id="edit_cashier_email" type="email" name="email" class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-stone-700 mb-1">Password Baru (Kosongkan jika tidak diubah)</label>
                <input type="password" name="password" placeholder="Minimal 6 karakter" class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm">
            </div>
            <label class="inline-flex items-center gap-2 text-sm text-stone-700">
                <input id="edit_cashier_active" type="checkbox" name="is_active" value="1" class="rounded border-stone-300">
                <span>Akun Aktif</span>
            </label>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="document.getElementById('editCashierModal').classList.add('hidden')"
                        class="px-4 py-2 rounded-xl border border-stone-300 text-sm font-semibold text-stone-600">Batal</button>
                <button type="submit" class="px-4 py-2 rounded-xl bg-espresso-900 text-white text-sm font-semibold">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openEditCashier(cashier) {
        document.getElementById('editCashierForm').action = "{{ url('/owner/cashiers') }}/" + cashier.id;
        document.getElementById('edit_cashier_name').value = cashier.name;
        document.getElementById('edit_cashier_username').value = cashier.username;
        document.getElementById('edit_cashier_email').value = cashier.email ?? '';
        document.getElementById('edit_cashier_active').checked = Boolean(cashier.is_active);
        document.getElementById('editCashierModal').classList.remove('hidden');
    }
</script>
@endpush
