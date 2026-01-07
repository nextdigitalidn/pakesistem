<?php

namespace Modules\Commissions\Http\Controllers;

use App\BusinessLocation;
use App\Services\RepairServices;
use App\User;
use App\Utils\BusinessUtil;
use App\Utils\ModuleUtil;
use App\Utils\ProductUtil;
use App\Utils\TransactionUtil;
use App\Utils\Util;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Commissions\Services\ReportServices;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;

class ReportController extends Controller
{
    protected TransactionUtil $transactionUtil;

    protected ProductUtil $productUtil;

    protected ModuleUtil $moduleUtil;

    protected BusinessUtil $businessUtil;

    protected Util $commonUtil;

    protected RepairServices $repairServices;

    protected ReportServices $reportServices;

    public function __construct(
        TransactionUtil $transactionUtil,
        ProductUtil $productUtil,
        ModuleUtil $moduleUtil,
        BusinessUtil $businessUtil,
        Util $commonUtil,
        RepairServices $repairServices,
        ReportServices $reportServices
    ) {
        $this->transactionUtil = $transactionUtil;
        $this->productUtil = $productUtil;
        $this->moduleUtil = $moduleUtil;
        $this->businessUtil = $businessUtil;
        $this->commonUtil = $commonUtil;
        $this->repairServices = $repairServices;
        $this->reportServices = $reportServices;
    }

    /**
     * Display a listing of the resource.
     *
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function index()
    {
        if (! auth()->user()->can('commissions.view')) {
            abort(403, 'Unauthorized action.');
        }

        $business_id = request()->session()->get('user.business_id');
        $isFinance = $this->commonUtil->is_finance(auth()->user(), $business_id);
        $isAdmin = $this->commonUtil->is_admin(auth()->user(), $business_id);
        $isHeadTechnician = $this->commonUtil->head_technicians(auth()->user(), $business_id);

        $business_locations = BusinessLocation::forDropdown($business_id, true);

        $waiters = $this->transactionUtil->serviceStaffDropdown($business_id);

        if (request()->ajax()) {
            return $this->reportServices->getReport();
        }

        $users = User::forDropdown($business_id, true, true);

        return view('commissions::reports.index')
            ->with(compact('business_locations', 'waiters', 'users', 'isFinance', 'isAdmin', 'isHeadTechnician'));
    }

    /**
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function serviceJasa()
    {
        if (! auth()->user()->can('commissions.view')) {
            abort(403, 'Unauthorized action.');
        }

        $business_id = request()->session()->get('user.business_id');
        $isFinance = $this->commonUtil->is_finance(auth()->user(), $business_id);
        $isAdmin = $this->commonUtil->is_admin(auth()->user(), $business_id);
        $isHeadTechnician = $this->commonUtil->head_technicians(auth()->user(), $business_id);

        $business_locations = BusinessLocation::forDropdown($business_id, true);

        $waiters = $this->transactionUtil->serviceStaffDropdown($business_id);

        if (request()->ajax()) {
            return $this->reportServices->getReport();
        }

        $users = User::forDropdown($business_id, true, true);

        return view('commissions::reports.service')
            ->with(compact('business_locations', 'waiters', 'users', 'isFinance', 'isAdmin', 'isHeadTechnician'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Renderable
     */
    public function create()
    {
        return view('commissions::create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Renderable
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Show the specified resource.
     *
     * @param  int  $id
     * @return Renderable
     */
    public function show($id)
    {
        return view('commissions::show');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return Renderable
     */
    public function edit($id)
    {
        return view('commissions::edit');
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  int  $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return Renderable
     */
    public function destroy($id)
    {
        //
    }
}
