<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PosController extends Controller
{
    public function index(): View
    {
        $categories = Category::orderBy('name')->get();
        $menus = Menu::with('category')
            ->where('is_available', true)
            ->orderBy('category_id')
            ->orderBy('name')
            ->get();

        return view('pos.index', compact('categories', 'menus'));
    }

    public function checkout(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.menu_id' => ['required', 'integer', 'exists:menus,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:999'],
            'payment_method' => ['required', 'in:cash,qris'],
            'paid_amount' => ['required', 'numeric', 'min:0'],
            'customer_name' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:255'],
        ], [
            'items.required' => 'Keranjang belanja masih kosong.',
            'items.min' => 'Minimal harus ada 1 menu di keranjang.',
            'payment_method.required' => 'Metode pembayaran wajib dipilih.',
            'paid_amount.required' => 'Nominal pembayaran wajib diisi.',
        ]);

        $menuIds = collect($validated['items'])->pluck('menu_id')->unique();

        $result = DB::transaction(function () use ($request, $validated, $menuIds) {
            $menus = Menu::whereIn('id', $menuIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $lineItems = [];
            $totalAmount = 0;

            foreach ($validated['items'] as $item) {
                $menu = $menus->get($item['menu_id']);
                if (! $menu || ! $menu->is_available) {
                    return [
                        'error' => 'Salah satu menu tidak ditemukan atau sedang tidak tersedia.',
                    ];
                }

                $qty = (int) $item['quantity'];
                if ($menu->stock <= 0) {
                    return [
                        'error' => "Stok menu {$menu->name} sedang habis.",
                    ];
                }

                if ($qty > $menu->stock) {
                    return [
                        'error' => "Stok menu {$menu->name} tidak mencukupi (sisa stok: {$menu->stock}).",
                    ];
                }

                $unitPrice = (float) $menu->price;
                $subtotal = $unitPrice * $qty;
                $totalAmount += $subtotal;

                $lineItems[] = [
                    'menu' => $menu,
                    'menu_id' => $menu->id,
                    'menu_name' => $menu->name,
                    'unit_price' => $unitPrice,
                    'quantity' => $qty,
                    'subtotal' => $subtotal,
                ];
            }

            $paidAmount = (float) $validated['paid_amount'];
            if ($validated['payment_method'] !== 'cash') {
                $paidAmount = $totalAmount;
            }

            if ($paidAmount < $totalAmount) {
                return [
                    'error' => 'Nominal pembayaran kurang dari total belanja.',
                ];
            }

            $changeAmount = $paidAmount - $totalAmount;

            $datePrefix = 'VRC-'.now()->format('Ymd').'-';
            $lastInvoice = Transaction::where('invoice_number', 'like', $datePrefix.'%')
                ->lockForUpdate()
                ->orderByDesc('id')
                ->value('invoice_number');

            $nextSeq = $lastInvoice ? ((int) substr($lastInvoice, -4)) + 1 : 1;
            $invoiceNumber = $datePrefix.str_pad((string) $nextSeq, 4, '0', STR_PAD_LEFT);

            $trx = Transaction::create([
                'invoice_number' => $invoiceNumber,
                'user_id' => $request->user()->id,
                'customer_name' => $validated['customer_name'] ?: null,
                'total_amount' => $totalAmount,
                'paid_amount' => $paidAmount,
                'change_amount' => $changeAmount,
                'payment_method' => $validated['payment_method'],
                'notes' => $validated['notes'] ?: null,
            ]);

            foreach ($lineItems as $line) {
                TransactionItem::create([
                    'transaction_id' => $trx->id,
                    'menu_id' => $line['menu_id'],
                    'menu_name' => $line['menu_name'],
                    'unit_price' => $line['unit_price'],
                    'quantity' => $line['quantity'],
                    'subtotal' => $line['subtotal'],
                ]);

                $line['menu']->decrement('stock', $line['quantity']);
            }

            return ['transaction' => $trx];
        });

        if (isset($result['error'])) {
            return response()->json([
                'message' => $result['error'],
            ], 422);
        }

        $transaction = $result['transaction'];

        return response()->json([
            'success' => true,
            'message' => 'Transaksi berhasil disimpan.',
            'transaction_id' => $transaction->id,
            'invoice_number' => $transaction->invoice_number,
            'receipt_url' => route('transactions.receipt', $transaction),
        ]);
    }
}
