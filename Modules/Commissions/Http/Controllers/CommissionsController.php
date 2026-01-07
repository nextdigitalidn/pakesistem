<?php

namespace Modules\Commissions\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Commissions\Services\BusinessServices;
use Modules\Commissions\Services\DashboardServices;

class CommissionsController extends Controller
{
    public BusinessServices $businessService;

    public DashboardServices $dashboardServices;

    public function __construct(BusinessServices $businessService, DashboardServices $dashboardServices)
    {
        $this->businessService = $businessService;
        $this->dashboardServices = $dashboardServices;
    }

    public function index()
    {
        if (! auth()->user()->can('commissions.view')) {
            abort(403, 'Unauthorized action.');
        }
        if (\request()->ajax()) {
            return $this->dashboardServices->dashboardCount();
        }

        return view('commissions::index');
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
