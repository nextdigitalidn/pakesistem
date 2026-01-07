<?php

namespace Modules\Repair\Http\Controllers;

use App\BusinessLocation;
use App\Utils\Util;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Repair\Utils\RepairUtil;

class DashboardController extends Controller
{
    /**
     * All Utils instance.
     */
    protected $repairUtil;

    protected $commonUtil;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(RepairUtil $repairUtil, Util $commonUtil)
    {
        $this->repairUtil = $repairUtil;
        $this->commonUtil = $commonUtil;
    }

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        $business_id = request()->session()->get('user.business_id');

        $is_admin = $this->commonUtil->is_admin(auth()->user(), $business_id);
        $is_finance = $this->commonUtil->is_finance(auth()->user(), $business_id);
        $is_it_dev = $this->commonUtil->itDev(auth()->user(), $business_id);
        $isHeadTechnicians = $this->commonUtil->head_technicians(auth()->user(), $business_id);
        $isStoreManager = $this->commonUtil->store_manager(auth()->user(), $business_id);
        $is_superadmin = auth()->user()->can('superadmin');

        if ($is_admin || $is_finance || $is_superadmin || $is_it_dev || $isHeadTechnicians) {
            $job_sheets_by_status = $this->repairUtil->getRepairByStatus($business_id);
            $job_sheets_by_service_staff = $this->repairUtil->getRepairByServiceStaff($business_id);
            $trending_brand_chart = $this->repairUtil->getTrendingRepairBrands($business_id);
            $trending_devices_chart = $this->repairUtil->getTrendingDevices($business_id);
            $trending_dm_chart = $this->repairUtil->getTrendingDeviceModels($business_id);
        } else {
            $all_locations = BusinessLocation::forDropdown($business_id)->toArray();
            foreach ($all_locations as $loc_id => $loc_name) {
                $location_id = $loc_id;
            }
            $job_sheets_by_status = $this->repairUtil->getRepairByStatusByLocations($location_id);
            $job_sheets_by_service_staff = $this->repairUtil->getRepairByServiceStaffByLocation($location_id);
            $trending_brand_chart = $this->repairUtil->getTrendingRepairBrandsByLocation($location_id);
            $trending_devices_chart = $this->repairUtil->getTrendingDevicesByLocation($location_id);
            $trending_dm_chart = $this->repairUtil->getTrendingDeviceModelsByLocation($location_id);
        }

        if (request()->ajax()) {
            $job_sheets_by_service_staff = $this->repairUtil->getRepairByServiceStaff($business_id);
            if (request()->count_all == 1) {
                $all_locations = BusinessLocation::forDropdown($business_id)->toArray();
                foreach ($all_locations as $loc_id => $loc_name) {
                    $location_id = $loc_id;
                }

                if ($is_admin || $is_finance || $is_superadmin || $is_it_dev) {
                    $counData = $this->repairUtil->getRepairByServiceStaffAll($business_id);

                    return datatables($counData)
                        ->make(true);
                } else {
                    $counData = $this->repairUtil->getRepairByServiceStaffAllLocations($location_id);

                    return datatables($counData)
                        ->make(true);
                }

            }
        }

        return view('repair::dashboard.index')
            ->with(compact('job_sheets_by_status', 'job_sheets_by_service_staff', 'trending_devices_chart', 'trending_dm_chart', 'trending_brand_chart'));
    }

    public function countJobsheet()
    {
        $business_id = request()->session()->get('user.business_id');
        $a = $this->repairUtil->getRepairByServiceStaffAll($business_id);

        return $a;
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        return view('repair::create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Show the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function show($id)
    {
        return view('repair::show');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function edit($id)
    {
        return view('repair::edit');
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function destroy($id)
    {
        //
    }
}
