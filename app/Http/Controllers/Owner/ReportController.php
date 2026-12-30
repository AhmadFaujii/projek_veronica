<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\User;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $data = $this->buildReportData($request, paginate: true);

        return view('owner.reports.index', $data);
    }

    public function print(Request $request): View
    {
        $data = $this->buildReportData($request, paginate: false);

        return view('owner.reports.print', $data);
    }

    private function buildReportData(Request $request, bool $paginate = false): array
    {
        $startDate = $request->input('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', now()->toDateString());
        $cashierId = $request->input('user_id');

        $cashiers = User::where('role', 'kasir')->orderBy('name')->get();

        $baseQuery = Transaction::whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)
            ->when($cashierId, fn ($q) => $q->where('user_id', $cashierId));

        $totalRevenue = (clone $baseQuery)->sum('total_amount');
        $totalTransactions = (clone $baseQuery)->count();
        $averageTransaction = $totalTransactions > 0 ? $totalRevenue / $totalTransactions : 0;

        $totalItemsSold = TransactionItem::whereHas('transaction', function ($q) use ($startDate, $endDate, $cashierId) {
            $q->whereDate('created_at', '>=', $startDate)
                ->whereDate('created_at', '<=', $endDate)
                ->when($cashierId, fn ($sub) => $sub->where('user_id', $cashierId));
        })->sum('quantity');

        $paymentBreakdown = (clone $baseQuery)
            ->select('payment_method', DB::raw('COUNT(*) as trx_count'), DB::raw('SUM(total_amount) as total'))
            ->groupBy('payment_method')
            ->get()
            ->keyBy('payment_method');

        $dailySummaryQuery = (clone $baseQuery)
            ->select(
                DB::raw('DATE(created_at) as trx_date'),
                DB::raw('COUNT(*) as trx_count'),
                DB::raw('SUM(total_amount) as total_revenue')
            )
            ->groupBy('trx_date')
            ->orderByDesc('trx_date');

        $dailySummary = $paginate
            ? $dailySummaryQuery->paginate(10, ['*'], 'daily_page')->withQueryString()
            : $dailySummaryQuery->get();

        $topMenus = TransactionItem::whereHas('transaction', function ($q) use ($startDate, $endDate, $cashierId) {
            $q->whereDate('created_at', '>=', $startDate)
                ->whereDate('created_at', '<=', $endDate)
                ->when($cashierId, fn ($sub) => $sub->where('user_id', $cashierId));
        })
            ->select('menu_name', DB::raw('SUM(quantity) as total_qty'), DB::raw('SUM(subtotal) as total_sales'))
            ->groupBy('menu_name')
            ->orderByDesc('total_qty')
            ->take(10)
            ->get();

        $transactions = (clone $baseQuery)
            ->with('user')
            ->latest()
            ->get();

        // Data grafik harian berurutan (mengisi hari tanpa transaksi agar grafik mulus)
        $dailyAsc = (clone $baseQuery)
            ->select(
                DB::raw('DATE(created_at) as trx_date'),
                DB::raw('COUNT(*) as trx_count'),
                DB::raw('SUM(total_amount) as total_revenue')
            )
            ->groupBy('trx_date')
            ->orderBy('trx_date')
            ->get()
            ->keyBy('trx_date');

        $chartLabels = [];
        $chartFullDates = [];
        $chartRevenues = [];
        $chartCounts = [];
        $startCarbon = Carbon::parse($startDate)->startOfDay();
        $endCarbon = Carbon::parse($endDate)->startOfDay();
        if ($startCarbon->lte($endCarbon) && $startCarbon->diffInDays($endCarbon) <= 92) {
            foreach (CarbonPeriod::create($startCarbon, $endCarbon) as $date) {
                $key = $date->toDateString();
                $row = $dailyAsc->get($key);
                $chartLabels[] = $date->translatedFormat('d M');
                $chartFullDates[] = $date->translatedFormat('l, d F Y');
                $chartRevenues[] = (float) ($row->total_revenue ?? 0);
                $chartCounts[] = (int) ($row->trx_count ?? 0);
            }
        } else {
            foreach ($dailyAsc as $key => $row) {
                $d = Carbon::parse($key);
                $chartLabels[] = $d->translatedFormat('d M');
                $chartFullDates[] = $d->translatedFormat('l, d F Y');
                $chartRevenues[] = (float) $row->total_revenue;
                $chartCounts[] = (int) $row->trx_count;
            }
        }

        $chartDaily = [
            'labels' => $chartLabels,
            'fullDates' => $chartFullDates,
            'revenue' => $chartRevenues,
            'counts' => $chartCounts,
        ];

        $chartPayments = [
            'labels' => ['Tunai (Cash)', 'QRIS'],
            'totals' => [
                (float) ($paymentBreakdown->get('cash')->total ?? 0),
                (float) ($paymentBreakdown->get('qris')->total ?? 0),
            ],
            'counts' => [
                (int) ($paymentBreakdown->get('cash')->trx_count ?? 0),
                (int) ($paymentBreakdown->get('qris')->trx_count ?? 0),
            ],
        ];

        $chartTopMenus = [
            'labels' => $topMenus->pluck('menu_name')->values()->all(),
            'qty' => $topMenus->pluck('total_qty')->map(fn ($v) => (int) $v)->values()->all(),
            'sales' => $topMenus->pluck('total_sales')->map(fn ($v) => (float) $v)->values()->all(),
        ];

        $cashierBreakdown = Transaction::whereDate('transactions.created_at', '>=', $startDate)
            ->whereDate('transactions.created_at', '<=', $endDate)
            ->when($cashierId, fn ($q) => $q->where('transactions.user_id', $cashierId))
            ->join('users', 'transactions.user_id', '=', 'users.id')
            ->select(
                'users.name',
                DB::raw('COUNT(transactions.id) as trx_count'),
                DB::raw('SUM(transactions.total_amount) as total_revenue')
            )
            ->groupBy('users.id', 'users.name')
            ->orderByDesc('total_revenue')
            ->get();

        $chartCashiers = [
            'labels' => $cashierBreakdown->pluck('name')->values()->all(),
            'revenue' => $cashierBreakdown->pluck('total_revenue')->map(fn ($v) => (float) $v)->values()->all(),
            'counts' => $cashierBreakdown->pluck('trx_count')->map(fn ($v) => (int) $v)->values()->all(),
        ];

        return compact(
            'startDate',
            'endDate',
            'cashierId',
            'cashiers',
            'totalRevenue',
            'totalTransactions',
            'averageTransaction',
            'totalItemsSold',
            'paymentBreakdown',
            'dailySummary',
            'topMenus',
            'transactions',
            'chartDaily',
            'chartPayments',
            'chartTopMenus',
            'chartCashiers'
        );
    }
}
