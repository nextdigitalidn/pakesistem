<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\ApiController;
use App\Contact;
use App\AccountTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class CustomerController extends ApiController
{
    /**
     * Get all customers with pagination
     * GET /api/android/v1/customers
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $businessId = $user->business_id;
        $page = $request->get('page', 1);
        $perPage = $request->get('per_page', 20);
        $search = $request->get('q');
        $type = $request->get('type', 'customer');

        $query = Contact::where('business_id', $businessId)
            ->where('type', $type)
            ->where('is_active', 1)
            ->with(['contact_group']);

        // Search filter
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('mobile', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('customer_group_name', 'like', "%{$search}%");
            });
        }

        // Customer group filter
        $groupId = $request->get('group_id');
        if ($groupId) {
            $query->where('contact_group_id', $groupId);
        }

        $customers = $query->orderBy('name', 'asc')
            ->paginate($perPage, ['*'], 'page', $page);

        $formattedCustomers = $customers->getCollection()->map(function ($customer) {
            return $this->formatCustomer($customer);
        });

        return $this->successResponse([
            'customers' => $formattedCustomers,
            'pagination' => [
                'current_page' => $customers->currentPage(),
                'last_page' => $customers->lastPage(),
                'per_page' => $customers->perPage(),
                'total' => $customers->total(),
            ],
        ], 'Customers retrieved successfully');
    }

    /**
     * Search customers
     * GET /api/android/v1/customers/search
     */
    public function search(Request $request)
    {
        $user = $request->user();
        $businessId = $user->business_id;
        $q = $request->get('q');
        $limit = $request->get('limit', 20);

        if (!$q) {
            return $this->errorResponse('Query pencarian diperlukan');
        }

        $customers = Contact::where('business_id', $businessId)
            ->where('type', 'customer')
            ->where('is_active', 1)
            ->where(function ($query) use ($q) {
                $query->where('name', 'like', "%{$q}%")
                      ->orWhere('mobile', 'like', "%{$q}%")
                      ->orWhere('email', 'like', "%{$q}%");
            })
            ->limit($limit)
            ->get();

        $formattedCustomers = $customers->map(function ($customer) {
            return $this->formatCustomer($customer);
        });

        return $this->successResponse([
            'customers' => $formattedCustomers,
            'count' => $formattedCustomers->count(),
        ], 'Search results');
    }

    /**
     * Get customer details
     * GET /api/android/v1/customers/{id}
     */
    public function show(Request $request, $id)
    {
        $user = $request->user();
        $businessId = $user->business_id;

        $customer = Contact::where('business_id', $businessId)
            ->where('id', $id)
            ->where('is_active', 1)
            ->first();

        if (!$customer) {
            return $this->notFound('Customer tidak ditemukan');
        }

        return $this->successResponse([
            'customer' => $this->formatCustomer($customer, true),
        ], 'Customer details');
    }

    /**
     * Create new customer
     * POST /api/android/v1/customers
     */
    public function store(Request $request)
    {
        $user = $request->user();
        $businessId = $user->business_id;

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'type' => 'required|in:customer,supplier,both',
            'mobile' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'zip_code' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:100',
            'contact_group_id' => 'nullable|exists:customer_groups,id',
            'tax_number' => 'nullable|string|max:50',
            'credit_limit' => 'nullable|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return $this->validationError($validator->errors());
        }

        // Check if mobile already exists
        if ($request->mobile) {
            $exists = Contact::where('business_id', $businessId)
                ->where('mobile', $request->mobile)
                ->where('is_active', 1)
                ->exists();

            if ($exists) {
                return $this->errorResponse('Nomor HP sudah terdaftar');
            }
        }

        // Check if email already exists
        if ($request->email) {
            $exists = Contact::where('business_id', $businessId)
                ->where('email', $request->email)
                ->where('is_active', 1)
                ->exists();

            if ($exists) {
                return $this->errorResponse('Email sudah terdaftar');
            }
        }

        $customer = Contact::create([
            'business_id' => $businessId,
            'type' => $request->type ?? 'customer',
            'name' => $request->name,
            'mobile' => $request->mobile,
            'email' => $request->email,
            'alternate_number' => $request->alternate_number,
            'landline' => $request->landline,
            'address' => $request->address,
            'city' => $request->city,
            'state' => $request->state,
            'zip_code' => $request->zip_code,
            'country' => $request->country,
            'contact_group_id' => $request->contact_group_id,
            'tax_number' => $request->tax_number,
            'credit_limit' => $request->credit_limit ?? 0,
            'is_active' => 1,
        ]);

        return $this->successResponse([
            'customer' => $this->formatCustomer($customer),
        ], 'Customer berhasil dibuat', 201);
    }

    /**
     * Update customer
     * PUT /api/android/v1/customers/{id}
     */
    public function update(Request $request, $id)
    {
        $user = $request->user();
        $businessId = $user->business_id;

        $customer = Contact::where('business_id', $businessId)
            ->where('id', $id)
            ->where('is_active', 1)
            ->first();

        if (!$customer) {
            return $this->notFound('Customer tidak ditemukan');
        }

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'mobile' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'contact_group_id' => 'nullable|exists:customer_groups,id',
            'tax_number' => 'nullable|string|max:50',
            'credit_limit' => 'nullable|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return $this->validationError($validator->errors());
        }

        // Check if mobile already exists (excluding current customer)
        if ($request->mobile) {
            $exists = Contact::where('business_id', $businessId)
                ->where('mobile', $request->mobile)
                ->where('is_active', 1)
                ->where('id', '!=', $id)
                ->exists();

            if ($exists) {
                return $this->errorResponse('Nomor HP sudah terdaftar');
            }
        }

        // Check if email already exists (excluding current customer)
        if ($request->email) {
            $exists = Contact::where('business_id', $businessId)
                ->where('email', $request->email)
                ->where('is_active', 1)
                ->where('id', '!=', $id)
                ->exists();

            if ($exists) {
                return $this->errorResponse('Email sudah terdaftar');
            }
        }

        $customer->update($request->only([
            'name', 'mobile', 'email', 'alternate_number', 'landline',
            'address', 'city', 'state', 'zip_code', 'country',
            'contact_group_id', 'tax_number', 'credit_limit'
        ]));

        return $this->successResponse([
            'customer' => $this->formatCustomer($customer),
        ], 'Customer berhasil diperbarui');
    }

    /**
     * Get customer balance
     * GET /api/android/v1/customers/{id}/balance
     */
    public function balance(Request $request, $id)
    {
        $user = $request->user();
        $businessId = $user->business_id;

        $customer = Contact::where('business_id', $businessId)
            ->where('id', $id)
            ->where('is_active', 1)
            ->first();

        if (!$customer) {
            return $this->notFound('Customer tidak ditemukan');
        }

        // Calculate balance from account transactions
        $openingBalance = $customer->opening_balance ?? 0;
        
        $totalSell = DB::table('transactions')
            ->where('business_id', $businessId)
            ->where('contact_id', $id)
            ->where('type', 'sell')
            ->where('status', 'final')
            ->sum('final_total');

        $totalPayment = DB::table('transaction_payments')
            ->whereHas('transaction', function ($q) use ($businessId, $id) {
                $q->where('business_id', $businessId)
                  ->where('contact_id', $id);
            })
            ->sum('amount');

        $balance = $openingBalance + $totalSell - $totalPayment;

        return $this->successResponse([
            'customer_id' => $id,
            'customer_name' => $customer->name,
            'opening_balance' => (float) $openingBalance,
            'total_sales' => (float) $totalSell,
            'total_payments' => (float) $totalPayment,
            'current_balance' => (float) $balance,
            'credit_limit' => (float) $customer->credit_limit,
            'available_credit' => (float) ($customer->credit_limit - $balance),
        ], 'Customer balance');
    }

    /**
     * Get customer transactions
     * GET /api/android/v1/customers/{id}/transactions
     */
    public function transactions(Request $request, $id)
    {
        $user = $request->user();
        $businessId = $user->business_id;
        $page = $request->get('page', 1);
        $perPage = $request->get('per_page', 20);
        $type = $request->get('type'); // sell, purchase, payment

        $customer = Contact::where('business_id', $businessId)
            ->where('id', $id)
            ->where('is_active', 1)
            ->first();

        if (!$customer) {
            return $this->notFound('Customer tidak ditemukan');
        }

        $query = DB::table('transactions')
            ->where('business_id', $businessId)
            ->where('contact_id', $id)
            ->whereIn('status', ['final', 'draft']);

        if ($type) {
            $query->where('type', $type);
        }

        $transactions = $query->orderBy('created_at', 'desc')
            ->paginate($perPage, ['*'], 'page', $page);

        $formattedTransactions = collect($transactions->items())->map(function ($trx) {
            return [
                'id' => $trx->id,
                'invoice_no' => $trx->invoice_no,
                'type' => $trx->type,
                'status' => $trx->status,
                'payment_status' => $trx->payment_status,
                'total' => (float) $trx->final_total,
                'date' => $trx->transaction_date,
            ];
        });

        return $this->successResponse([
            'customer' => [
                'id' => $customer->id,
                'name' => $customer->name,
            ],
            'transactions' => $formattedTransactions,
            'pagination' => [
                'current_page' => $transactions->currentPage(),
                'last_page' => $transactions->lastPage(),
                'per_page' => $transactions->perPage(),
                'total' => $transactions->total(),
            ],
        ], 'Customer transactions');
    }

    /**
     * Get customer groups
     * GET /api/android/v1/customers/groups
     */
    public function groups(Request $request)
    {
        $user = $request->user();
        $businessId = $user->business_id;

        $groups = \App\CustomerGroup::where('business_id', $businessId)
            ->where('is_active', 1)
            ->orderBy('name', 'asc')
            ->get();

        $formattedGroups = $groups->map(function ($group) {
            return [
                'id' => $group->id,
                'name' => $group->name,
                'description' => $group->description,
            ];
        });

        return $this->successResponse([
            'groups' => $formattedGroups,
        ], 'Customer groups');
    }

    /**
     * Format customer data
     */
    private function formatCustomer($customer, $fullDetails = false)
    {
        $formatted = [
            'id' => $customer->id,
            'name' => $customer->name,
            'mobile' => $customer->mobile,
            'email' => $customer->email,
            'type' => $customer->type,
            'contact_group_id' => $customer->contact_group_id,
            'contact_group_name' => $customer->contact_group->name ?? null,
            'credit_limit' => (float) $customer->credit_limit,
        ];

        if ($fullDetails) {
            $formatted['address'] = $customer->address;
            $formatted['city'] = $customer->city;
            $formatted['state'] = $customer->state;
            $formatted['zip_code'] = $customer->zip_code;
            $formatted['country'] = $customer->country;
            $formatted['tax_number'] = $customer->tax_number;
            $formatted['created_at'] = $customer->created_at->format('Y-m-d H:i:s');
            $formatted['updated_at'] = $customer->updated_at->format('Y-m-d H:i:s');
        }

        return $formatted;
    }
}

