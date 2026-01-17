<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\ApiController;
use App\Transaction;
use App\TransactionSellLine;
use App\TransactionPayment;
use App\Contact;
use App\Product;
use App\BusinessLocation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ReportController extends ApiController
{
    /**
     * Get sales report
     * GET /api/android/v1/reports/sales
     */
    public function sales(Request $request)
    {
        $user = $request->user();
        $businessId = $user->business_id;
        $locationId = $request->get('location_id');
        $startDate = $request->get('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->get('end_date', now()->toDateString());

        $query = Transaction::where('business_id', $businessId)
            ->where('type', 'sell')
            ->where('status', 'final')
            ->whereBetween('transaction_date', [$startDate, $endDate]);

        if ($locationId) {
            $query->where('location_id', $locationId);
        }

        $totalSales = $query->sum('final_total');
        $transactionCount = $query->count();
        $totalTax = $query->sum('tax_amount');
        $totalDiscount = $query->sum('discount_amount');

        // Payment summary
        $paymentSummary = TransactionPayment::whereHas('transaction', function ($q) use ($businessId, $locationId, $startDate, $endDate) {
                $q->where('business_id', $businessId)
                  ->where('type', 'sell')
                  ->where('status', 'final')
                  ->whereBetween('transaction_date', [$startDate, $endDate]);
                if ($locationId) {
                    $q->where('location_id', $locationId);
                }
            })
            ->select('method', DB::raw('SUM(amount) as total'))
            ->groupBy('method')
            ->get();

        return $this->successResponse([
            'period' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
            ],
            'summary' => [
                'total_sales' => (float) $totalSales,
                'transaction_count' => $transactionCount,
                'average_transaction' => $transactionCount > 0 ? (float) ($totalSales / $transactionCount) : 0,
                'total_tax' => (float) $totalTax,
                'total_discount' => (float) $totalDiscount,
            ],
            'payment_methods' => $paymentSummary->map(function ($item) {
                return [
                    'method' => $item->method,
                    'total' => (float) $item->total,
                ];
            }),
        ], 'Sales report');
    }

    /**
     * Get daily sales report
     * GET /api/android/v1/reports/sales/daily
     */
    public function dailySales(Request $request)
    {
        $user = $request->user();
        $businessId = $user->business_id;
        $locationId = $request->get('location_id');
        $startDate = $request->get('start_date', now()->subDays(30)->toDateString());
        $endDate = $request->get('end_date', now()->toDateString());

        $query = Transaction::where('business_id', $businessId)
            ->where('type', 'sell')
            ->where('status', 'final')
            ->whereBetween('transaction_date', [$startDate, $endDate]);

        if ($locationId) {
            $query->where('location_id', $locationId);
        }

        $dailyData = $query->select(
            DB::raw('DATE(transaction_date) as date'),
            DB::raw('COUNT(*) as transactions'),
            DB::raw('SUM(final_total) as total'),
            DB::raw('SUM(tax_amount) as tax'),
            DB::raw('SUM(discount_amount) as discount')
        )
        ->groupBy(DB::raw('DATE(transaction_date)'))
        ->orderBy('date', 'asc')
        ->get();

        return $this->successResponse([
            'period' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
            ],
            'daily' => $dailyData->map(function ($item) {
                return [
                    'date' => $item->date,
                    'transactions' => $item->transactions,
                    'total' => (float) $item->total,
                    'tax' => (float) $item->tax,
                    'discount' => (float) $item->discount,
                    'average' => $item->transactions > 0 ? (float) ($item->total / $item->transactions) : 0,
                ];
            }),
        ], 'Daily sales report');
    }

    /**
     * Get weekly sales report
     * GET /api/android/v1/reports/sales/weekly
     */
    public function weeklySales(Request $request)
    {
        $user = $request->user();
        $businessId = $user->business_id;
        $locationId = $request->get('location_id');
        $weeks = $request->get('weeks', 12);

        $startDate = now()->subWeeks($weeks)->startOfWeek()->toDateString();
        $endDate = now()->toDateString();

        $query = Transaction::where('business_id', $businessId)
            ->where('type', 'sell')
            ->where('status', 'final')
            ->whereBetween('transaction_date', [$startDate, $endDate]);

        if ($locationId) {
            $query->where('location_id', $locationId);
        }

        $weeklyData = $query->select(
            DB::raw('YEARWEEK(transaction_date, 1) as week'),
            DB::raw('MIN(DATE(transaction_date)) as week_start'),
            DB::raw('MAX(DATE(transaction_date)) as week_end'),
            DB::raw('COUNT(*) as transactions'),
            DB::raw('SUM(final_total) as total')
        )
        ->groupBy(DB::raw('YEARWEEK(transaction_date, 1)'))
        ->orderBy('week', 'asc')
        ->get();

        return $this->successResponse([
            'period' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
            ],
            'weekly' => $weeklyData->map(function ($item) {
                return [
                    'week' => $item->week,
                    'week_start' => $item->week_start,
                    'week_end' => $item->week_end,
                    'transactions' => $item->transactions,
                    'total' => (float) $item->total,
                    'average' => $item->transactions > 0 ? (float) ($item->total / $item->transactions) : 0,
                ];
            }),
        ], 'Weekly sales report');
    }

    /**
     * Get monthly sales report
     * GET /api/android/v1/reports/sales/monthly
     */
    public function monthlySales(Request $request)
    {
        $user = $request->user();
        $businessId = $user->business_id;
        $locationId = $request->get('location_id');
        $months = $request->get('months', 12);

        $startDate = now()->subMonths($months)->startOfMonth()->toDateString();
        $endDate = now()->toDateString();

        $query = Transaction::where('business_id', $businessId)
            ->where('type', 'sell')
            ->where('status', 'final')
            ->whereBetween('transaction_date', [$startDate, $endDate]);

        if ($locationId) {
            $query->where('location_id', $locationId);
        }

        $monthlyData = $query->select(
            DB::raw('DATE_FORMAT(transaction_date, "%Y-%m") as month'),
            DB::raw('COUNT(*) as transactions'),
            DB::raw('SUM(final_total) as total'),
            DB::raw('SUM(tax_amount) as tax'),
            DB::raw('SUM(discount_amount) as discount')
        )
        ->groupBy(DB::raw('DATE_FORMAT(transaction_date, "%Y-%m")'))
        ->orderBy('month', 'asc')
        ->get();

        return $this->successResponse([
            'period' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
            ],
            'monthly' => $monthlyData->map(function ($item) {
                return [
                    'month' => $item->month,
                    'transactions' => $item->transactions,
                    'total' => (float) $item->total,
                    'tax' => (float) $item->tax,
                    'discount' => (float) $item->discount,
                    'average' => $item->transactions > 0 ? (float) ($item->total / $item->transactions) : 0,
                ];
            }),
        ], 'Monthly sales report');
    }

    /**
     * Get products report
     * GET /api/android/v1/reports/products
     */
    public function products(Request $request)
    {
        $user = $request->user();
        $businessId = $user->business_id;
        $locationId = $request->get('location_id');
        $startDate = $request->get('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->get('end_date', now()->toDateString());
        $limit = $request->get('limit', 20);

        $query = DB::table('transaction_sell_lines as sl')
            ->join('transactions as t', 'sl.transaction_id', '=', 't.id')
            ->join('products as p', 'sl.product_id', '=', 'p.id')
            ->where('t.business_id', $businessId)
            ->where('t.type', 'sell')
            ->where('t.status', 'final')
            ->whereBetween('t.transaction_date', [$startDate, $endDate]);

        if ($locationId) {
            $query->where('t.location_id', $locationId);
        }

        $topProducts = $query->select(
            'p.id',
            'p.name',
            'p.sku',
            DB::raw('SUM(sl.quantity) as total_quantity'),
            DB::raw('SUM(sl.sub_total) as total_revenue')
        )
        ->groupBy('p.id', 'p.name', 'p.sku')
        ->orderBy('total_quantity', 'desc')
        ->limit($limit)
        ->get();

        // Get bottom products (least sold)
        $bottomProducts = $query->select(
            'p.id',
            'p.name',
            'p.sku',
            DB::raw('SUM(sl.quantity) as total_quantity'),
            DB::raw('SUM(sl.sub_total) as total_revenue')
        )
        ->groupBy('p.id', 'p.name', 'p.sku')
        ->orderBy('total_quantity', 'asc')
        ->limit($limit)
        ->get();

        return $this->successResponse([
            'period' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
            ],
            'top_products' => $topProducts->map(function ($item) {
                return [
                    'id' => $item->id,
                    'name' => $item->name,
                    'sku' => $item->sku,
                    'quantity_sold' => (float) $item->total_quantity,
                    'revenue' => (float) $item->total_revenue,
                ];
            }),
            'bottom_products' => $bottomProducts->map(function ($item) {
                return [
                    'id' => $item->id,
                    'name' => $item->name,
                    'sku' => $item->sku,
                    'quantity_sold' => (float) $item->total_quantity,
                    'revenue' => (float) $item->total_revenue,
                ];
            }),
        ], 'Products report');
    }

    /**
     * Get customers report
     * GET /api/android/v1/reports/customers
     */
    public function customers(Request $request)
    {
        $user = $request->user();
        $businessId = $user->business_id;
        $locationId = $request->get('location_id');
        $startDate = $request->get('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->get('end_date', now()->toDateString());
        $limit = $request->get('limit', 20);

        $query = Transaction::where('business_id', $businessId)
            ->where('type', 'sell')
            ->where('status', 'final')
            ->whereBetween('transaction_date', [$startDate, $endDate])
            ->whereNotNull('contact_id');

        if ($locationId) {
            $query->where('location_id', $locationId);
        }

        $topCustomers = $query->with('contact')
            ->select('contact_id', DB::raw('COUNT(*) as transactions'), DB::raw('SUM(final_total) as total'))
            ->groupBy('contact_id')
            ->orderBy('total', 'desc')
            ->limit($limit)
            ->get();

        return $this->successResponse([
            'period' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
            ],
            'top_customers' => $topCustomers->map(function ($item) {
                return [
                    'id' => $item->contact_id,
                    'name' => $item->contact->name ?? 'Unknown',
                    'transactions' => $item->transactions,
                    'total_sales' => (float) $item->total,
                ];
            }),
        ], 'Customers report');
    }

    /**
     * Get payments report
     * GET /api/android/v1/reports/payments
     */
    public function payments(Request $request)
    {
        $user = $request->user();
        $businessId = $user->business_id;
        $locationId = $request->get('location_id');
        $startDate = $request->get('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->get('end_date', now()->toDateString());

        $query = TransactionPayment::whereHas('transaction', function ($q) use ($businessId, $locationId, $startDate, $endDate) {
                $q->where('business_id', $businessId)
                  ->whereBetween('paid_on', [$startDate, $endDate]);
            });

        if ($locationId) {
            $query->whereHas('transaction', function ($q) use ($locationId) {
                $q->where('location_id', $locationId);
            });
        }

        $totalReceived = $query->where('amount', '>', 0)->sum('amount');
        $totalRefunds = abs($query->where('amount', '<', 0)->sum('amount'));

        $byMethod = $query->where('amount', '>', 0)
            ->select('method', DB::raw('SUM(amount) as total'))
            ->groupBy('method')
            ->get();

        $dailyPayments = $query->select(
            DB::raw('DATE(paid_on) as date'),
            DB::raw('SUM(CASE WHEN amount > 0 THEN amount ELSE 0 END) as received'),
            DB::raw('SUM(CASE WHEN amount < 0 THEN ABS(amount) ELSE 0 END) as refunded')
        )
        ->whereBetween('paid_on', [$startDate, $endDate])
        ->groupBy(DB::raw('DATE(paid_on)'))
        ->orderBy('date', 'asc')
        ->get();

        return $this->successResponse([
            'period' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
            ],
            'summary' => [
                'total_received' => (float) $totalReceived,
                'total_refunds' => (float) $totalRefunds,
                'net_revenue' => (float) ($totalReceived - $totalRefunds),
            ],
            'by_method' => $byMethod->map(function ($item) {
                return [
                    'method' => $item->method,
                    'total' => (float) $item->total,
                ];
            }),
            'daily' => $dailyPayments->map(function ($item) {
                return [
                    'date' => $item->date,
                    'received' => (float) $item->received,
                    'refunded' => (float) $item->refunded,
                    'net' => (float) ($item->received - $item->refunded),
                ];
            }),
        ], 'Payments report');
    }

    /**
     * Get profit/loss report
     * GET /api/android/v1/reports/profit-loss
     */
    public function profitLoss(Request $request)
    {
        $user = $request->user();
        $businessId = $user->business_id;
        $locationId = $request->get('location_id');
        $startDate = $request->get('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->get('end_date', now()->toDateString());

        // Calculate total revenue from sales
        $revenueQuery = Transaction::where('business_id', $businessId)
            ->where('type', 'sell')
            ->where('status', 'final')
            ->whereBetween('transaction_date', [$startDate, $endDate]);

        if ($locationId) {
            $revenueQuery->where('location_id', $locationId);
        }

        $totalRevenue = $revenueQuery->sum('final_total');
        $totalTax = $revenueQuery->sum('tax_amount');
        $totalDiscount = $revenueQuery->sum('discount_amount');

        // Calculate cost of goods sold
        $cogsQuery = DB::table('transaction_sell_lines as sl')
            ->join('transactions as t', 'sl.transaction_id', '=', 't.id')
            ->where('t.business_id', $businessId)
            ->where('t.type', 'sell')
            ->where('t.status', 'final')
            ->whereBetween('t.transaction_date', [$startDate, $endDate]);

        if ($locationId) {
            $cogsQuery->where('t.location_id', $locationId);
        }

        $cogs = $cogsQuery->sum(DB::raw('sl.quantity * sl.purchase_price'));

        // Calculate expenses (simplified - you'd need to implement actual expense tracking)
        $expenses = 0;

        $grossProfit = $totalRevenue - $totalTax - $cogs;
        $netProfit = $grossProfit - $expenses;

        return $this->successResponse([
            'period' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
            ],
            'summary' => [
                'total_revenue' => (float) $totalRevenue,
                'total_tax' => (float) $totalTax,
                'total_discount' => (float) $totalDiscount,
                'cost_of_goods_sold' => (float) $cogs,
                'expenses' => (float) $expenses,
                'gross_profit' => (float) $grossProfit,
                'net_profit' => (float) $netProfit,
                'profit_margin' => $totalRevenue > 0 ? ($netProfit / $totalRevenue) * 100 : 0,
            ],
        ], 'Profit & Loss report');
    }

    /**
     * Get dashboard summary for reports
     * GET /api/android/v1/reports/dashboard
     */
    public function dashboard(Request $request)
    {
        $user = $request->user();
        $businessId = $user->business_id;
        $locationId = $request->get('location_id');

        $today = now()->toDateString();
        $thisMonth = now()->startOfMonth()->toDateString();
        $thisMonthEnd = now()->toDateString();
        $lastMonth = now()->subMonth()->startOfMonth()->toDateString();
        $lastMonthEnd = now()->subMonth()->endOfMonth()->toDateString();

        // Today's sales
        $todayQuery = Transaction::where('business_id', $businessId)
            ->where('type', 'sell')
            ->where('status', 'final')
            ->whereDate('transaction_date', $today);
        
        if ($locationId) $todayQuery->where('location_id', $locationId);
        $todaySales = $todayQuery->sum('final_total');
        $todayTransactions = $todayQuery->count();

        // This month sales
        $monthQuery = Transaction::where('business_id', $businessId)
            ->where('type', 'sell')
            ->where('status', 'final')
            ->whereBetween('transaction_date', [$thisMonth, $thisMonthEnd]);
        
        if ($locationId) $monthQuery->where('location_id', $locationId);
        $monthSales = $monthQuery->sum('final_total');
        $monthTransactions = $monthQuery->count();

        // Last month sales
        $lastMonthQuery = Transaction::where('business_id', $businessId)
            ->where('type', 'sell')
            ->where('status', 'final')
            ->whereBetween('transaction_date', [$lastMonth, $lastMonthEnd]);
        
        if ($locationId) $lastMonthQuery->where('location_id', $locationId);
        $lastMonthSales = $lastMonthQuery->sum('final_total');

        // Calculate growth
        $monthGrowth = $lastMonthSales > 0 ? (($monthSales - $lastMonthSales) / $lastMonthSales) * 100 : 0;

        // Top selling products today
        $topProducts = DB::table('transaction_sell_lines as sl')
            ->join('transactions as t', 'sl.transaction_id', '=', 't.id')
            ->join('products as p', 'sl.product_id', '=', 'p.id')
            ->where('t.business_id', $businessId)
            ->where('t.type', 'sell')
            ->where('t.status', 'final')
            ->whereDate('t.transaction_date', $today);
        
        if ($locationId) $topProducts->where('t.location_id', $locationId);

        $topProducts = $topProducts->select(
            'p.id', 'p.name',
            DB::raw('SUM(sl.quantity) as qty'),
            DB::raw('SUM(sl.sub_total) as total')
        )
        ->groupBy('p.id', 'p.name')
        ->orderBy('total', 'desc')
        ->limit(5)
        ->get();

        return $this->successResponse([
            'today' => [
                'sales' => (float) $todaySales,
                'transactions' => $todayTransactions,
            ],
            'this_month' => [
                'sales' => (float) $monthSales,
                'transactions' => $monthTransactions,
            ],
            'growth' => [
                'monthly' => round($monthGrowth, 2),
            ],
            'top_products' => $topProducts->map(function ($item) {
                return [
                    'id' => $item->id,
                    'name' => $item->name,
                    'quantity' => (float) $item->qty,
                    'total' => (float) $item->total,
                ];
            }),
        ], 'Dashboard report summary');
    }
}

