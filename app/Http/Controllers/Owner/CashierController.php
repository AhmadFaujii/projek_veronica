<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class CashierController extends Controller
{
    public function index(): View
    {
        $cashiers = User::where('role', 'kasir')
            ->withCount('transactions')
            ->orderByDesc('is_active')
            ->orderBy('name')
            ->get();

        return view('owner.cashiers.index', compact('cashiers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:50', 'alpha_dash', 'unique:users,username'],
            'email' => ['nullable', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
        ], [
            'name.required' => 'Nama kasir wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah digunakan.',
            'username.alpha_dash' => 'Username hanya boleh huruf, angka, strip, dan garis bawah.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
        ]);

        User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'] ?? null,
            'password' => Hash::make($validated['password']),
            'role' => 'kasir',
            'is_active' => true,
        ]);

        return back()->with('success', 'Akun kasir berhasil dibuat.');
    }

    public function update(Request $request, User $cashier): RedirectResponse
    {
        abort_unless($cashier->role === 'kasir', 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:50', 'alpha_dash', 'unique:users,username,' . $cashier->id],
            'email' => ['nullable', 'email', 'max:150', 'unique:users,email,' . $cashier->id],
            'password' => ['nullable', 'string', 'min:6'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data = [
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ];

        if (! empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $cashier->update($data);

        return back()->with('success', 'Data akun kasir berhasil diperbarui.');
    }

    public function toggleStatus(User $cashier): RedirectResponse
    {
        abort_unless($cashier->role === 'kasir', 404);

        $cashier->update([
            'is_active' => ! $cashier->is_active,
        ]);

        $statusText = $cashier->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Akun kasir {$cashier->name} berhasil {$statusText}.");
    }
}
