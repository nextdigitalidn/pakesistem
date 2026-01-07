<?php

namespace Modules\Repair\Http\Controllers;

use App\BusinessLocation;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Repair\Services\ChartDataService;
use Modules\Repair\Services\RevenueAnalyticsService;
use Modules\Repair\Services\TechnicianAnalyticsService;

class AnalyticsController extends Controller
{
    protected $revenueService;

    protected $technicianService;

    protected $chartService;

    public function __construct(
        RevenueAnalyticsService $revenueService,
        TechnicianAnalyticsService $technicianService,
        ChartDataService $chartService
    ) {
        $this->revenueService = $revenueService;
        $this->technicianService = $technicianService;
        $this->chartService = $chartService;
    }

    public function index(Request $request)
    {
        $business_id = $request->session()->get('user.business_id');

        // Get filter parameters
        $start_date = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $end_date = $request->get('end_date', now()->format('Y-m-d'));
        $location_id = $request->get('location_id', null);

        // Get locations for dropdown
        $locations = BusinessLocation::forDropdown($business_id, true);

        // 1. Revenue Per Branch (Pie Chart)
        $revenuePerBranch = $this->revenueService->getRevenuePerBranch($business_id, $start_date, $end_date);

        // Format labels with rupiah
        $formattedRevenuePerBranch = $revenuePerBranch->map(function ($item) {
            return [
                'branch_name' => $item->branch_name,
                'total_revenue' => $item->total_revenue,
                'original_name' => $item->branch_name,
            ];
        });

        $revenuePerBranchChart = $this->chartService->createPieChart(
            $formattedRevenuePerBranch,
            'branch_name',
            'total_revenue',
            'Revenue per Cabang',
        );

        // 2. Revenue Trend (Line Chart)
        $revenueTrend = $this->revenueService->getRevenueTrend($business_id, $start_date, $end_date, $location_id);
        $revenueTrendChart = $this->chartService->createLineChart(
            $revenueTrend,
            'date',
            'revenue',
            'Trend Revenue',
            false
        );

        // 3. Busy Hours (Bar Chart)
        $busyHours = $this->revenueService->getBusyHours($business_id, $start_date, $end_date, $location_id);
        $busyHoursChart = $this->chartService->createBarChart(
            $busyHours,
            'hour',
            ['total_devices', 'total_transactions'],
            'Jam Sibuk',
            false
        );

        // 4. Brand Distribution (Pie Chart)
        $brandDistribution = $this->revenueService->getBrandDistribution($business_id, $start_date, $end_date, $location_id);
        $brandDistributionChart = $this->chartService->createPieChart(
            $brandDistribution,
            'brand_name',
            'total',
            'Komposisi Brand HP',
            false
        );

        // 5. Best Sellers (Bar Chart)
        $bestSellers = $this->revenueService->getBestSellers($business_id, $start_date, $end_date, $location_id);
        $bestSellersChart = $this->chartService->createBarChart(
            $bestSellers,
            'product_name',
            'total_sold',
            'Best Seller',
            false
        );

        // 6. Technician Performance per Branch (Line Chart)
        $technicianPerformance = $this->technicianService->getTechnicianPerformancePerBranch($business_id, $start_date, $end_date);
        $technicianPerformanceChart = $this->chartService->createMultiLineChart(
            $technicianPerformance,
            'branch_name',
            'technicians',
            'Performa Teknisi per Cabang',
            false
        );

        return view('repair::analytics.dashboard', compact(
            'locations',
            'start_date',
            'end_date',
            'location_id',
            'revenuePerBranchChart',
            'revenueTrendChart',
            'busyHoursChart',
            'brandDistributionChart',
            'bestSellersChart',
            'technicianPerformanceChart',
            'technicianPerformance'
        ));
    }

    public function getAnalyticsData(Request $request)
    {
        // AJAX endpoint for dynamic chart updates
        $business_id = $request->session()->get('user.business_id');
        $start_date = $request->get('start_date');
        $end_date = $request->get('end_date');
        $location_id = $request->get('location_id');

        return response()->json([
            'revenue_per_branch' => $this->revenueService->getRevenuePerBranch($business_id, $start_date, $end_date),
            'revenue_trend' => $this->revenueService->getRevenueTrend($business_id, $start_date, $end_date, $location_id),
            'busy_hours' => $this->revenueService->getBusyHours($business_id, $start_date, $end_date, $location_id),
            'brand_distribution' => $this->revenueService->getBrandDistribution($business_id, $start_date, $end_date, $location_id),
            'best_sellers' => $this->revenueService->getBestSellers($business_id, $start_date, $end_date, $location_id),
            'technician_performance' => $this->technicianService->getTechnicianPerformancePerBranch($business_id, $start_date, $end_date),
        ]);
    }
}
