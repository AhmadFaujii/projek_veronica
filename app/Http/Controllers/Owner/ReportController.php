<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\User;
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
            'transactions'
        );
    }
}
