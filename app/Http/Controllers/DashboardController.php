<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $today = now()->toDateString();

        if ($user->isOwner()) {
            $todayRevenue = Transaction::whereDate('created_at', $today)->sum('total_amount');
            $todayTransactions = Transaction::whereDate('created_at', $today)->count();
            $monthRevenue = Transaction::whereYear('created_at', now()->year)
                ->whereMonth('created_at', now()->month)
                ->sum('total_amount');
            $totalMenus = Menu::count();
            $totalCategories = Category::count();
            $activeCashiers = User::where('role', 'kasir')->where('is_active', true)->count();

            $recentTransactions = Transaction::with('user')
                ->latest()
                ->paginate(6)
                ->withQueryString();

            $topMenus = TransactionItem::select('menu_name', DB::raw('SUM(quantity) as total_qty'), DB::raw('SUM(subtotal) as total_sales'))
                ->groupBy('menu_name')
                ->orderByDesc('total_qty')
                ->take(5)
                ->get();

            return view('dashboard.owner', compact(
                'todayRevenue',
                'todayTransactions',
                'monthRevenue',
                'totalMenus',
                'totalCategories',
                'activeCashiers',
                'recentTransactions',
                'topMenus'
            ));
        }

        $myTodayRevenue = Transaction::where('user_id', $user->id)
            ->whereDate('created_at', $today)
            ->sum('total_amount');
        $myTodayTransactions = Transaction::where('user_id', $user->id)
            ->whereDate('created_at', $today)
            ->count();
        $availableMenus = Menu::where('is_available', true)->count();

        $recentTransactions = Transaction::with('items')
            ->where('user_id', $user->id)
            ->latest()
            ->paginate(6)
            ->withQueryString();

        return view('dashboard.kasir', compact(
            'myTodayRevenue',
            'myTodayTransactions',
            'availableMenus',
            'recentTransactions'
        ));
    }
}
