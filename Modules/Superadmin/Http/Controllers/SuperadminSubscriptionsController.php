<?php

namespace Modules\Superadmin\Http\Controllers;

use App\Utils\BusinessUtil;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Modules\Superadmin\Entities\Package;
use Modules\Superadmin\Entities\Subscription;
use Yajra\DataTables\Facades\DataTables;

class SuperadminSubscriptionsController extends BaseController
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
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        if (! auth()->user()->can('superadmin')) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {
            // Check if unique_nominal column exists
            $has_unique_nominal = \Illuminate\Support\Facades\Schema::hasColumn('subscriptions', 'unique_nominal');
            
            // Urutan SELECT harus sesuai dengan urutan kolom di view header
            // Header: payment_transaction_id, business_name, package_name, status, package_price, paid_via, created_at, action
            $select_fields = [
                'subscriptions.id', // Diperlukan untuk action
                'subscriptions.payment_transaction_id', // Posisi pertama untuk mudah dicek
                'business.name as business_name', 
                'packages.name as package_name', 
                'subscriptions.status',
                'subscriptions.created_at', 
                'subscriptions.start_date', 
                'subscriptions.trial_end_date', 
                'subscriptions.end_date', 
                'subscriptions.package_price', 
                'subscriptions.paid_via'
            ];
            
            if ($has_unique_nominal) {
                $select_fields[] = 'subscriptions.unique_nominal';
            }
            
            // Use withTrashed to include soft-deleted subscriptions for superadmin view
            // Note: business table doesn't have deleted_at column, so we don't filter it
            // packages table might have deleted_at, so we check it
            $superadmin_subscription = Subscription::withTrashed()
                ->leftJoin('business', 'subscriptions.business_id', '=', 'business.id')
                ->leftJoin('packages', function($join) {
                    $join->on('subscriptions.package_id', '=', 'packages.id');
                    // Only add deleted_at filter if packages table has the column
                    if (\Illuminate\Support\Facades\Schema::hasColumn('packages', 'deleted_at')) {
                        $join->whereNull('packages.deleted_at');
                    }
                })
                ->select($select_fields);

            if (! empty(request()->input('status'))) {
                $superadmin_subscription->where('subscriptions.status', request()->input('status'));
            }
            if (! empty(request()->input('package_id'))) {
                $superadmin_subscription->where('subscriptions.package_id', request()->input('package_id'));
            }

            if (! empty(request()->start_date) && ! empty(request()->end_date)) {
                $start = request()->start_date;
                $end = request()->end_date;
                $superadmin_subscription->whereDate('subscriptions.created_at', '>=', $start)
                    ->whereDate('subscriptions.created_at', '<=', $end);
            }

            // Order by created_at descending (newest first)
            $superadmin_subscription->orderBy('subscriptions.created_at', 'desc');
            
            // Log query for debugging
            \Log::info('Superadmin Subscription Query', [
                'status_filter' => request()->input('status'),
                'package_id_filter' => request()->input('package_id'),
                'start_date' => request()->start_date,
                'end_date' => request()->end_date,
                'query_sql' => $superadmin_subscription->toSql(),
                'query_bindings' => $superadmin_subscription->getBindings()
            ]);

            // Urutan kolom setelah addColumn('action') di akhir:
            // 0: payment_transaction_id
            // 1: business_name
            // 2: package_name
            // 3: status
            // 4: package_price
            // 5: paid_via
            // 6: created_at
            // 7: action (addColumn di akhir)
            return DataTables::of($superadmin_subscription)
                ->editColumn('payment_transaction_id', function($row) use ($has_unique_nominal) {
                    $html = '';
                    if (!empty($row->payment_transaction_id)) {
                        $html = '<span style="font-family: monospace; font-size: 12px; font-weight: 600; color: #007bff;">' . e($row->payment_transaction_id) . '</span>';
                    } else {
                        $html = '<span class="text-muted">-</span>';
                    }
                    
                    // Show unique_nominal for bank_transfer if column exists
                    if ($has_unique_nominal && $row->paid_via == 'bank_transfer' && !empty($row->unique_nominal)) {
                        $html .= '<br><small class="text-info" style="font-weight: 600;">Nominal: Rp ' . number_format($row->unique_nominal, 0, ',', '.') . '</small>';
                    }
                    return $html;
                })
                ->editColumn('business_name', function($row) {
                    return $row->business_name ?? '-';
                })
                ->editColumn('package_name', function($row) {
                    return $row->package_name ?? '-';
                })
                ->editColumn('status', function($row) {
                    $status = $row->status ?? 'N/A';
                    $status_label = '';
                    $status_class = '';
                    
                    if ($status == 'approved') {
                        $status_class = 'bg-light-green';
                        $status_label = __('superadmin::lang.approved');
                    } elseif ($status == 'waiting') {
                        $status_class = 'bg-aqua';
                        $status_label = __('superadmin::lang.waiting');
                    } elseif ($status == 'declined') {
                        $status_class = 'bg-red';
                        $status_label = __('superadmin::lang.declined');
                    } else {
                        $status_class = 'bg-gray';
                        $status_label = $status;
                    }
                    
                    return '<span class="label ' . $status_class . '">' . $status_label . '</span>';
                })
                ->editColumn('created_at', function($row) {
                    if (empty($row->created_at)) {
                        return '<span class="text-muted">-</span>';
                    }
                    // Format: Tanggal, Jam (24 jam format)
                    $date = \Carbon\Carbon::parse($row->created_at);
                    return $date->format('d/m/Y H:i:s'); // Format: 13/12/2025 14:30:45
                })
                ->editColumn('start_date', '@if(!empty($start_date)){{@format_date($start_date)}}@endif')
                ->editColumn('trial_end_date', '@if(!empty($trial_end_date)){{@format_date($trial_end_date)}} @endif')
                ->editColumn('end_date', '@if(!empty($end_date)){{@format_date($end_date)}}@endif')
                ->editColumn('package_price', function($row) {
                    if (empty($row->package_price)) {
                        return '<span class="text-muted">-</span>';
                    }
                    // Format dengan Rupiah yang jelas
                    $formatted = 'Rp ' . number_format((float)$row->package_price, 0, ',', '.');
                    return '<span style="font-weight: 600; color: #333;">' . $formatted . '</span>';
                })
                ->editColumn('paid_via', function($row) {
                    $paid_via = $row->paid_via ?? 'N/A';
                    // Translate payment method names ke Bahasa Indonesia
                    $translations = [
                        'ipay88' => 'iPay88',
                        'bank_transfer' => 'Transfer Bank',
                        'offline' => 'Offline',
                        'tripay' => 'Tripay',
                    ];
                    return $translations[$paid_via] ?? ucfirst($paid_via);
                })
                ->addColumn(
                    'action',
                    function($row) {
                        // Pastikan id tersedia
                        if (empty($row->id)) {
                            return '';
                        }
                        $html = '<div class="btn-group" role="group">';
                        $html .= '<button data-href="'.route('superadmin-subscription.detail', ['id' => $row->id]).'" class="btn btn-success btn-xs btn-modal" data-container=".view_modal" title="'.__('superadmin::lang.view_subscription').'">
                                <i class="fa fa-eye"></i> '.__('superadmin::lang.view_subscription').'
                            </button>';
                        $html .= '<button data-href="'.action([\Modules\Superadmin\Http\Controllers\SuperadminSubscriptionsController::class, 'edit'], [$row->id]).'" class="btn btn-info btn-xs change_status" data-toggle="modal" data-target="#statusModal" title="'.__('superadmin::lang.subscription_status').'">
                                <i class="fa fa-edit"></i> '.__('superadmin::lang.status').'
                            </button>';
                        $html .= '<button data-href="'.action([\Modules\Superadmin\Http\Controllers\SuperadminSubscriptionsController::class, 'editSubscription'], ['id' => $row->id]).'" class="btn btn-primary btn-xs btn-modal" data-container=".view_modal" title="'.__('superadmin::lang.edit_subscription').'">
                                <i class="fa fa-calendar"></i> '.__('superadmin::lang.edit_subscription').'
                            </button>';
                        $html .= '</div>';
                        return $html;
                    }
                )
                ->rawColumns(['action', 'status', 'package_price', 'payment_transaction_id'])
                ->make(true);
        }

        $packages = Package::listPackages()->pluck('name', 'id');

        $subscription_statuses = [
            'approved' => __('superadmin::lang.approved'),
            'waiting' => __('superadmin::lang.waiting'),
            'declined' => __('superadmin::lang.declined'),
        ];

        return view('superadmin::superadmin_subscription.index')
            ->with(compact('packages', 'subscription_statuses'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        $business_id = request()->input('business_id');
        $packages = Package::active()->orderby('sort_order')->pluck('name', 'id');

        $gateways = $this->_payment_gateways();

        return view('superadmin::superadmin_subscription.add_subscription')
            ->with(compact('packages', 'business_id', 'gateways'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    public function store(Request $request)
    {
        if (! auth()->user()->can('subscribe')) {
            abort(403, 'Unauthorized action.');
        }

        try {
            DB::beginTransaction();

            $input = $request->only(['business_id', 'package_id', 'paid_via', 'payment_transaction_id']);
            $package = Package::find($input['package_id']);
            $user_id = $request->session()->get('user.id');

            $subscription = $this->_add_subscription($input['business_id'], $package, $input['paid_via'], $input['payment_transaction_id'], $user_id, true);

            DB::commit();

            $output = ['success' => 1,
                'msg' => __('lang_v1.success'),
            ];
        } catch (\Exception $e) {
            DB::rollBack();

            \Log::emergency('File:'.$e->getFile().'Line:'.$e->getLine().'Message:'.$e->getMessage());

            $output = ['success' => 0, 'msg' => __('messages.something_went_wrong')];
        }

        return back()->with('status', $output);
    }

    /**
     * Show the specified resource.
     *
     * @return Response
     */
    public function show()
    {
        return view('superadmin::show');
    }

    /**
     * Show subscription detail in modal
     *
     * @param int $id
     * @return Response
     */
    public function showDetail($id)
    {
        if (! auth()->user()->can('superadmin')) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {
            $subscription = Subscription::with(['business', 'package'])->findOrFail($id);
            
            // Check if unique_nominal column exists
            $has_unique_nominal = \Illuminate\Support\Facades\Schema::hasColumn('subscriptions', 'unique_nominal');
            
            $remaining_days = null;
            if ($subscription->end_date) {
                $remaining_days = \Carbon\Carbon::today()->diffInDays(\Carbon\Carbon::parse($subscription->end_date), false);
            }

            return view('superadmin::superadmin_subscription.detail_modal')
                ->with(compact('subscription', 'has_unique_nominal', 'remaining_days'));
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @return Response
     */
    public function edit($id)
    {
        if (! auth()->user()->can('superadmin')) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {
            $status = Subscription::package_subscription_status();
            $subscription = Subscription::find($id);

            return view('superadmin::superadmin_subscription.edit')
                ->with(compact('subscription', 'status'));
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @return Response
     */
    public function update(Request $request, $id)
    {
        if (! auth()->user()->can('superadmin')) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {
            try {
                $input = $request->only(['status', 'payment_transaction_id']);

                $subscriptions = Subscription::findOrFail($id);

                if ($subscriptions->status != 'approved' && empty($subscriptions->start_date) && $input['status'] == 'approved') {
                    $dates = $this->_get_package_dates($subscriptions->business_id, $subscriptions->package);
                    $subscriptions->start_date = $dates['start'];
                    $subscriptions->end_date = $dates['end'];
                    $subscriptions->trial_end_date = $dates['trial'];
                }

                $subscriptions->status = $input['status'];
                $subscriptions->payment_transaction_id = $input['payment_transaction_id'];
                $subscriptions->save();

                $output = ['success' => true,
                    'msg' => __('superadmin::lang.subcription_updated_success'),
                ];
            } catch (\Exception $e) {
                \Log::emergency('File:'.$e->getFile().'Line:'.$e->getLine().'Message:'.$e->getMessage());

                $output = ['success' => false,
                    'msg' => __('messages.something_went_wrong'),
                ];
            }

            return $output;
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @return Response
     */
    public function destroy() {}

    /**
     * Show the form for editing the specified resource.
     *
     * @return Response
     */
    public function editSubscription($id)
    {
        if (! auth()->user()->can('superadmin')) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {
            $subscription = Subscription::find($id);

            return view('superadmin::superadmin_subscription.edit_date_modal')
                ->with(compact('subscription'));
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @return Response
     */
    public function updateSubscription(Request $request)
    {
        if (! auth()->user()->can('superadmin')) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {
            try {
                $input = $request->only(['start_date', 'end_date', 'trial_end_date']);

                $subscription = Subscription::findOrFail($request->input('subscription_id'));

                $subscription->start_date = ! empty($input['start_date']) ? $this->businessUtil->uf_date($input['start_date']) : null;
                $subscription->end_date = ! empty($input['end_date']) ? $this->businessUtil->uf_date($input['end_date']) : null;
                $subscription->trial_end_date = ! empty($input['trial_end_date']) ? $this->businessUtil->uf_date($input['trial_end_date']) : null;
                $subscription->save();

                $output = ['success' => true,
                    'msg' => __('superadmin::lang.subcription_updated_success'),
                ];
            } catch (\Exception $e) {
                \Log::emergency('File:'.$e->getFile().'Line:'.$e->getLine().'Message:'.$e->getMessage());

                $output = ['success' => false,
                    'msg' => __('messages.something_went_wrong'),
                ];
            }

            return $output;
        }
    }
}
