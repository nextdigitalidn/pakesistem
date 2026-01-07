<?php

namespace Modules\Repair\Http\Controllers\Api;

use App\Brands;
use App\Business;
use App\BusinessLocation;
use App\Category;
use App\Contact;
use App\User;
use App\Utils\ContactUtil;
use App\Utils\TransactionUtil;
use App\Utils\Util;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Repair\Entities\JobSheet;
use Modules\WhatsApp\Http\Controllers\WhatsAppController;

class JobsheetController extends Controller
{
    protected TransactionUtil $transactionUtil;

    protected Util $commonUtil;

    protected WhatsAppController $whatsAppUtil;

    protected ContactUtil $contactUtil;

    public function __construct(
        TransactionUtil $transactionUtil,
        Util $commonUtil,
        WhatsAppController $whatsAppUtil,
        ContactUtil $contactUtil
    ) {
        $this->transactionUtil = $transactionUtil;
        $this->commonUtil = $commonUtil;
        $this->whatsAppUtil = $whatsAppUtil;
        $this->contactUtil = $contactUtil;
    }

    public function showJobsheets(Request $request): \Illuminate\Http\JsonResponse
    {
        $userDefault = User::find(83);
        $businessId = $userDefault->business_id;

        $query = JobSheet::select('id', 'job_sheet_no', 'status_id', 'contact_id', 'location_id')->with([
            'customer:id,name,contact_id,mobile',
            'status:id,name,id', 'businessLocation:id,name', 'invoices:id,repair_job_sheet_id,invoice_no,transaction_date,payment_status',
        ])
            ->whereHas('invoices', function ($invoice) use ($request) {
                $invoice->where('invoice_no', $request->invoice_no);
            })
            ->where('business_id', $businessId);

        return response()->json([
            'success' => true,
            'data' => $query->first(),
        ]);
    }

    /**
     * Return dropdown data for Jobsheet
     */
    public function dropdowns(Request $request): \Illuminate\Http\JsonResponse
    {
        $business_id = $request->user()->business_id ?? $request->get('business_id');

        if (! $business_id) {
            return response()->json([
                'success' => false,
                'message' => 'Business ID is required',
            ], 422);
        }

        $device_models = \Modules\Repair\Entities\DeviceModel::where('business_id', $business_id)
            ->select('id', 'name', 'brand_id', 'device_id')
            ->get()
            ->map(function ($row) {
                return [
                    'id' => $row->id,
                    'name' => $row->name,
                    'brand_id' => $row->brand_id,
                    'device_id' => $row->device_id,
                ];
            });

        $brands = collect(Brands::forDropdown($business_id, false, true))
            ->map(function ($name, $id) {
                return [
                    'id' => $id,
                    'name' => $name,
                ];
            })
            ->values();

        $devices = collect(Category::forDropdown($business_id, 'device'))
            ->map(function ($name, $id) {
                return [
                    'id' => $id,
                    'name' => $name,
                ];
            })
            ->values();

        return response()->json([
            'success' => true,
            'data' => [
                'device_models' => $device_models,
                'brands' => $brands,
                'devices' => $devices,
            ],
        ]);
    }

    public function getDeviceModelsByBrand(Request $request): \Illuminate\Http\JsonResponse
    {
        $business_id = $request->user()->business_id ?? $request->get('business_id');
        $brand_id = $request->get('brand_id');

        if (! $business_id || ! $brand_id) {
            return response()->json([
                'success' => false,
                'message' => 'Business ID and Brand ID are required',
            ], 422);
        }

        $device_models = \Modules\Repair\Entities\DeviceModel::where('business_id', $business_id)
            ->where('brand_id', $brand_id)
            ->select('id', 'name', 'brand_id', 'device_id')
            ->get()
            ->map(function ($row) {
                return [
                    'id' => $row->id,
                    'name' => $row->name,
                    'brand_id' => $row->brand_id,
                    'device_id' => $row->device_id,
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $device_models,
        ]);
    }

    public function getDevices(Request $request): \Illuminate\Http\JsonResponse
    {
        $business_id = $request->user()->business_id ?? $request->get('business_id');

        if (! $business_id) {
            return response()->json([
                'success' => false,
                'message' => 'Business ID is required',
            ], 422);
        }

        $devices = collect(\App\Category::forDropdown($business_id, 'device'))
            ->map(function ($name, $id) {
                return [
                    'id' => $id,
                    'name' => $name,
                ];
            })
            ->values();

        return response()->json([
            'success' => true,
            'data' => $devices,
        ]);
    }

    public function getBrands(Request $request): \Illuminate\Http\JsonResponse
    {
        $business_id = $request->user()->business_id ?? $request->get('business_id');
        if (! $business_id) {
            return response()->json([
                'success' => false,
                'message' => 'Business ID and Brand ID are required',
            ], 422);
        }
        $brands = collect(Brands::forDropdown($business_id, false, true))
            ->map(function ($name, $id) {
                return [
                    'id' => $id,
                    'name' => $name,
                ];
            })
            ->values();

        return response()->json([
            'success' => true,
            'data' => $brands,
        ]);
    }

    public function store(Request $request): ?\Illuminate\Http\JsonResponse
    {

        try {
            $business_id = 3;

            $input = $request->only(
                'is_transfered',
                'repair_type',
                'contact_id',
                'service_type',
                'brand_id',
                'device_id',
                'device_model_id',
                'security_pwd',
                'security_pattern',
                'serial_no',
                'status_id',
                'delivery_date',
                'estimated_cost',
                'product_configuration',
                'defects',
                'product_condition',
                'service_staff',
                'location_id',
                'pick_up_on_site_addr',
                'comment_by_ss',
                'custom_field_1',
                'custom_field_2',
                'custom_field_3',
                'custom_field_4',
                'custom_field_5'
            );

            $business_locations = BusinessLocation::find(51);

            // Handle service_type asoris_apps

            // Format tanggal
            if (! empty($input['delivery_date'])) {
                $input['delivery_date'] = $this->commonUtil->uf_date($input['delivery_date'], true);
            }

            // Format biaya
            if (! empty($input['estimated_cost'])) {
                $input['estimated_cost'] = $this->commonUtil->num_uf($input['estimated_cost']);
            }

            // Checklist
            if (! empty($request->input('repair_checklist'))) {
                $input['checklist'] = $request->input('repair_checklist');
            }

            DB::beginTransaction();

            // Generate reference number
            $ref_count = $this->commonUtil->setAndGetReferenceCount('job_sheet', $business_id);
            $business = Business::find($business_id);
            $repair_settings = json_decode($business->repair_settings, true);

            $job_sheet_prefix = $repair_settings['job_sheet_prefix'] ?? '';
            $input['job_sheet_no'] = $this->commonUtil->generateReferenceNumber(
                'job_sheet',
                $ref_count,
                null,
                $job_sheet_prefix
            );

            $input['created_by'] = 165;
            $input['business_id'] = $business_id;

            $job_sheet = JobSheet::create($input);

            if ($business_locations->enable_whatsapps == 1) {
                if ($job_sheet->is_transfered == 1) {
                    $this->whatsAppUtil->requestData('repair', $job_sheet, 'yes', '-');
                } else {
                    $this->whatsAppUtil->requestData('repair', $job_sheet, 'none', '-');
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Job sheet created successfully',
                'data' => $job_sheet,
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Jobsheet store error: '.$e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to create job sheet',
                'error' => $e->getMessage().$e->getFile(),
            ], 500);
        }
    }

    public function checkCustomerFind(Request $request)
    {
        $phone = $request->input('phone');

        if (empty($phone)) {
            return response()->json([
                'success' => false,
                'message' => 'Phone is required',
            ], 400);
        }

        $contact = Contact::where('mobile', $phone)->where('business_id', 3)->first();

        if ($contact) {
            return response()->json([
                'success' => true,
                'data' => $contact,
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Customer not found',
        ], 404);
    }

    public function checkCustomer(Request $request): ?\Illuminate\Http\JsonResponse
    {
        try {
            $request->validate([
                'phone' => 'required',
            ]);

            $phone = $request->phone;

            // Cek dulu di table contacts
            $contact = \App\Contact::where('mobile', $phone)->first();

            if ($contact) {
                return response()->json([
                    'success' => true,
                    'data' => $contact,
                ]);
            }

            // Kalau tidak ada → create baru
            $input = [
                'type' => 'customer',
                'first_name' => $request->first_name,
                'mobile' => $phone,
                'business_id' => 3,
                'created_by' => 1,
                'email' => $request->email,
            ];

            // Biar ada full name juga
            $input['name'] = $request->first_name;

            DB::beginTransaction();
            $newContact = $this->contactUtil->createNewContact($input);
            DB::commit();

            return response()->json([
                'success' => true,
                'data' => $newContact['data'],
                'message' => 'Contact baru dibuat karena belum ada.',
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Contact findOrCreate error: '.$e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Gagal create/find contact',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
