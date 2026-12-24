<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $query = Transaction::with(['user', 'items'])->latest();

        if ($user->isKasir()) {
            $query->where('user_id', $user->id);
        } elseif ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        $perPage = (int) $request->input('per_page', 10);
        if (! in_array($perPage, [5, 10, 15, 25, 50], true)) {
            $perPage = 10;
        }

        $transactions = $query->paginate($perPage)->withQueryString();
        $cashiers = $user->isOwner() ? User::where('role', 'kasir')->orderBy('name')->get() : collect();

        return view('transactions.index', compact('transactions', 'cashiers', 'perPage'));
    }

    public function show(Request $request, Transaction $transaction): View
    {
        if ($request->user()->isKasir() && $transaction->user_id !== $request->user()->id) {
            abort(403, 'Anda hanya dapat melihat transaksi Anda sendiri.');
        }

        $transaction->load(['user', 'items']);

        return view('transactions.show', compact('transaction'));
    }

    public function receipt(Request $request, Transaction $transaction): View
    {
        if ($request->user()->isKasir() && $transaction->user_id !== $request->user()->id) {
            abort(403, 'Anda hanya dapat mencetak struk transaksi Anda sendiri.');
        }

        $transaction->load(['user', 'items']);

        return view('transactions.receipt', compact('transaction'));
    }

    public function destroy(Request $request, Transaction $transaction): RedirectResponse
    {
        if (! $request->user()->isOwner()) {
            abort(403, 'Hanya owner yang dapat menghapus transaksi.');
        }

        DB::transaction(function () use ($transaction) {
            $transaction->items()->delete();
            $transaction->delete();
        });

        return back()->with('success', 'Transaksi berhasil dihapus.');
    }
}
