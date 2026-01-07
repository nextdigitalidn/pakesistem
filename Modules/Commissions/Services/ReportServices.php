<?php

namespace Modules\Commissions\Services;

use App\Category;
use App\Services\RepairServices;
use App\TransactionSellLine;
use App\Utils\BusinessUtil;
use App\Utils\ModuleUtil;
use App\Utils\ProductUtil;
use App\Utils\TransactionUtil;
use App\Utils\Util;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Modules\Commissions\Entities\ComissionsRepairBusinessLocations;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;

class ReportServices
{
    protected TransactionUtil $transactionUtil;

    protected ProductUtil $productUtil;

    protected ModuleUtil $moduleUtil;

    protected BusinessUtil $businessUtil;

    protected Util $commonUtil;

    public RepairServices $repairServices;

    protected BusinessServices $businessServices;

    public function __construct(
        TransactionUtil $transactionUtil,
        ProductUtil $productUtil,
        ModuleUtil $moduleUtil,
        BusinessUtil $businessUtil,
        Util $commonUtil,
        RepairServices $repairServices,
        BusinessServices $businessServices
    ) {
        $this->transactionUtil = $transactionUtil;
        $this->productUtil = $productUtil;
        $this->moduleUtil = $moduleUtil;
        $this->businessUtil = $businessUtil;
        $this->commonUtil = $commonUtil;
        $this->repairServices = $repairServices;
        $this->businessServices = $businessServices;
    }

    /**
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     * @throws Exception
     */
    public function getReport(): JsonResponse
    {
        $query = $this->queryBuilderReports();
        $query->addSelect(DB::raw('COUNT(SR.id) as return_exists'))
            ->groupBy('transaction_sell_lines.id');

        return datatables()->eloquent($query)
            ->editColumn('product_name', function ($row) {
                $name = $row->product_name;
                if ($row->product_type == 'variable') {
                    $name .= ' - '.$row->product_variation_name.' - '.$row->variation_name;
                }

                return $name;
            })
            ->editColumn(
                'quantity',
                '<span class="display_currency quantity" data-unit="{{$unit}}" data-currency_symbol="false" data-orig-value="{{$quantity}}">{{$quantity}}</span> {{$unit}}'
            )
            ->editColumn(
                'comissions',
                function ($row) use ($query) {
                    $comissionLocation = ComissionsRepairBusinessLocations::where('id', $row->comissions_type_id)->first();
                    $configuration = json_decode($comissionLocation->configuration, true);
                    $categoryIds = collect($configuration['details'])->pluck('category')->unique()->toArray();
                    $subCategoryIds = collect($configuration['details'])->pluck('sub_category')->unique()->toArray();
                    $categories = Category::whereIn('id', $categoryIds)->get()->keyBy('id');
                    $subCategories = Category::whereIn('id', $subCategoryIds)->get()->keyBy('id');
                    $detailsWithNames = collect($configuration['details'])->map(function ($detail) use ($categories, $subCategories) {
                        $category = $categories[$detail['category']] ?? null;
                        $subCategory = $subCategories[$detail['sub_category']] ?? null;
                        $subCategoryName = $subCategory ? $subCategory->name : '-';

                        return [
                            'category_id' => $detail['category'],
                            'category_name' => $category ? $category->name : '-',
                            'sub_category_id' => $detail['sub_category'],
                            'sub_category_name' => $subCategoryName,
                            'percent' => $detail['percent'],
                        ];
                    });
                    // -- start different
                    $cat_name = $row->cat_name;
                    $comissions = 0;
                    $allowedCategories = collect($detailsWithNames)
                        ->pluck('category_name')
                        ->merge(collect($detailsWithNames)->pluck('sub_category_name'))
                        ->unique()
                        ->filter(function ($val) {
                            return $val !== '-';
                        })
                        ->values();
                    $percentValues = collect($detailsWithNames)->filter(function ($detail) use ($cat_name) {
                        return strtolower($detail['category_name']) === strtolower($cat_name)
                            || strtolower($detail['sub_category_name']) === strtolower($cat_name);
                    })->pluck('percent')->values();
                    $percent = $percentValues->first();
                    // -- FIX demo user return 0
                    if ($row->user_id == 132) {
                        $comissions = 0;
                    }
                    $role = $this->moduleUtil->getUserRoleName($row->user_id);
                    if (request()->has('show_jasa')) {
                        $query->where('p.name', 'NOT LIKE', '%Jasa%');
                    }
                    // -- Do start logic in here
                    // -- Breakdown all changes form database
                    if ($role == 'Technician' || $role == 'Head of Technician') {
                        $query->where('repair_status.id', 23);

                        if (! empty($row->return_exists) && str_contains($row->product_name, 'Sell Return')) {
                            $comissions = 0;
                        } else {
                            $checkCommissionsType = $this->businessServices->getBusinessCommissionsStatus($row->comissions_type_id);
                            $checkCommissionsName = ComissionsRepairBusinessLocations::where('id', $row->comissions_type_id)->first();
                            $comissions = ($row->mod_cost * $percent / 100) * $row->qty_tech;

                        }

                        if (request()->has('show_jasa')) {
                            $query->where('p.name', 'NOT LIKE', '%Jasa%');
                        }

                        if (request()->has('jasa')) {
                            $comissions = $row->unit_sale_price - $row->purchase_price;
                        }
                    }

                    //                    if ($role == 'Technician' || $role == 'Head of Technician') {
                    //                        $query->where('repair_status.id', 23);
                    //                        if (!empty($row->return_exists)) {
                    //                            if (str_contains($row->product_name, 'Sell Return')) {
                    //                                $comissions = 0;
                    //                            }
                    //                        }
                    //
                    //                        $checkCommissionsType = $this->businessServices->getBusinessCommissionsStatus($row->comissions_type_id);
                    //                        $checkCommissionsName = ComissionsRepairBusinessLocations::where('id', $row->comissions_type_id)->first();
                    //
                    //
                    //
                    //                        if (!empty($row->user_percentage)) {
                    //                            $comissions = $row->unit_sale_price - $row->purchase_price;
                    //                        }
                    //                        $comissions = ($row->mod_cost * $percent / 100) * $row->qty_tech;
                    //
                    // //                        if (!empty($checkCommissionsType) && $checkCommissionsName->type == 'commission_a') {
                    // //                            $comissions = ($row->mod_cost * $percent / 100) * $row->qty_tech;
                    // //                        } elseif (!empty($checkCommissionsType) && $checkCommissionsName->type == 'commission_b') {
                    // //                            if (!empty($row->user_percentage)) {
                    // //                                $comissions = ($row->prod_price * $row->user_percentage / 100) * $row->qty_tech;
                    // //                            }
                    // //                        } else {
                    // //                            $comissions = ($row->mod_cost * $percent / 100) * $row->qty_tech;
                    // //                            if (!empty($row->user_percentage)) {
                    // //                                $comissions = ($row->prod_price * $row->user_percentage / 100) * $row->qty_tech;
                    // //                            }
                    // //                        }
                    //                    }

                    // return $comissions;

                    return '<span class="display_currency comissions" data-currency_symbol="true" data-orig-value="'.$comissions.'">'.$comissions.'</span>';
                }
            )
            ->editColumn('transaction_date', '{{@format_date($transaction_date)}}')
            ->editColumn('invoice_no', function ($row) {
                $invoice_no = $row->invoice_no;
                if (! empty($row->woocommerce_order_id)) {
                    $invoice_no .= ' <i class="fa fa-light fa-shopping-bag text-primary no-print" title="'.__('lang_v1.synced_from_woocommerce').'"></i>';
                }
                if (! empty($row->return_exists)) {
                    $invoice_no .= ' &nbsp;<small class="label bg-red label-round no-print" title="'.__('lang_v1.some_qty_returned_from_sell').'"><i class="fal fa fa-light fa-undo"></i></small>';
                }
                if (! empty($row->is_recurring)) {
                    $invoice_no .= ' &nbsp;<small class="label bg-red label-round no-print" title="'.__('lang_v1.subscribed_invoice').'"><i class="fal fa fa-light fa-recycle"></i></small>';
                }

                if (! empty($row->recur_parent_id)) {
                    $invoice_no .= ' &nbsp;<small class="label bg-info label-round no-print" title="'.__('lang_v1.subscription_invoice').'"><i class="fal fa fa-light fa-recycle"></i></small>';
                }

                if (! empty($row->is_export)) {
                    $invoice_no .= '</br><small class="label label-default no-print" title="'.__('lang_v1.export').'">'.__('lang_v1.export').'</small>';
                }

                return $invoice_no;
            })
            ->rawColumns(['invoice_no', 'comissions', 'quantity'])
            ->toJson(true);
    }

    public function queryBuilderReports(): \Illuminate\Database\Eloquent\Builder|\Illuminate\Database\Query\Builder
    {
        $business_id = request()->session()->get('user.business_id');
        $query = TransactionSellLine::query()
            ->leftJoin('transactions as t', 't.id', '=', 'transaction_sell_lines.transaction_id')
            ->leftJoin('variations as v', 'transaction_sell_lines.variation_id', '=', 'v.id')
            ->leftJoin('products as p', 'v.product_id', '=', 'p.id')
            ->leftJoin('units as u', 'p.unit_id', '=', 'u.id')
            ->leftJoin('product_variations as pv', 'v.product_variation_id', '=', 'pv.id')
            ->leftJoin('users as ss', 'ss.id', '=', 'transaction_sell_lines.res_service_staff_id')
            ->leftJoin('users as tcs', 'tcs.id', '=', 'transaction_sell_lines.res_service_staff_id_claim')
            ->leftJoin('repair_job_sheets as rjs', 'rjs.id', '=', 't.repair_job_sheet_id')
            ->leftJoin('repair_statuses as repair_status', 'repair_status.id', '=', 'rjs.status_id')
            ->leftJoin('transaction_payments as tp', 'tp.transaction_id', '=', 't.id')
            ->leftjoin(
                'business_locations AS bl',
                't.location_id',
                '=',
                'bl.id'
            )
            ->leftJoin(
                'transactions AS SR',
                't.id',
                '=',
                'SR.return_parent_id'
            )
            ->leftJoin(
                'repair_device_models as rdm',
                'rdm.id',
                '=',
                't.repair_model_id'
            )
            ->leftJoin(
                'categories as cat',
                'cat.id',
                '=',
                'p.sub_category_id'
            )
            ->where('t.business_id', $business_id)
            // ->where('p.name', 'NOT LIKE', '%Jasa%')
            ->where('t.type', 'sell')
            ->where('t.payment_status', 'paid')
            ->whereNotNull('transaction_sell_lines.res_service_staff_id');
        if (request()->has('location_id')) {
            $location_id = request()->get('location_id');

            if (! empty($location_id)) {
                $query->where('t.location_id', $location_id);
            }
        }

        if (request()->show_jasa) {
            $query->where('p.name', 'NOT LIKE', '%Jasa%');
        }

        if (! empty(request()->service_staff_id)) {
            $query->where('transaction_sell_lines.res_service_staff_id', request()->service_staff_id);
        }

        if (! empty(request()->service_staff_id_claim)) {
            $query->Where('transaction_sell_lines.res_service_staff_id_claim', request()->service_staff_id_claim);
        }

        if (! empty(request()->start_date) && ! empty(request()->end_date)) {
            $start = request()->start_date;
            $end = request()->end_date;
            $query->whereDate('t.transaction_date', '>=', $start)
                ->whereDate('t.transaction_date', '<=', $end);
        }

        if (! auth()->user()->can('superadmin') && ! $this->commonUtil->warehouse(auth()->user(), $business_id) && ! $this->commonUtil->is_admin(auth()->user(), $business_id) && ! $this->commonUtil->is_finance(auth()->user(), $business_id) && ! $this->commonUtil->head_technicians(auth()->user(), $business_id)) {
            $query->where('transaction_sell_lines.res_service_staff_id', auth()->user()->id);
            if (! empty(request()->service_staff_id_claim)) {
                $query->where('transaction_sell_lines.res_service_staff_id_claim', auth()->user()->id);
            }
        }

        $query->select(
            ['p.name as product_name',
                'ss.id as user_id',
                'bl.name as business_name',
                'tcs.first_name',
                'p.type as product_type',
                'v.name as variation_name',
                'v.default_purchase_price as mod_cost',
                'v.default_sell_price as mod_price',
                'cat.id as cat_id',
                'cat.name as cat_name',
                'ss.cmmsn_percent as user_percentage',
                'pv.name as product_variation_name',
                'u.short_name as unit',
                't.id as transaction_id',
                'bl.comissions_type_id as comissions_type_id',
                'bl.id as business_location_id',
                'bl.name as business_location',
                't.transaction_date',
                't.invoice_no',
                'rdm.name as device_name',
                'rdm.comissions_backglass as backglass',
                'rdm.comissions_housing_with_flexible as with_flexible',
                'rdm.comissions_housing_without_flexible as without_flexible',
                'rdm.comissions as comissions',
                'rdm.comissions_camera_lens as lens',
                't.res_waiter_id as service_staff_id',
                'transaction_sell_lines.quantity',
                'transaction_sell_lines.quantity as qty_tech',
                'transaction_sell_lines.unit_price_before_discount',
                'transaction_sell_lines.unit_price_before_discount as disc',
                'transaction_sell_lines.line_discount_type',
                'transaction_sell_lines.line_discount_amount',
                'transaction_sell_lines.item_tax',
                'transaction_sell_lines.unit_price_inc_tax',
                'transaction_sell_lines.unit_price_inc_tax as prod_price',
                'transaction_sell_lines.unit_price_inc_tax as ttl_inv',
                'transaction_sell_lines.res_service_staff_id_claim as technicians_claim',
                'rjs.job_sheet_no as jobsheet_no',
                'transaction_sell_lines.unit_price_inc_tax as unit_sale_price',
                'v.default_purchase_price as purchase_price',
                DB::raw('CONCAT(COALESCE(ss.first_name, ""), COALESCE(ss.last_name, "")) as service_staff'),
                DB::raw('CONCAT(COALESCE(tcs.first_name, ""), COALESCE(tcs.last_name, "")) as service_staff_claim'),
                DB::raw('((transaction_sell_lines.quantity - transaction_sell_lines.quantity_returned) * transaction_sell_lines.unit_price_inc_tax) as subtotal'),

            ]
        );

        return $query;
    }
}
