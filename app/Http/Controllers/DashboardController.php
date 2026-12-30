<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\User;
use Carbon\CarbonPeriod;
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

            // Chart: Tren pendapatan & transaksi 30 hari terakhir (slice 7 hari di frontend)
            $start30 = now()->subDays(29)->startOfDay();
            $dailyRaw = Transaction::where('created_at', '>=', $start30)
                ->select(
                    DB::raw('DATE(created_at) as trx_date'),
                    DB::raw('COUNT(*) as trx_count'),
                    DB::raw('SUM(total_amount) as total_revenue')
                )
                ->groupBy('trx_date')
                ->get()
                ->keyBy('trx_date');

            $trendLabels = [];
            $trendFullDates = [];
            $trendRevenue = [];
            $trendCounts = [];
            foreach (CarbonPeriod::create($start30, now()->startOfDay()) as $date) {
                $key = $date->toDateString();
                $row = $dailyRaw->get($key);
                $trendLabels[] = $date->translatedFormat('d M');
                $trendFullDates[] = $date->translatedFormat('l, d F Y');
                $trendRevenue[] = (float) ($row->total_revenue ?? 0);
                $trendCounts[] = (int) ($row->trx_count ?? 0);
            }

            $salesTrend = [
                'labels' => $trendLabels,
                'fullDates' => $trendFullDates,
                'revenue' => $trendRevenue,
                'counts' => $trendCounts,
            ];

            // Chart: Metode pembayaran bulan ini
            $paymentRaw = Transaction::whereYear('created_at', now()->year)
                ->whereMonth('created_at', now()->month)
                ->select('payment_method', DB::raw('COUNT(*) as trx_count'), DB::raw('SUM(total_amount) as total'))
                ->groupBy('payment_method')
                ->get()
                ->keyBy('payment_method');

            $paymentChart = [
                'labels' => ['Tunai (Cash)', 'QRIS'],
                'totals' => [
                    (float) ($paymentRaw->get('cash')->total ?? 0),
                    (float) ($paymentRaw->get('qris')->total ?? 0),
                ],
                'counts' => [
                    (int) ($paymentRaw->get('cash')->trx_count ?? 0),
                    (int) ($paymentRaw->get('qris')->trx_count ?? 0),
                ],
            ];

            // Chart: Penjualan per kategori bulan ini
            $categoryRaw = TransactionItem::join('transactions', 'transaction_items.transaction_id', '=', 'transactions.id')
                ->leftJoin('menus', 'transaction_items.menu_id', '=', 'menus.id')
                ->leftJoin('categories', 'menus.category_id', '=', 'categories.id')
                ->whereYear('transactions.created_at', now()->year)
                ->whereMonth('transactions.created_at', now()->month)
                ->select(
                    DB::raw("COALESCE(categories.name, 'Lainnya') as category_name"),
                    DB::raw('SUM(transaction_items.quantity) as total_qty'),
                    DB::raw('SUM(transaction_items.subtotal) as total_sales')
                )
                ->groupBy('category_name')
                ->orderByDesc('total_sales')
                ->get();

            $categoryChart = [
                'labels' => $categoryRaw->pluck('category_name')->values()->all(),
                'sales' => $categoryRaw->pluck('total_sales')->map(fn ($v) => (float) $v)->values()->all(),
                'qty' => $categoryRaw->pluck('total_qty')->map(fn ($v) => (int) $v)->values()->all(),
            ];

            // Chart: Status stok menu saat ini
            $stockHealth = [
                'safe' => Menu::where('stock', '>', 5)->count(),
                'low' => Menu::where('stock', '>', 0)->where('stock', '<=', 5)->count(),
                'empty' => Menu::where('stock', '<=', 0)->count(),
            ];

            $topMenusChart = [
                'labels' => $topMenus->pluck('menu_name')->values()->all(),
                'qty' => $topMenus->pluck('total_qty')->map(fn ($v) => (int) $v)->values()->all(),
                'sales' => $topMenus->pluck('total_sales')->map(fn ($v) => (float) $v)->values()->all(),
            ];

            return view('dashboard.owner', compact(
                'todayRevenue',
                'todayTransactions',
                'monthRevenue',
                'totalMenus',
                'totalCategories',
                'activeCashiers',
                'recentTransactions',
                'topMenus',
                'salesTrend',
                'paymentChart',
                'categoryChart',
                'stockHealth',
                'topMenusChart'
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

        // Chart: Aktivitas penjualan saya 7 hari terakhir
        $start7 = now()->subDays(6)->startOfDay();
        $myDailyRaw = Transaction::where('user_id', $user->id)
            ->where('created_at', '>=', $start7)
            ->select(
                DB::raw('DATE(created_at) as trx_date'),
                DB::raw('COUNT(*) as trx_count'),
                DB::raw('SUM(total_amount) as total_revenue')
            )
            ->groupBy('trx_date')
            ->get()
            ->keyBy('trx_date');

        $myLabels = [];
        $myFullDates = [];
        $myRevenue = [];
        $myCounts = [];
        foreach (CarbonPeriod::create($start7, now()->startOfDay()) as $date) {
            $key = $date->toDateString();
            $row = $myDailyRaw->get($key);
            $myLabels[] = $date->translatedFormat('D, d M');
            $myFullDates[] = $date->translatedFormat('l, d F Y');
            $myRevenue[] = (float) ($row->total_revenue ?? 0);
            $myCounts[] = (int) ($row->trx_count ?? 0);
        }

        $mySalesTrend = [
            'labels' => $myLabels,
            'fullDates' => $myFullDates,
            'revenue' => $myRevenue,
            'counts' => $myCounts,
        ];

        // Chart: Metode pembayaran transaksi saya hari ini
        $myPaymentRaw = Transaction::where('user_id', $user->id)
            ->whereDate('created_at', $today)
            ->select('payment_method', DB::raw('COUNT(*) as trx_count'), DB::raw('SUM(total_amount) as total'))
            ->groupBy('payment_method')
            ->get()
            ->keyBy('payment_method');

        $myPaymentChart = [
            'labels' => ['Tunai (Cash)', 'QRIS'],
            'totals' => [
                (float) ($myPaymentRaw->get('cash')->total ?? 0),
                (float) ($myPaymentRaw->get('qris')->total ?? 0),
            ],
            'counts' => [
                (int) ($myPaymentRaw->get('cash')->trx_count ?? 0),
                (int) ($myPaymentRaw->get('qris')->trx_count ?? 0),
            ],
        ];

        return view('dashboard.kasir', compact(
            'myTodayRevenue',
            'myTodayTransactions',
            'availableMenus',
            'recentTransactions',
            'mySalesTrend',
            'myPaymentChart'
        ));
    }
}
