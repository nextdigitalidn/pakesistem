<?php

namespace Modules\Repair\Services;

use App\Transaction;
use App\TransactionSellLine;
use Illuminate\Support\Facades\DB;
use Modules\Repair\Entities\JobSheet;

class RevenueAnalyticsService
{
    public function getRevenuePerBranch($business_id, $start_date, $end_date)
    {
        return Transaction::where('transactions.business_id', $business_id)
            ->where('transactions.type', 'sell')
            ->where('transactions.sub_type', 'repair')
            ->whereBetween('transactions.transaction_date', [$start_date, $end_date])
            ->join('business_locations as bl', 'transactions.location_id', '=', 'bl.id')
            ->select(
                'bl.name as branch_name',
                DB::raw('SUM(transactions.final_total) as total_revenue')
            )
            ->groupBy('bl.id', 'bl.name')
            ->get();
    }

    public function getRevenueTrend($business_id, $start_date, $end_date, $location_id = null)
    {
        $query = Transaction::where('transactions.business_id', $business_id)
            ->where('transactions.type', 'sell')
            ->where('transactions.sub_type', 'repair')
            ->whereBetween('transactions.transaction_date', [$start_date, $end_date]);

        if ($location_id) {
            $query->where('transactions.location_id', $location_id);
        }

        return $query->select(
            DB::raw('DATE(transaction_date) as date'),
            DB::raw('SUM(final_total) as revenue')
        )
            ->groupBy('date')
            ->orderBy('date')
            ->get();
    }

    public function getBusyHours($business_id, $start_date, $end_date, $location_id = null)
    {
        $query = JobSheet::where('repair_job_sheets.business_id', $business_id)
            ->whereBetween('repair_job_sheets.created_at', [$start_date.' 00:00:00', $end_date.' 23:59:59']);

        if ($location_id) {
            $query->where('repair_job_sheets.location_id', $location_id);
        }

        $devicesByHour = $query->select(
            DB::raw('HOUR(created_at) as hour'),
            DB::raw('COUNT(*) as total_devices')
        )
            ->groupBy('hour')
            ->get()
            ->mapWithKeys(function ($item) {
                return [$item->hour => $item->total_devices];
            });

        // Get transactions by hour
        $transQuery = Transaction::where('transactions.business_id', $business_id)
            ->where('transactions.type', 'sell')
            ->where('transactions.sub_type', 'repair')
            ->whereBetween('transactions.transaction_date', [$start_date, $end_date]);

        if ($location_id) {
            $transQuery->where('transactions.location_id', $location_id);
        }

        $transactionsByHour = $transQuery->select(
            DB::raw('HOUR(transaction_date) as hour'),
            DB::raw('COUNT(*) as total_transactions')
        )
            ->groupBy('hour')
            ->get()
            ->mapWithKeys(function ($item) {
                return [$item->hour => $item->total_transactions];
            });

        // Merge data
        $result = collect();
        for ($i = 0; $i < 24; $i++) {
            $result->push([
                'hour' => $i,
                'total_devices' => $devicesByHour->get($i, 0),
                'total_transactions' => $transactionsByHour->get($i, 0),
            ]);
        }

        return $result;
    }

    public function getBrandDistribution($business_id, $start_date, $end_date, $location_id = null)
    {
        $query = JobSheet::where('repair_job_sheets.business_id', $business_id)
            ->whereBetween('repair_job_sheets.created_at', [$start_date.' 00:00:00', $end_date.' 23:59:59'])
            ->join('brands as b', 'repair_job_sheets.brand_id', '=', 'b.id');

        if ($location_id) {
            $query->where('repair_job_sheets.location_id', $location_id);
        }

        return $query->select(
            'b.name as brand_name',
            DB::raw('COUNT(*) as total')
        )
            ->groupBy('b.id', 'b.name')
            ->orderByDesc('total')
            ->get();
    }

    public function getBestSellers($business_id, $start_date, $end_date, $location_id = null)
    {
        $query = TransactionSellLine::query()
            ->join('transactions as t', 'transaction_sell_lines.transaction_id', '=', 't.id')
            ->join('products as p', 'transaction_sell_lines.product_id', '=', 'p.id')
            ->where('t.business_id', $business_id)
            ->where('t.type', 'sell')
            ->where('t.sub_type', 'repair')
            ->where('p.name', 'not like', '%Jasa%')
            ->where('p.name', 'not like', '%Hadiah%')
            ->whereBetween('t.transaction_date', [$start_date, $end_date]);

        if ($location_id) {
            $query->where('t.location_id', $location_id);
        }

        $results = $query->select(
            'p.name as product_name',
            DB::raw('SUM(transaction_sell_lines.quantity) as total_sold')
        )
            ->groupBy('p.id', 'p.name')
            ->orderByDesc('total_sold')
            ->limit(10)
            ->get(); // <-- GET dulu

        // Baru map setelah get()
        return $results->map(function ($item) {
            $item->product_name = strlen($item->product_name) > 20
                ? substr($item->product_name, 0, 20).'...'
                : $item->product_name;

            return $item;
        });
    }
}
