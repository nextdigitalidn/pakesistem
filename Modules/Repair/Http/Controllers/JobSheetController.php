<?php

namespace Modules\Repair\Http\Controllers;

use App\Brands;
use App\Business;
use App\BusinessLocation;
use App\Category;
use App\Contact;
use App\CustomerGroup;
use App\Media;
use App\Transaction;
use App\TransactionSellLine;
use App\Utils\CashRegisterUtil;
use App\Utils\ContactUtil;
use App\Utils\ModuleUtil;
use App\Utils\ProductUtil;
use App\Utils\TransactionUtil;
use App\Utils\Util;
use DB;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Repair\Entities\DeviceModel;
use Modules\Repair\Entities\JobSheet;
use Modules\Repair\Entities\RepairStatus;
use Modules\Repair\Services\JobsheetServices;
use Modules\Repair\Utils\RepairUtil;
use Modules\WhatsApp\Http\Controllers\WhatsAppController;
use Modules\Woocommerce\Utils\WoocommerceUtil;
use Mpdf\Mpdf;
use Mpdf\MpdfException;
use Spatie\Activitylog\Models\Activity;
use Throwable;
use Yajra\DataTables\Exceptions\Exception;

class JobSheetController extends Controller
{
    /**
     * All Utils instance.
     */
    protected RepairUtil $repairUtil;

    protected Util $commonUtil;

    protected CashRegisterUtil $cashRegisterUtil;

    protected ModuleUtil $moduleUtil;

    protected ContactUtil $contactUtil;

    protected TransactionUtil $transactionUtil;

    protected WoocommerceUtil $woocommerceUtil;

    protected ProductUtil $productUtil;

    protected $sendMeUtil = null;

    protected WhatsAppController $whatsAppUtil;

    protected JobsheetServices $jobsheetServices;

    /**
     * Constructor
     *
     * @return void
     */
    public function __construct(
        JobsheetServices $jobsheetServices,
        WhatsAppController $whatsAppUtil,
        WoocommerceUtil $woocommerceUtil,
        TransactionUtil $transactionUtil,
        RepairUtil $repairUtil,
        Util $commonUtil,
        CashRegisterUtil $cashRegisterUtil,
        ModuleUtil $moduleUtil,
        ContactUtil $contactUtil,
        ProductUtil $productUtil,
        $sendMeUtil = null
    ) {
        $this->repairUtil = $repairUtil;
        $this->commonUtil = $commonUtil;
        $this->cashRegisterUtil = $cashRegisterUtil;
        $this->moduleUtil = $moduleUtil;
        $this->contactUtil = $contactUtil;
        $this->productUtil = $productUtil;
        $this->transactionUtil = $transactionUtil;
        $this->woocommerceUtil = $woocommerceUtil;
        
        // Try to load SendMeServices if class exists, otherwise set to null
        if ($sendMeUtil !== null) {
            $this->sendMeUtil = $sendMeUtil;
        } else {
            try {
                $sendMeClass = 'App\Services\SendMe\SendMeServices';
                if (class_exists($sendMeClass)) {
                    $this->sendMeUtil = app($sendMeClass);
                }
            } catch (\Exception $e) {
                $this->sendMeUtil = null;
            }
        }
        
        $this->whatsAppUtil = $whatsAppUtil;
        $this->jobsheetServices = $jobsheetServices;
    }

    /**
     * @throws Exception
     * @throws \Exception
     */
    public function index(): View|Factory|JsonResponse|Application
    {
        $business_id = request()->session()->get('user.business_id');

        if (
            ! (auth()->user()->can('superadmin') ||
                ($this->moduleUtil->hasThePermissionInSubscription($business_id, 'repair_module') &&
                    (auth()->user()->can('job_sheet.view_assigned') || auth()->user()->can('job_sheet.view_all') ||
                        auth()->user()->can('job_sheet.create'))))
        ) {
            abort(403, 'Unauthorized action.');
        }

        $is_user_admin = $this->commonUtil->is_admin(auth()->user(), $business_id);
        $device_models = DeviceModel::forDropdown($business_id);

        if (request()->ajax()) {
            $job_sheets = $this->jobsheetServices->jobsheetIndexQueryTable($business_id, $is_user_admin);

            return $this->jobsheetServices->jobsheetIndexDatatable($job_sheets);
        }

        $business_locations = BusinessLocation::forDropdown($business_id, false);

        $status_dropdown = RepairStatus::forDropdown($business_id);
        $repair_statuses = RepairStatus::getRepairSatuses($business_id);
        $service_staffs = $this->commonUtil->serviceStaffDropdown($business_id);
        $user_role_as_service_staff = auth()->user()->roles()
            ->where('is_service_staff', 1)
            ->get()
            ->toArray();
        $is_user_service_staff = false;
        if (! empty($user_role_as_service_staff) && ! $is_user_admin) {
            $is_user_service_staff = true;
        }

        return view('repair::job_sheet.index')
            ->with(compact('business_locations', 'device_models', 'status_dropdown', 'service_staffs',
                'is_user_service_staff', 'repair_statuses'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Application|Factory|View
     */
    public function create()
    {
        $business_id = request()->session()->get('user.business_id');

        if (
            ! (auth()->user()->can('superadmin') || ($this->moduleUtil->hasThePermissionInSubscription($business_id,
                'repair_module') && auth()->user()->can('job_sheet.create')))
        ) {
            abort(403, 'Unauthorized action.');
        }

        $repair_statuses = RepairStatus::getRepairSatuses($business_id);
        $device_models = DeviceModel::forDropdown($business_id);
        $brands = Brands::forDropdown($business_id, false, true);
        $devices = Category::forDropdown($business_id, 'device');
        $repair_settings = $this->repairUtil->getRepairSettings($business_id);
        $business_locations = BusinessLocation::forDropdown($business_id);
        $types = Contact::getContactTypes();
        $customer_groups = CustomerGroup::forDropdown($business_id);
        $walk_in_customer = $this->contactUtil->getWalkInCustomer($business_id);
        $default_status = '';
        if (! empty($repair_settings['default_status'])) {
            $default_status = $repair_settings['default_status'];
        }
        $technecians = [];
        if ($this->commonUtil->isModuleEnabled('service_staff')) {
            $technecians = $this->commonUtil->serviceStaffDropdown($business_id);
        }

        return view('repair::job_sheet.create')
            ->with(compact('repair_statuses', 'device_models', 'brands', 'devices', 'default_status', 'technecians',
                'business_locations', 'types', 'customer_groups', 'walk_in_customer', 'repair_settings'));
    }

    public function getCustomersInvoice()
    {
        if (request()->ajax()) {
            $term = request()->input('q', '');
            $business_id = request()->session()->get('user.business_id');

            return $this->transactionUtil->getListSells($business_id, 'sell')
                ->addSelect('transactions.invoice_no as text', 'transactions.id as id')
                ->whereNotNull('transactions.woocommerce_order_id')
                ->where('transactions.invoice_no', 'like', '%'.$term.'%')->get();
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return RedirectResponse
     *
     * @throws Throwable
     */
    public function store(
        Request $request
    ) {
        $business_id = request()->session()->get('user.business_id');

        if (
            ! (auth()->user()->can('superadmin') || ($this->moduleUtil->hasThePermissionInSubscription($business_id,
                'repair_module') && auth()->user()->can('job_sheet.create')))
        ) {
            abort(403, 'Unauthorized action.');
        }

        try {
            $input = $request->only('is_transfered', 'repair_type', 'contact_id', 'service_type',
                'brand_id', 'device_id', 'device_model_id', 'security_pwd', 'security_pattern', 'serial_no',
                'status_id', 'delivery_date', 'estimated_cost', 'product_configuration', 'defects', 'product_condition',
                'service_staff', 'location_id', 'pick_up_on_site_addr', 'comment_by_ss', 'custom_field_1',
                'custom_field_2', 'custom_field_3', 'custom_field_4', 'custom_field_5');
            $business_locations = BusinessLocation::find($input['location_id']);
            // -- TODO
            /* Fixed at 28 Mar 2022 */
            if ($input['service_type'] == 'asoris_apps') {
                $sellsPart = $this->transactionUtil->getOrderFromOnline($business_id);
                $sellPartsId = $sellsPart->where('id', request()->invoice_ids)->firstOrFail();
                foreach ($sellPartsId->sell_lines as $sell_line) {
                    $parts[$sell_line->variations->id] = ['quantity' => $sell_line->quantity];
                }
                $input['parts'] = $parts;
                $input['contact_id'] = request()->contact_id_apps;
            }

            if (! empty($input['delivery_date'])) {
                $input['delivery_date'] = $this->commonUtil->uf_date($input['delivery_date'], true);
            }

            if (! empty($input['estimated_cost'])) {
                $input['estimated_cost'] = $this->commonUtil->num_uf($input['estimated_cost']);
            }

            if (! empty($request->input('repair_checklist'))) {
                $input['checklist'] = $request->input('repair_checklist');
            }

            if ($request->service_type == 'asoris_apps') {
                $input['is_transfered'] = 1;
            } else {
                $input['is_transfered'] = 0;
            }

            DB::beginTransaction();

            // Generate reference number
            $ref_count = $this->commonUtil->setAndGetReferenceCount('job_sheet', $business_id);
            $business = Business::find($business_id);
            $repair_settings = json_decode($business->repair_settings, true);
            $job_sheet_prefix = '';
            if (isset($repair_settings['job_sheet_prefix'])) {
                $job_sheet_prefix = $repair_settings['job_sheet_prefix'];
            }
            $input['job_sheet_no'] = $this->commonUtil->generateReferenceNumber('job_sheet', $ref_count, null,
                $job_sheet_prefix);
            $input['created_by'] = $request->user()->id;
            $input['business_id'] = $business_id;

            $job_sheet = JobSheet::create($input);

            if (env('SEND_FCM') == 'yes') {
                $this->repairUtil->sendJobSheetFcm($job_sheet->id);  // send fcm if user install asoris apps
            }

            if ($business_locations->enable_whatsapps == 1) {
                if ($job_sheet->is_transfered == 1) {
                    $this->whatsAppUtil->requestData('repair', $job_sheet, 'yes', '-');
                } else {
                    $this->whatsAppUtil->requestData('repair', $job_sheet, 'none', '-');
                }
            }

            if ($job_sheet->service_type == 'asoris_apps') {
                Transaction::where('id', request()->invoice_ids)->update(
                    [
                        'repair_job_sheet_id' => $job_sheet->id,
                        'location_id' => $job_sheet->location_id,
                        'repair_model_id' => $input['device_model_id'],
                        'repair_device_id' => $input['device_id'],
                        'repair_brand_id' => $input['brand_id'],
                        'repair_status_id' => $input['status_id'],
                        'repair_defects' => $input['defects'],
                        'repair_serial_no' => $input['serial_no'],
                        'sub_type' => 'repair',
                    ]
                );
            }
            // --try add custom meta to apps
            if ($job_sheet->service_type == 'asoris_apps') {
                $repairData = $this->jobsheetServices->getJobsheetDetails($job_sheet->id);
                $data = [
                    'status' => 'processing',
                    'meta_data' => [
                        [
                            'key' => '_jobsheet_no',
                            'value' => $job_sheet->job_sheet_no,
                        ],
                        [
                            'key' => '_device_name',
                            'value' => $repairData->device_model,
                        ],
                        [
                            'key' => '_repair_date',
                            'value' => $repairData->created_at,
                        ],
                        [
                            'key' => '_device_customer',
                            'value' => $repairData->customer_name,
                        ],
                        [
                            'key' => '_repair_status',
                            'value' => $repairData->status,
                        ],
                        [
                            'key' => '_technicians_name',
                            'value' => $repairData->technecian,
                        ],
                    ],
                ];
                $order_id = Transaction::where('repair_job_sheet_id', $job_sheet->id)->first();
                $woocommerce = $this->woocommerceUtil->woo_client($business_id);
                $woocommerce->put('orders/'.$order_id->woocommerce_order_id.'', $data);
            }

            // upload media
            Media::uploadMedia($business_id, $job_sheet, $request, 'images');

            if (! empty($request->input('send_notification')) && in_array('sms', $request->input('send_notification'))) {
                $status = RepairStatus::where('business_id', $business_id)
                    ->find($job_sheet->status_id);
                if (! empty($status->sms_template)) {
                    $this->repairUtil->sendJobSheetUpdateSmsNotification($status->sms_template, $job_sheet);
                }
            }

            if (
                ! empty($request->input('send_notification')) && in_array('email', $request->input('send_notification'))
            ) {
                $status = RepairStatus::where('business_id', $business_id)
                    ->find($job_sheet->status_id);
                $notification = [
                    'subject' => $status->email_subject,
                    'body' => $status->email_body,
                ];
                if (! empty($status->email_subject) && ! empty($status->email_body)) {
                    $this->repairUtil->sendJobSheetUpdateEmailNotification($notification, $job_sheet);
                }
            }
            $status = RepairStatus::where('business_id', $business_id)->findOrFail($input['status_id']);
            DB::commit();

            activity()
                ->performedOn($job_sheet)
                ->withProperties(['update_note' => '-', 'updated_status' => $status->name])
                ->log('status_changed');

            if (! empty($request->input('submit_type')) && $request->input('submit_type') == 'save_and_add_parts') {
                return redirect()
                    ->action([JobSheetController::class, 'addParts'], [$job_sheet->id])
                    ->with('status', [
                        'success' => true,
                        'msg' => __('lang_v1.success'),
                    ]);
            } elseif (! empty($request->input('submit_type')) && $request->input('submit_type') == 'save_and_upload_docs') {
                if ($business_locations->enable_whatsapps == 1) {
                    if ($job_sheet->is_transfered == 1) {
                        $this->whatsAppUtil->requestData('repair', $job_sheet, 'yes', '-');
                    } else {
                        $this->whatsAppUtil->requestData('repair', $job_sheet, 'no', '-');
                    }
                }

                return redirect()
                    ->action([__CLASS__, 'getUploadDocs'], [$job_sheet->id])
                    ->with('status', ['success' => true, 'msg' => __('lang_v1.success')]);
            }

            return redirect()
                ->action([__CLASS__, 'show'], [$job_sheet->id])
                ->with('status', [
                    'success' => true,
                    'msg' => __('lang_v1.success'),
                ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()
                ->with('status', [
                    'success' => false,
                    'msg' => $e->getMessage(),
                ]);
            //  return $e->getMessage();
        }
    }

    /**
     * Show the specified resource.
     *
     * @return Application|Factory|View
     */
    public function show(
        int $id
    ) {
        $business_id = request()->session()->get('user.business_id');
        $is_finance = $this->commonUtil->is_finance(auth()->user(), $business_id);

        if (
            ! (auth()->user()->can('superadmin') || ($this->moduleUtil->hasThePermissionInSubscription($business_id,
                'repair_module') && (auth()->user()->can('job_sheet.view_assigned') || auth()->user()->can('job_sheet.view_all') || auth()->user()->can('job_sheet.create'))))
        ) {
            abort(403, 'Unauthorized action.');
        }

        $query = JobSheet::with('customer',
            'customer.business', 'technician',
            'status', 'Brand', 'Device', 'deviceModel', 'businessLocation', 'invoices', 'media')
            ->where('business_id', $business_id);

        // if user is not admin get only assgined/created_by job sheet
        // -- fix show jobsheet when not created by admin store
        if (
            $this->commonUtil->is_admin(auth()->user(), $business_id) || $is_finance ||
            $this->commonUtil->admin_store(auth()->user(), $business_id) ||
            $this->commonUtil->store_manager(auth()->user(), $business_id) ||
            $this->commonUtil->warehouse(auth()->user(), $business_id) ||
            $this->commonUtil->itDev(auth()->user(), $business_id) ||
            $this->commonUtil->technicians(auth()->user(), $business_id) ||
            $this->commonUtil->head_technicians(auth()->user(), $business_id)
        ) {
            $query->findOrFail($id);
        } else {
            $user_id = auth()->user()->id;
            $query->where(function ($q) use ($user_id) {
                $q->where('repair_job_sheets.service_staff', $user_id)
                    ->Where('repair_job_sheets.created_by', $user_id);
            });
        }
        $job_sheet = $query->findOrFail($id);
        $parts = $job_sheet->getPartsUsed();
        $business = Business::find($business_id);
        $repair_settings = json_decode($business->repair_settings, true);
        $activities = Activity::forSubject($job_sheet)
            ->with(['causer', 'subject'])
            ->latest()
            ->get();

        return view('repair::job_sheet.show')
            ->with(compact('job_sheet', 'repair_settings', 'parts', 'activities'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return Application|Factory|View
     */
    public function edit(
        $id
    ) {
        $business_id = request()->session()->get('user.business_id');

        if (
            ! (auth()->user()->can('superadmin') || ($this->moduleUtil->hasThePermissionInSubscription($business_id,
                'repair_module') && auth()->user()->can('job_sheet.edit')))
        ) {
            abort(403, 'Unauthorized action.');
        }

        $job_sheet = JobSheet::where('business_id', $business_id)
            ->findOrFail($id);

        //   $RepairHistoryParts = RepairSparepartHistory::get();

        $repair_statuses = RepairStatus::getRepairSatuses($business_id);
        $device_models = DeviceModel::forDropdown($business_id);
        $brands = Brands::forDropdown($business_id, false, true);
        $devices = Category::forDropdown($business_id, 'device');
        $repair_settings = $this->repairUtil->getRepairSettings($business_id);
        $types = Contact::getContactTypes();
        $customer_groups = CustomerGroup::forDropdown($business_id);
        $default_status = '';
        if (! empty($repair_settings['default_status'])) {
            $default_status = $repair_settings['default_status'];
        }

        // get service staff(technecians)
        $technecians = [];
        $techneciansClaim = [];
        if ($this->commonUtil->isModuleEnabled('service_staff')) {
            $technecians = $this->commonUtil->serviceStaffDropdown($business_id);
            $techneciansClaim = $this->commonUtil->serviceStaffDropdown($business_id);
        }

        return view('repair::job_sheet.edit')
            ->with(compact('techneciansClaim', /* 'RepairHistoryParts', */ 'job_sheet', 'repair_statuses',
                'device_models', 'brands', 'devices', 'default_status', 'technecians', 'types', 'customer_groups',
                'repair_settings'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  int  $id
     * @return RedirectResponse
     *
     * @throws Throwable
     */
    public function update(
        Request $request,
        $id
    ) {
        // return
        $business_id = request()->session()->get('user.business_id');

        if (
            ! (auth()->user()->can('superadmin') || ($this->moduleUtil->hasThePermissionInSubscription($business_id,
                'repair_module') && auth()->user()->can('job_sheet.edit')))
        ) {
            abort(403, 'Unauthorized action.');
        }

        try {
            $input = $request->only('service_staff_claim', 'is_transfered', 'sparepart_history', 'contact_id',
                'service_type', 'brand_id', 'device_id', 'device_model_id', 'security_pwd', 'security_pattern',
                'serial_no', 'status_id', 'delivery_date', 'estimated_cost', 'product_configuration', 'defects',
                'product_condition', 'service_staff', 'pick_up_on_site_addr', 'comment_by_ss', 'custom_field_1',
                'custom_field_2', 'custom_field_3', 'custom_field_4', 'custom_field_5');
            if (! empty($input['delivery_date'])) {
                $input['delivery_date'] = $this->commonUtil->uf_date($input['delivery_date'], true);
            }

            if (! empty($input['estimated_cost'])) {
                $input['estimated_cost'] = $this->commonUtil->num_uf($input['estimated_cost']);
            }

            if (! empty($request->input('repair_checklist'))) {
                $input['checklist'] = $request->input('repair_checklist');
            }

            if ($input['service_type'] == 'asoris_apps') {
                $input['is_transfered'] = 1;
            }

            DB::beginTransaction();

            $job_sheet = JobSheet::where('business_id', $business_id)->findOrFail($id);
            $job_sheet->update($input);
            // -- fix status invoice
            Transaction::where('repair_job_sheet_id',
                $job_sheet->id)->update(['repair_status_id' => $job_sheet->status_id]);
            $business_locations = BusinessLocation::find($job_sheet->location_id);

            if (env('SEND_FCM') == 'yes') {
                $this->repairUtil->sendJobSheetFcm($job_sheet->id);  // send fcm if user install asoris apps
            }

            // -- add technicians claim
            $transactions = Transaction::where('repair_job_sheet_id', $job_sheet->id)->first();
            if ($transactions && $request->input('service_staff_claim')) {
                TransactionSellLine::where('transaction_id', $transactions->id)->update([
                    'res_service_staff_id_claim' => $job_sheet->service_staff_claim,
                ]);
            }

            if ($business_locations->enable_whatsapps == 1) {
                if ($job_sheet->is_transfered == 1) {
                    $this->whatsAppUtil->requestData('repair', $job_sheet, 'yes', '-');
                } else {
                    $this->whatsAppUtil->requestData('repair', $job_sheet, 'none', '-');
                }
            }

            if ($job_sheet->service_type == 'asoris_apps') {
                Transaction::where('repair_job_sheet_id', $job_sheet->id)->update(
                    [
                        'repair_job_sheet_id' => $job_sheet->id,
                        'location_id' => $job_sheet->location_id,
                        'repair_model_id' => $input['device_model_id'],
                        'repair_device_id' => $input['device_id'],
                        'repair_brand_id' => $input['brand_id'],
                        'repair_status_id' => $input['status_id'],
                        'repair_defects' => $input['defects'],
                        'repair_serial_no' => $input['serial_no'],
                        'repair_checklist' => json_encode($input['checklist']),
                        'sub_type' => 'repair',
                    ]
                );
                if ($job_sheet->status_id == 23) {
                    $data = [
                        'status' => 'completed',
                        'meta_data' => [
                            [
                                'key' => '_jobsheet_no',
                                'value' => $job_sheet->job_sheet_no,
                            ],
                        ],
                    ];
                    $order_id = Transaction::where('repair_job_sheet_id', $id)->first();
                    $woocommerce = $this->woocommerceUtil->woo_client($business_id);
                    $woocommerce->put('orders/'.$order_id->woocommerce_order_id.'', $data);
                }
            }

            // upload media
            Media::uploadMedia($business_id, $job_sheet, $request, 'images');

            if (! empty($request->input('send_notification')) && in_array('sms', $request->input('send_notification'))) {
                $status = RepairStatus::where('business_id', $business_id)
                    ->find($job_sheet->status_id);
                if (! empty($status->sms_template)) {
                    $this->repairUtil->sendJobSheetUpdateSmsNotification($status->sms_template, $job_sheet);
                }
            }

            if (
                ! empty($request->input('send_notification')) && in_array('email', $request->input('send_notification'))
            ) {
                $status = RepairStatus::where('business_id', $business_id)
                    ->find($job_sheet->status_id);
                $notification = [
                    'subject' => $status->email_subject,
                    'body' => $status->email_body,
                ];
                if (! empty($status->email_subject) && ! empty($status->email_body)) {
                    $this->repairUtil->sendJobSheetUpdateEmailNotification($notification, $job_sheet);
                }
            }
            $status = RepairStatus::where('business_id', $business_id)->findOrFail($input['status_id']);
            DB::commit();

            activity()
                ->performedOn($job_sheet)
                ->withProperties(['update_note' => '-', 'updated_status' => $status->name])
                ->log('status_changed');

            if (! empty($request->input('submit_type')) && $request->input('submit_type') == 'save_and_add_parts') {
                if ($business_locations->enable_whatsapps == 1) {
                    if ($job_sheet->is_transfered == 1) {
                        $this->whatsAppUtil->requestData('repair', $job_sheet, 'yes', '-');
                    } else {
                        $this->whatsAppUtil->requestData('repair', $job_sheet, 'no', '-');
                    }
                }

                return redirect()
                    ->action([JobSheetController::class, 'addParts'], [$job_sheet->id])
                    ->with('status', [
                        'success' => true,
                        'msg' => __('lang_v1.success'),
                    ]);
            } elseif (! empty($request->input('submit_type')) && $request->input('submit_type') == 'save_and_upload_docs') {
                if ($business_locations->enable_whatsapps == 1) {
                    if ($job_sheet->is_transfered == 1) {
                        $this->whatsAppUtil->requestData('repair', $job_sheet, 'yes', '-');
                    } else {
                        $this->whatsAppUtil->requestData('repair', $job_sheet, 'no', '-');
                    }
                }

                return redirect()
                    ->action([JobSheetController::class, 'getUploadDocs'], [$job_sheet->id])
                    ->with('status', ['success' => true, 'msg' => __('lang_v1.success')]);
            }

            return redirect()
                ->action([JobSheetController::class, 'show'], [$job_sheet->id])
                ->with('status', [
                    'success' => true,
                    'msg' => __('lang_v1.success'),
                ]);
        } catch (\Exception $e) {
            DB::rollBack();

            \Log::emergency('File:'.$e->getFile().'Line:'.$e->getLine().'Message:'.$e->getMessage());

            return redirect()->back()
                ->with('status', [
                    'success' => false,
                    'msg' => __($e->getFile().'Line:'.$e->getLine().'Message:'.$e->getMessage()),
                ])->withInput($request->all());
            // return response()->json($e->getFile(). "Line:" . $e->getLine(). "Message:" . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return Response|array
     */
    public function destroy(
        $id
    ): array {
        $business_id = request()->session()->get('user.business_id');

        if (
            ! (auth()->user()->can('superadmin') ||
                ($this->moduleUtil->hasThePermissionInSubscription($business_id, 'repair_module')
                    && auth()->user()->can('job_sheet.delete')))
        ) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {
            try {
                $job_sheet = JobSheet::where('business_id', $business_id)
                    ->findOrFail($id);

                $job_sheet->delete();
                $job_sheet->media()->delete();

                $output = [
                    'success' => true,
                    'msg' => __('lang_v1.success'),
                ];
            } catch (\Exception $e) {
                $output = [
                    'success' => false,
                    'msg' => __('messages.something_went_wrong'),
                ];
            }

            return $output;
        }
    }

    /**
     * Show the form for editing the status
     *
     * @param  int  $id
     * @return Response
     */
    public function editStatus(
        $id
    ) {
        $business_id = request()->session()->get('user.business_id');

        if (
            ! (auth()->user()->can('superadmin') || ($this->moduleUtil->hasThePermissionInSubscription($business_id,
                'repair_module') && (auth()->user()->can('job_sheet.create') || auth()->user()->can('job_sheet.edit'))))
        ) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {
            $job_sheet = JobSheet::where('business_id', $business_id)->with(['status'])->findOrFail($id);

            $status_dropdown = RepairStatus::forDropdown($business_id, true);
            $status_template_tags = $this->repairUtil->getRepairStatusTemplateTags();

            return view('repair::job_sheet.partials.edit_status')
                ->with(compact('job_sheet', 'status_dropdown', 'status_template_tags'));
        }
    }

    public function transferUnitLocation(
        $id
    ) {
        $business_id = request()->session()->get('user.business_id');
        $business_locations = BusinessLocation::forDropdownAll($business_id, false);

        if (
            ! (auth()->user()->can('superadmin') || ($this->moduleUtil->hasThePermissionInSubscription($business_id,
                'repair_module') && (auth()->user()->can('job_sheet.create') || auth()->user()->can('job_sheet.edit'))))
        ) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {
            $job_sheet = JobSheet::where('business_id', $business_id)->with(['status'])->findOrFail($id);

            $status_dropdown = RepairStatus::forDropdown($business_id, true);
            $status_template_tags = $this->repairUtil->getRepairStatusTemplateTags();

            return view('repair::job_sheet.partials.transfer_unit')
                ->with(compact('job_sheet', 'status_dropdown', 'status_template_tags', 'business_locations'));
        }
    }

    public function updateTransferUnit(
        Request $request,
        $id
    ) {
        $business_id = request()->session()->get('user.business_id');

        if (
            ! (auth()->user()->can('superadmin') || ($this->moduleUtil->hasThePermissionInSubscription($business_id,
                'repair_module') && (auth()->user()->can('job_sheet.create') || auth()->user()->can('job_sheet.edit'))))
        ) {
            abort(403, 'Unauthorized action.');
        }

        if ($request->ajax()) {
            try {
                $input = $request->only([
                    'location_transfer_id',
                    'is_transfered',
                    'update_note',
                ]);

                $input['business_id'] = $business_id;
                $this->updateJobsheetLocations($input, $id);
                $job_sheet = JobSheet::where('business_id', $input['business_id'])->findOrFail($id);
                $business_locations = BusinessLocation::find($job_sheet->location_id);
                if ($business_locations->enable_whatsapps == 1) {
                    if ($job_sheet->is_transfered == 1) {
                        $this->whatsAppUtil->requestData('repair', $job_sheet, 'yes', $input['update_note']);
                    } else {
                        $this->whatsAppUtil->requestData('repair', $job_sheet, 'none', $input['update_note']);
                    }
                }

                $output = [
                    'success' => true,
                    'msg' => __('lang_v1.success'),
                ];
            } catch (Exception $e) {
                $output = [
                    'success' => false,
                    'msg' => __('messages.something_went_wrong'),
                ];
            }

            return $output;
        }
    }

    public function updateStatus(
        Request $request,
        $id
    ) {
        $business_id = request()->session()->get('user.business_id');

        if (
            ! (auth()->user()->can('superadmin') || ($this->moduleUtil->hasThePermissionInSubscription($business_id,
                'repair_module') && (auth()->user()->can('job_sheet.create') || auth()->user()->can('job_sheet.edit'))))
        ) {
            abort(403, 'Unauthorized action.');
        }

        if ($request->ajax()) {
            try {
                $input = $request->only([
                    'status_id',
                    'update_note',
                ]);

                $input['business_id'] = $business_id;

                if (! empty($request->input('send_sms'))) {
                    $input['send_sms'] = true;
                    $input['sms_body'] = $request->input('sms_body');
                }
                if (! empty($request->input('send_email'))) {
                    $input['send_email'] = true;
                    $input['email_body'] = $request->input('email_body');
                    $input['email_subject'] = $request->input('email_subject');
                }
                $status_id = $request->input('status_id');

                $status = RepairStatus::find($status_id);
                $job_sheet = JobSheet::where('business_id', $input['business_id'])->findOrFail($id);
                $business_locations = BusinessLocation::find($job_sheet->location_id);

                $this->updateJobsheetStatus($input, $id);
                if ($business_locations->enable_whatsapps == 1) {
                    if ($job_sheet->is_transfered == 1) {
                        $this->whatsAppUtil->requestData('repair', $job_sheet, 'yes', $input['update_note']);
                    } else {
                        $this->whatsAppUtil->requestData('repair', $job_sheet, 'none', $input['update_note']);
                    }
                }
                if ($status->is_completed_status == 1) {
                    $input['job_sheet_id'] = $id;
                    $request->session()->put('repair_status_update_data', $input);

                    return $output = ['success' => true];
                }

                if ($job_sheet->service_type == 'asoris_apps') {
                    if (env('SEND_FCM') == 'yes') {
                        $this->repairUtil->sendJobSheetFcm($job_sheet->id);  // send fcm if user install asoris apps
                    }
                    if ($job_sheet->status_id == 23) {
                        /* if ($business_locations->enable_whatsapps == 1) {
                            WhatsAppServices::sendWhatsAppStatus($job_sheet->id, env('WA_GATEWAY'), $input['update_note']);
                         } */
                        $data = [
                            'status' => 'completed',
                        ];
                        $order_id = Transaction::where('repair_job_sheet_id', $id)->first();
                        $woocommerce = $this->woocommerceUtil->woo_client($business_id);
                        $woocommerce->put('orders/'.$order_id->woocommerce_order_id.'', $data);

                        return $output = ['success' => true];
                    }
                }

                $output = [
                    'success' => true,
                    'msg' => __('lang_v1.success'),
                ];
            } catch (Exception $e) {
                $output = [
                    'success' => false,
                    'msg' => __('messages.something_went_wrong'),
                ];
            }

            return $output;
        }
    }

    private function updateJobsheetLocations(
        $input,
        $jobsheet_id
    ): void {
        $job_sheet = JobSheet::where('business_id',
            $input['business_id'])->findOrFail($jobsheet_id);
        $job_sheet->location_id_transfered = $input['location_transfer_id'];
        $job_sheet->is_transfered = $input['is_transfered'];
        $job_sheet->save();
        $businessName = BusinessLocation::select('name')->where('id', $job_sheet->location_id_transfered)->first();
        activity()
            ->performedOn($job_sheet)
            ->withProperties([
                'update_note' => $input['update_note'],
                'updated_status' => 'Unit ditransfer ke '.$businessName->name.' ',
            ])
            ->log('status_changed');
    }

    private function updateJobsheetStatus(
        $input,
        $jobsheet_id
    ): void {
        $business_id = request()->session()->get('user.business_id');
        $job_sheet = JobSheet::where('business_id', $input['business_id'])->findOrFail($jobsheet_id);
        $job_sheet->status_id = $input['status_id'];
        $job_sheet->save();
        // -- fix status invoice
        Transaction::where('repair_job_sheet_id',
            $job_sheet->id)->update(['repair_status_id' => $job_sheet->status_id]);
        if ($job_sheet->service_type == 'asoris_apps') {
            if ($job_sheet->status_id == 23) {
                $data = [
                    'status' => 'completed',
                ];
                $order_id = Transaction::where('repair_job_sheet_id', $job_sheet->id)->first();
                $woocommerce = $this->woocommerceUtil->woo_client($business_id);
                $woocommerce->put('orders/'.$order_id->woocommerce_order_id.'', $data);
                $output = ['success' => true];

                return;
            }
        }

        $status = RepairStatus::where('business_id', $input['business_id'])->findOrFail($input['status_id']);

        // send job sheet updates
        if (! empty($input['send_sms'])) {
            $sms_body = $input['sms_body'];
            $response = $this->repairUtil->sendJobSheetUpdateSmsNotification($sms_body, $job_sheet);
        }

        if (! empty($input['send_email'])) {
            $subject = $input['email_subject'];
            $body = $input['email_body'];
            $notification = [
                'subject' => $subject,
                'body' => $body,
            ];
            if (! empty($subject) && ! empty($body)) {
                $this->repairUtil->sendJobSheetUpdateEmailNotification($notification, $job_sheet);
            }
        }

        activity()
            ->performedOn($job_sheet)
            ->withProperties(['update_note' => $input['update_note'], 'updated_status' => $status->name])
            ->log('status_changed');
    }

    public function deleteJobSheetImage(
        Request $request,
        $id
    ) {
        $business_id = request()->session()->get('user.business_id');

        if (
            ! (auth()->user()->can('superadmin') || ($this->moduleUtil->hasThePermissionInSubscription(
                $business_id, 'repair_module') && (auth()->user()->can('job_sheet.view_assigned')
                || auth()->user()->can('job_sheet.view_all') || auth()->user()->can('job_sheet.create'))))
        ) {
            abort(403, 'Unauthorized action.');
        }

        if (request()->ajax()) {
            try {
                Media::deleteMedia($business_id, $id);

                $output = [
                    'success' => true,
                    'msg' => __('lang_v1.success'),
                ];
            } catch (\Exception $e) {
                $output = [
                    'success' => false,
                    'msg' => __('messages.something_went_wrong'),
                ];
            }

            return $output;
        }
    }

    public function addParts(
        $id
    ): Factory|View|Application {
        $business_id = request()->session()->get('user.business_id');

        if (
            ! (auth()->user()->can('superadmin') || ($this->moduleUtil->hasThePermissionInSubscription($business_id,
                'repair_module') && (auth()->user()->can('job_sheet.create') || auth()->user()->can('job_sheet.edit'))))
        ) {
            abort(403, 'Unauthorized action.');
        }

        $status_update_data = request()->session()->get('repair_status_update_data');

        $job_sheet = JobSheet::where('business_id', $business_id)->findOrFail($id);

        $parts = $job_sheet->getPartsUsed();

        $status_dropdown = RepairStatus::forDropdown($business_id, true);
        $status_template_tags = $this->repairUtil->getRepairStatusTemplateTags();

        return view('repair::job_sheet.add_parts')
            ->with(compact('job_sheet', 'parts', 'status_update_data', 'status_dropdown', 'status_template_tags'));
    }

    public function saveParts(
        Request $request,
        $id
    ): RedirectResponse {
        $business_id = request()->session()->get('user.business_id');
        if (
            ! (auth()->user()->can('superadmin') || ($this->moduleUtil->hasThePermissionInSubscription($business_id,
                'repair_module') && (auth()->user()->can('job_sheet.create') || auth()->user()->can('job_sheet.edit'))))
        ) {
            abort(403, 'Unauthorized action.');
        }

        try {
            $parts = $request->input('parts');
            $job_sheet = JobSheet::where('business_id', $business_id)->findOrFail($id);
            $job_sheet->parts = ! empty($parts) ? $parts : null;
            $job_sheet->save();

            if (! empty($request->session()->get('repair_status_update_data')) && ! empty($request->input('status_id'))) {
                $input = $request->only([
                    'status_id',
                    'update_note',
                ]);

                $input['business_id'] = $business_id;

                if (! empty($request->input('send_sms'))) {
                    $input['send_sms'] = true;
                    $input['sms_body'] = $request->input('sms_body');
                }
                if (! empty($request->input('send_email'))) {
                    $input['send_email'] = true;
                    $input['email_body'] = $request->input('email_body');
                    $input['email_subject'] = $request->input('email_subject');
                }

                $this->updateJobsheetStatus($input, $job_sheet->id);

                $request->session()->forget('repair_status_update_data');
            }

            $output = [
                'success' => true,
                'msg' => __('lang_v1.success'),
            ];
        } catch (\Exception $e) {
            \Log::emergency('File:'.$e->getFile().'Line:'.$e->getLine().'Message:'.$e->getMessage());
        }

        return redirect()
            ->action([__CLASS__, 'show', $job_sheet->id])
            ->with('status', [
                'success' => true,
                'msg' => __('lang_v1.success'),
            ]);
    }

    public function jobsheetPartRow(
        Request $request
    ) {
        if (request()->ajax()) {
            $variation_id = $request->input('variation_id');

            $business_id = $request->session()->get('user.business_id');
            $product = $this->productUtil->getDetailsFromVariation($variation_id, $business_id);

            $variation_name = $product->product_name.' - '.$product->sub_sku;
            $variation_id = $product->variation_id;
            $quantity = 1;
            $unit = $product->unit;

            return view('repair::job_sheet.partials.job_sheet_part_row')
                ->with(compact('variation_name', 'variation_id', 'quantity', 'unit'));
        }
    }

    /**
     * Show the specified resource.
     *
     * @param  int  $id
     * @return Application|Factory|View
     *
     * @throws MpdfException|Throwable
     */
    public function print(
        $id
    ) {
        $business_id = request()->session()->get('user.business_id');

        if (
            ! (auth()->user()->can('superadmin') || ($this->moduleUtil->hasThePermissionInSubscription($business_id,
                'repair_module') && (auth()->user()->can('job_sheet.view_assigned') || auth()->user()->can('job_sheet.view_all') || auth()->user()->can('job_sheet.create'))))
        ) {
            abort(403, 'Unauthorized action.');
        }

        $query = JobSheet::with('customer',
            'customer.business', 'technician', 'technicianClaim',
            'status', 'Brand', 'Device', 'deviceModel', 'businessLocation', 'invoices', 'media')
            ->where('business_id', $business_id);

        //    return dd($query);

        // if user is not admin or didn't have permission `job_sheet.view_all` get only assgined/created_by job sheet
        if (! ($this->commonUtil->is_admin(auth()->user(), $business_id) || auth()->user()->can('job_sheet.view_all'))) {
            $user_id = auth()->user()->id;
            $query->where(function ($q) use ($user_id) {
                $q->where('repair_job_sheets.service_staff', $user_id)
                    ->orWhere('repair_job_sheets.created_by', $user_id);
            });
        }
        $job_sheet = $query->findOrFail($id);
        $parts = $job_sheet->getPartsUsed();
        $business = Business::find($business_id);
        $repair_settings = json_decode($business->repair_settings, true);
        $html = view('repair::job_sheet.print_pdf')
            ->with(compact('job_sheet', 'repair_settings', 'parts'))->render();
        $mpdf = new Mpdf([
            'tempDir' => public_path('uploads/temp'),
            'mode' => 'utf-8',
            'autoScriptToLang' => true,
            'autoLangToFont' => true,
            'autoVietnamese' => true,
            'autoArabic' => true,
            'margin_top' => 8,
            'margin_bottom' => 8,
            'debug' => false,
        ]);
        $mpdf->useSubstitutions = true;
        $mpdf->curlAllowUnsafeSslRequests = true;
        $mpdf->SetTitle(__('repair::lang.job_sheet').' | '.$job_sheet->job_sheet_no.' | '.$job_sheet->customer->name);
        $mpdf->WriteHTML($html);
        $mpdf->Output('JOB_SHEET-'.$job_sheet->job_sheet_no.'-'.str_replace(' ', '-',
            $job_sheet->customer->name).'.pdf', 'I');

        return view('repair::job_sheet.print_pdf')
            ->with(compact('job_sheet', 'repair_settings', 'parts'));
    }

    public function getUploadDocs(
        $id
    ) {
        $business_id = request()->session()->get('user.business_id');

        if (
            ! (auth()->user()->can('superadmin') || ($this->moduleUtil->hasThePermissionInSubscription($business_id,
                'repair_module') && (auth()->user()->can('job_sheet.create') || auth()->user()->can('job_sheet.edit'))))
        ) {
            abort(403, 'Unauthorized action.');
        }

        $job_sheet = JobSheet::with(['media'])
            ->where('business_id', $business_id)
            ->findOrFail($id);

        return view('repair::job_sheet.upload_doc', compact('job_sheet'));
    }

    public function postUploadDocs(
        Request $request
    ): RedirectResponse {
        $business_id = request()->session()->get('user.business_id');

        if (
            ! (auth()->user()->can('superadmin') || ($this->moduleUtil->hasThePermissionInSubscription($business_id,
                'repair_module') && (auth()->user()->can('job_sheet.create') || auth()->user()->can('job_sheet.edit'))))
        ) {
            abort(403, 'Unauthorized action.');
        }

        try {
            $images = json_decode($request->input('images'), true);

            $job_sheet = JobSheet::where('business_id', $business_id)
                ->findOrFail($request->input('job_sheet_id'));

            if (! empty($images) && ! empty($job_sheet)) {
                Media::attachMediaToModel($job_sheet, $business_id, $images);
            }

            $output = [
                'success' => true,
                'msg' => __('lang_v1.success'),
            ];
        } catch (\Exception $e) {
            \Log::emergency('File:'.$e->getFile().'Line:'.$e->getLine().'Message:'.$e->getMessage());
            $output = [
                'success' => false,
                'msg' => __('messages.something_went_wrong'),
            ];
        }

        return redirect()
            ->action([__CLASS__, 'show', $job_sheet->id])
            ->with('status', [
                'success' => true,
                'msg' => __('lang_v1.success'),
            ]);
    }

    public function testLoopingParse(): array
    {
        // $parts = [];
        $sellsPart = $this->transactionUtil->getOrderFromOnline(1);
        $sellPartsId = $sellsPart->where('id', '26647')->firstOrFail();
        foreach ($sellPartsId->sell_lines as $sell_line) {
            $parts[] = $sell_line->variations->id;
        }

        return $parts;
    }
}
