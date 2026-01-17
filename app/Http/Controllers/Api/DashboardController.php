<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\ApiController;
use App\Transaction;
use App\TransactionPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends ApiController
{
    public function stats(Request $request)
    {
        $user = $request->user();
        $businessId = $user->business_id;
        $locationId = $request->get('location_id');
        $today = now()->toDateString();
        
        $query = Transaction::where('business_id', $businessId)
            ->where('type', 'sell')
            ->where('status', 'final')
            ->whereDate('transaction_date', $today);

        if ($locationId) {
            $query->where('location_id', $locationId);
        }

        $totalSales = $query->sum('final_total');
        $transactionCount = $query->count();

        $paymentsToday = TransactionPayment::whereHas('transaction', function ($q) use ($businessId, $locationId, $today) {
            $q->where('business_id', $businessId)
              ->where('type', 'sell')
              ->whereDate('transaction_date', $today);
            if ($locationId) {
                $q->where('location_id', $locationId);
            }
        })->where('amount', '>', 0)->sum('amount');

        $pendingOrders = Transaction::where('business_id', $businessId)
            ->where('type', 'sell')
            ->where('status', 'draft')
            ->whereDate('transaction_date', $today)
            ->count();

        return $this->successResponse([
            'stats' => [
                'total_sales' => (float) $totalSales,
                'transaction_count' => $transactionCount,
                'payments_received' => (float) $paymentsToday,
                'pending_orders' => $pendingOrders,
                'average_transaction' => $transactionCount > 0 ? (float) ($totalSales / $transactionCount) : 0,
            ],
            'date' => $today,
        ], 'Dashboard stats');
    }

    public function salesToday(Request $request)
    {
        $user = $request->user();
        $businessId = $user->business_id;
        $locationId = $request->get('location_id');
        $limit = $request->get('limit', 10);
        $today = now()->toDateString();

        $query = Transaction::where('business_id', $businessId)
            ->where('type', 'sell')
            ->where('status', 'final')
            ->whereDate('transaction_date', $today)
            ->with(['contact', 'location']);

        if ($locationId) {
            $query->where('location_id', $locationId);
        }

        $sales = $query->orderBy('created_at', 'desc')->limit($limit)->get();

        $formattedSales = $sales->map(function ($sale) {
            return [
                'id' => $sale->id,
                'invoice_no' => $sale->invoice_no,
                'customer_name' => $sale->contact->name ?? 'Walk-in Customer',
                'total' => (float) $sale->final_total,
                'payment_status' => $sale->payment_status,
                'time' => $sale->created_at->format('H:i'),
                'location' => $sale->location->name ?? null,
            ];
        });

        return $this->successResponse(['sales' => $formattedSales, 'date' => $today], 'Sales today');
    }

    public function topProducts(Request $request)
    {
        $user = $request->user();
        $businessId = $user->business_id;
        $locationId = $request->get('location_id');
        $limit = $request->get('limit', 5);
        $today = now()->toDateString();

        $query = DB::table('transaction_sell_lines as sl')
            ->join('transactions as t', 'sl.transaction_id', '=', 't.id')
            ->join('products as p', 'sl.product_id', '=', 'p.id')
            ->where('t.business_id', $businessId)
            ->where('t.type', 'sell')
            ->where('t.status', 'final')
            ->whereDate('t.transaction_date', $today);

        if ($locationId) {
            $query->where('t.location_id', $locationId);
        }

        $topProducts = $query->select(
            'p.id', 'p.name', 'p.image',
            DB::raw('SUM(sl.quantity) as total_quantity'),
            DB::raw('SUM(sl.quantity * sl.unit_price_inc_tax) as total_revenue')
        )
        ->groupBy('p.id', 'p.name', 'p.image')
        ->orderBy('total_quantity', 'desc')
        ->limit($limit)
        ->get();

        return $this->successResponse(['products' => $topProducts, 'date' => $today], 'Top products');
    }

    public function recentTransactions(Request $request)
    {
        $user = $request->user();
        $businessId = $user->business_id;
        $locationId = $request->get('location_id');
        $limit = $request->get('limit', 10);

        $query = Transaction::where('business_id', $businessId)
            ->where('type', 'sell')
            ->with(['contact', 'location']);

        if ($locationId) {
            $query->where('location_id', $locationId);
        }

        $transactions = $query->orderBy('created_at', 'desc')->limit($limit)->get();

        $formattedTransactions = $transactions->map(function ($trx) {
            return [
                'id' => $trx->id,
                'invoice_no' => $trx->invoice_no,
                'customer_name' => $trx->contact->name ?? 'Walk-in Customer',
                'total' => (float) $trx->final_total,
                'status' => $trx->status,
                'payment_status' => $trx->payment_status,
                'date' => $trx->created_at->format('Y-m-d H:i:s'),
            ];
        });

        return $this->successResponse(['transactions' => $formattedTransactions], 'Recent transactions');
    }

    public function summary(Request $request)
    {
        $user = $request->user();
        $businessId = $user->business_id;
        $locationId = $request->get('location_id');
        $today = now()->toDateString();
        $yesterday = now()->subDay()->toDateString();

        $todayQuery = Transaction::where('business_id', $businessId)
            ->where('type', 'sell')->where('status', 'final')
            ->whereDate('transaction_date', $today);
        if ($locationId) $todayQuery->where('location_id', $locationId);
        $todaySales = $todayQuery->sum('final_total');
        $todayCount = $todayQuery->count();

        $yesterdayQuery = Transaction::where('business_id', $businessId)
            ->where('type', 'sell')->where('status', 'final')
            ->whereDate('transaction_date', $yesterday);
        if ($locationId) $yesterdayQuery->where('location_id', $locationId);
        $yesterdaySales = $yesterdayQuery->sum('final_total');
        $yesterdayCount = $yesterdayQuery->count();

        $monthQuery = Transaction::where('business_id', $businessId)
            ->where('type', 'sell')->where('status', 'final')
            ->whereYear('transaction_date', now()->year)
            ->whereMonth('transaction_date', now()->month);
        if ($locationId) $monthQuery->where('location_id', $locationId);
        $monthSales = $monthQuery->sum('final_total');
        $monthCount = $monthQuery->count();

        $salesGrowth = $yesterdaySales > 0 ? (($todaySales - $yesterdaySales) / $yesterdaySales) * 100 : 0;

        return $this->successResponse([
            'today' => ['sales' => (float) $todaySales, 'transactions' => $todayCount],
            'yesterday' => ['sales' => (float) $yesterdaySales, 'transactions' => $yesterdayCount],
            'this_month' => ['sales' => (float) $monthSales, 'transactions' => $monthCount],
            'sales_growth' => round($salesGrowth, 2),
        ], 'Dashboard summary');
    }

    public function businessSettings(Request $request)
    {
        $user = $request->user();
        $business = \App\Business::find($user->business_id);

        return $this->successResponse([
            'business' => [
                'id' => $business->id,
                'name' => $business->name,
                'logo' => $business->logo ? asset('uploads/business/' . $business->logo) : null,
                'currency' => $business->currency,
                'currency_symbol' => $business->currency_symbol,
                'timezone' => $business->timezone,
            ],
        ], 'Business settings');
    }

    public function posSettings(Request $request)
    {
        $user = $request->user();
        $business = \App\Business::find($user->business_id);
        $posSettings = empty($business->pos_settings) 
            ? json_decode('{"enable_receipt":1,"recent_transactions":10}', true)
            : json_decode($business->pos_settings, true);

        return $this->successResponse(['pos_settings' => $posSettings], 'POS settings');
    }

    public function taxes(Request $request)
    {
        $user = $request->user();
        $businessId = $user->business_id;
        $taxes = \App\TaxRate::where('business_id', $businessId)->where('is_active', 1)->get();

        return $this->successResponse([
            'taxes' => $taxes->map(function ($tax) {
                return ['id' => $tax->id, 'name' => $tax->name, 'rate' => (float) $tax->amount, 'type' => $tax->amount_type];
            }),
        ], 'Taxes');
    }
}
