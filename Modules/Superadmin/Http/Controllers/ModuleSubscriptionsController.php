<?php

namespace Modules\Superadmin\Http\Controllers;

use App\Utils\BusinessUtil;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Modules\Superadmin\Entities\ModulePrice;
use Modules\Superadmin\Entities\ModuleSubscription;
use Yajra\DataTables\Facades\DataTables;

class ModuleSubscriptionsController extends BaseController
{
    protected $businessUtil;

    /**
     * Constructor
     *
     * @return void
     */
    public function __construct(BusinessUtil $businessUtil)
    {
        $this->businessUtil = $businessUtil;
    }

    /**
     * Display a listing of module subscriptions.
     *
     * @return Response
     */
    public function index()
    {
        if (! auth()->user()->can('superadmin')) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {
            $module_subscriptions = ModuleSubscription::leftJoin('business', 'module_subscriptions.business_id', '=', 'business.id')
                ->leftJoin('module_prices', function($join) {
                    $join->on('module_subscriptions.module_name', '=', 'module_prices.module_name')
                         ->where('module_prices.is_active', 1);
                })
                ->select(
                    'module_subscriptions.id',
                    DB::raw('COALESCE(business.name, "N/A") as business_name'),
                    'module_subscriptions.module_name',
                    'module_prices.module_display_name',
                    'module_subscriptions.status',
                    'module_subscriptions.created_at',
                    'module_subscriptions.start_date',
                    'module_subscriptions.end_date',
                    'module_subscriptions.paid_via',
                    'module_subscriptions.payment_transaction_id',
                    DB::raw('COALESCE(module_prices.price, module_subscriptions.price, 0) as price')
                );

            if (! empty(request()->input('status'))) {
                $module_subscriptions->where('module_subscriptions.status', request()->input('status'));
            }
            if (! empty(request()->input('module_name'))) {
                $module_subscriptions->where('module_subscriptions.module_name', request()->input('module_name'));
            }

            if (! empty(request()->start_date) && ! empty(request()->end_date)) {
                $start = request()->start_date;
                $end = request()->end_date;
                $module_subscriptions->whereDate('module_subscriptions.created_at', '>=', $start)
                    ->whereDate('module_subscriptions.created_at', '<=', $end);
            }

            $datatable = DataTables::of($module_subscriptions)
                ->addColumn(
                    'action',
                    function ($row) {
                        $html = '';
                        
                        if ($row->status == 'waiting') {
                            $html .= '<button data-href="'.route('module-subscriptions.approve', [$row->id]).'" class="btn btn-success btn-xs approve_subscription" data-toggle="tooltip" title="Approve">
                                        <i class="fa fa-check"></i> Approve
                                      </button> ';
                            $html .= '<button data-href="'.route('module-subscriptions.decline', [$row->id]).'" class="btn btn-danger btn-xs decline_subscription" data-toggle="tooltip" title="Decline">
                                        <i class="fa fa-times"></i> Decline
                                      </button>';
                        } else {
                            $html .= '<span class="label bg-gray">No Action</span>';
                        }
                        
                        return $html;
                    }
                )
                ->editColumn('business_name', function ($row) {
                    return $row->business_name ?? '-';
                })
                ->editColumn('created_at', function ($row) {
                    return !empty($row->created_at) ? Carbon::parse($row->created_at)->format('d/m/Y H:i') : '-';
                })
                ->editColumn('start_date', function ($row) {
                    return !empty($row->start_date) ? Carbon::parse($row->start_date)->format('d/m/Y') : '-';
                })
                ->editColumn('end_date', function ($row) {
                    return !empty($row->end_date) ? Carbon::parse($row->end_date)->format('d/m/Y') : '-';
                })
                ->editColumn(
                    'status',
                    function ($row) {
                        if ($row->status == 'approved') {
                            return '<span class="label bg-green">'.__('superadmin::lang.approved').'</span>';
                        } elseif ($row->status == 'waiting') {
                            return '<span class="label bg-yellow">'.__('superadmin::lang.waiting').'</span>';
                        } elseif ($row->status == 'declined') {
                            return '<span class="label bg-red">'.__('superadmin::lang.declined').'</span>';
                        } else {
                            return '<span class="label bg-gray">'.($row->status ?? '-').'</span>';
                        }
                    }
                )
                ->editColumn(
                    'paid_via',
                    function ($row) {
                        if ($row->paid_via == 'offline') {
                            return '<span class="label bg-info"><i class="fa fa-money-bill-wave"></i> Transfer Manual</span>';
                        } else {
                            return '<span class="label bg-primary">'.ucfirst($row->paid_via ?? '-').'</span>';
                        }
                    }
                )
                ->editColumn(
                    'price',
                    function ($row) {
                        if ($row->price) {
                            return '<span class="display_currency" data-currency_symbol="true">'.$row->price.'</span>';
                        }
                        return '-';
                    }
                )
                ->editColumn('module_display_name', function ($row) {
                    return $row->module_display_name ?? $row->module_name ?? '-';
                })
                ->editColumn('payment_transaction_id', function ($row) {
                    return $row->payment_transaction_id ?? '-';
                })
                ->rawColumns(['action', 'status', 'paid_via', 'price']);
            
            return $datatable->make(true);
        }

        $module_prices = ModulePrice::active()->get();
        $module_names = $module_prices->pluck('module_display_name', 'module_name');

        $subscription_statuses = [
            'approved' => __('superadmin::lang.approved'),
            'waiting' => __('superadmin::lang.waiting'),
            'declined' => __('superadmin::lang.declined'),
        ];

        return view('superadmin::module_subscriptions.index')
            ->with(compact('module_names', 'subscription_statuses'));
    }

    /**
     * Approve module subscription
     *
     * @param  int  $id
     * @return Response
     */
    public function approve($id)
    {
        if (! auth()->user()->can('superadmin')) {
            abort(403, 'Unauthorized action.');
        }

        try {
            DB::beginTransaction();

            $module_subscription = ModuleSubscription::findOrFail($id);
            
            if ($module_subscription->status == 'approved') {
                $output = ['success' => 0,
                    'msg' => __('lang_v1.subscription_already_approved'),
                ];
            } else {
                // Generate payment transaction ID if not exists
                if (empty($module_subscription->payment_transaction_id)) {
                    $payment_transaction_id = 'MODULE-' . $id . '-' . time();
                } else {
                    $payment_transaction_id = $module_subscription->payment_transaction_id;
                }

                $gateway = $module_subscription->paid_via ?: 'offline';
                
                $module_subscription = $this->_approve_module_subscription($id, $gateway, $payment_transaction_id);
                
                // Force refresh session for the business owner if they're currently logged in
                if ($module_subscription && $module_subscription->business_id) {
                    $business = \App\Business::find($module_subscription->business_id);
                    if ($business) {
                        $enabled_modules = $business->enabled_modules ?? [];
                        if (!is_array($enabled_modules)) {
                            if (is_string($enabled_modules)) {
                                $enabled_modules = json_decode($enabled_modules, true) ?: [];
                            } else {
                                $enabled_modules = [];
                            }
                        }
                        $enabled_modules = array_map('strtolower', array_unique($enabled_modules));
                        
                        // Refresh session if business owner is logged in
                        $user_business_id = session()->get('user.business_id');
                        if ($user_business_id == $module_subscription->business_id) {
                            request()->session()->put('business', $business);
                            request()->session()->put('business.enabled_modules', $enabled_modules);
                        }
                    }
                }
                
                DB::commit();

                $output = ['success' => 1,
                    'msg' => __('lang_v1.module_subscription_approved'),
                ];
            }
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::emergency('File:'.$e->getFile().'Line:'.$e->getLine().'Message:'.$e->getMessage());

            $output = ['success' => 0,
                'msg' => __('messages.something_went_wrong'),
            ];
        }

        return response()->json($output);
    }

    /**
     * Decline module subscription
     *
     * @param  int  $id
     * @return Response
     */
    public function decline($id)
    {
        if (! auth()->user()->can('superadmin')) {
            abort(403, 'Unauthorized action.');
        }

        try {
            $module_subscription = ModuleSubscription::findOrFail($id);
            
            $module_subscription->update([
                'status' => 'declined',
            ]);

            $output = ['success' => 1,
                'msg' => __('lang_v1.module_subscription_declined'),
            ];
        } catch (\Exception $e) {
            \Log::emergency('File:'.$e->getFile().'Line:'.$e->getLine().'Message:'.$e->getMessage());

            $output = ['success' => 0,
                'msg' => __('messages.something_went_wrong'),
            ];
        }

        return response()->json($output);
    }
}

