<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Menu;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class StockController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::orderBy('name')->get();

        $menus = Menu::with('category')
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where('name', 'like', '%'.$request->search.'%');
            })
            ->when($request->filled('category_id'), function ($query) use ($request) {
                $query->where('category_id', $request->category_id);
            })
            ->when($request->input('status') === 'empty', function ($query) {
                $query->where('stock', '<=', 0);
            })
            ->when($request->input('status') === 'low', function ($query) {
                $query->where('stock', '>', 0)->where('stock', '<=', 5);
            })
            ->orderBy('category_id')
            ->orderBy('name')
            ->get();

        $stockStats = [
            'safe' => Menu::where('stock', '>', 5)->count(),
            'low' => Menu::where('stock', '>', 0)->where('stock', '<=', 5)->count(),
            'empty' => Menu::where('stock', '<=', 0)->count(),
            'total' => Menu::count(),
        ];

        $lowestStockMenus = Menu::orderBy('stock')
            ->orderBy('name')
            ->take(8)
            ->get(['name', 'stock']);

        $lowestStockChart = [
            'labels' => $lowestStockMenus->pluck('name')->values()->all(),
            'stocks' => $lowestStockMenus->pluck('stock')->map(fn ($v) => (int) $v)->values()->all(),
        ];

        return view('stocks.index', compact('menus', 'categories', 'stockStats', 'lowestStockChart'));
    }

    public function adjust(Request $request, Menu $menu): RedirectResponse
    {
        $validated = $request->validate([
            'action' => ['required', 'in:add,subtract'],
            'amount' => ['required', 'integer', 'min:1', 'max:99999'],
        ], [
            'action.required' => 'Jenis penyesuaian stok wajib dipilih.',
            'action.in' => 'Jenis penyesuaian stok tidak valid.',
            'amount.required' => 'Jumlah stok wajib diisi.',
            'amount.integer' => 'Jumlah stok harus berupa angka bulat.',
            'amount.min' => 'Jumlah stok minimal 1.',
        ]);

        $amount = (int) $validated['amount'];

        $result = DB::transaction(function () use ($menu, $validated, $amount) {
            $lockedMenu = Menu::whereKey($menu->id)->lockForUpdate()->firstOrFail();

            if ($validated['action'] === 'subtract') {
                if ($amount > $lockedMenu->stock) {
                    return [
                        'error' => "Pengurangan melebihi stok {$lockedMenu->name} saat ini (sisa: {$lockedMenu->stock}).",
                    ];
                }

                $lockedMenu->decrement('stock', $amount);

                return [
                    'success' => "Stok {$lockedMenu->name} berhasil dikurangi sebanyak {$amount}.",
                ];
            }

            $lockedMenu->increment('stock', $amount);

            return [
                'success' => "Stok {$lockedMenu->name} berhasil ditambah sebanyak {$amount}.",
            ];
        });

        if (isset($result['error'])) {
            return back()->with('error', $result['error']);
        }

        return back()->with('success', $result['success']);
    }
}
