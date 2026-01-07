<?php

namespace Modules\Commissions\Http\Controllers;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Commissions\Services\BusinessServices;
use Yajra\DataTables\Exceptions\Exception;

class BusinessLocationController extends Controller
{
    public BusinessServices $businessService;

    public function __construct(BusinessServices $businessService)
    {
        $this->businessService = $businessService;
    }

    /**
     * Display a listing of the resource.
     *
     * @throws Exception
     */
    public function index()
    {
        if (! auth()->user()->can('business_settings.access')) {
            abort(403, 'Unauthorized action.');
        }
        if (request()->ajax()) {
            return $this->businessService->datatableBusinessLocations();
        }

        return view('commissions::businessLocations.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Renderable
     */
    public function create()
    {
        $comissions = $this->businessService->getCommissionsType()['type'];
        $category = $this->businessService->getCategoryAndSubCategory()['category'];
        $subCategory = $this->businessService->getCategoryAndSubCategory()['sub_category'];
        $businessLocation = $this->businessService->getBusinessLocation();

        return view('commissions::businessLocations.create', compact(
            'comissions', 'category', 'subCategory', 'businessLocation'
        ));

    }

    /**
     * Store a newly created resource in storage.
     *
     * @return array
     */
    public function store(Request $request)
    {
        return $this->businessService->saveComissions($request);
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
