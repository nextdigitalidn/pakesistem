<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\ApiController;
use App\TransactionPayment;
use App\Transaction;
use App\PaymentAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class PaymentController extends ApiController
{
    /**
     * Get all payments
     * GET /api/android/v1/payments
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $businessId = $user->business_id;
        $page = $request->get('page', 1);
        $perPage = $request->get('per_page', 20);
        $type = $request->get('type'); // sell, purchase
        $method = $request->get('method');
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');

        $query = TransactionPayment::whereHas('transaction', function ($q) use ($businessId) {
                $q->where('business_id', $businessId);
            })
            ->with(['transaction.contact', 'transaction.location']);

        if ($type) {
            $query->whereHas('transaction', function ($q) use ($type) {
                $q->where('type', $type);
            });
        }

        if ($method) {
            $query->where('method', $method);
        }

        if ($startDate && $endDate) {
            $query->whereBetween('paid_on', [$startDate, $endDate]);
        }

        $payments = $query->orderBy('created_at', 'desc')
            ->paginate($perPage, ['*'], 'page', $page);

        $formattedPayments = $payments->getCollection()->map(function ($payment) {
            return $this->formatPayment($payment);
        });

        return $this->successResponse([
            'payments' => $formattedPayments,
            'pagination' => [
                'current_page' => $payments->currentPage(),
                'last_page' => $payments->lastPage(),
                'per_page' => $payments->perPage(),
                'total' => $payments->total(),
            ],
        ], 'Payments retrieved successfully');
    }

    /**
     * Get payment details
     * GET /api/android/v1/payments/{id}
     */
    public function show(Request $request, $id)
    {
        $user = $request->user();
        $businessId = $user->business_id;

        $payment = TransactionPayment::whereHas('transaction', function ($q) use ($businessId) {
                $q->where('business_id', $businessId);
            })
            ->where('id', $id)
            ->with(['transaction.contact', 'transaction.location', 'payment_account'])
            ->first();

        if (!$payment) {
            return $this->notFound('Pembayaran tidak ditemukan');
        }

        return $this->successResponse([
            'payment' => $this->formatPayment($payment, true),
        ], 'Payment details');
    }

    /**
     * Create payment
     * POST /api/android/v1/payments
     */
    public function store(Request $request)
    {
        $user = $request->user();
        $businessId = $user->business_id;

        $validator = Validator::make($request->all(), [
            'transaction_id' => 'required|exists:transactions,id',
            'amount' => 'required|numeric|min:0.01',
            'method' => 'required|in:cash,card,transfer,cheque,other',
            'card_number' => 'nullable|string|max:50',
            'card_holder_name' => 'nullable|string|max:100',
            'card_transaction_no' => 'nullable|string|max:50',
            'bank_name' => 'nullable|string|max:100',
            'cheque_number' => 'nullable|string|max:50',
            'bank_deposit_slip' => 'nullable|string|max:100',
            'note' => 'nullable|string|max:500',
            'payment_account_id' => 'nullable|exists:payment_accounts,id',
        ]);

        if ($validator->fails()) {
            return $this->validationError($validator->errors());
        }

        // Verify transaction exists and belongs to business
        $transaction = Transaction::where('business_id', $businessId)
            ->where('id', $request->transaction_id)
            ->first();

        if (!$transaction) {
            return $this->notFound('Transaksi tidak ditemukan');
        }

        // Check if payment amount exceeds remaining balance
        $totalPaid = TransactionPayment::where('transaction_id', $request->transaction_id)->sum('amount');
        $remaining = $transaction->final_total - $totalPaid;

        if ($request->amount > $remaining) {
            return $this->errorResponse('Jumlah pembayaran melebihi total tagihan. Sisa: ' . $remaining);
        }

        DB::beginTransaction();

        try {
            $payment = TransactionPayment::create([
                'transaction_id' => $request->transaction_id,
                'amount' => $request->amount,
                'method' => $request->method,
                'card_number' => $request->card_number,
                'card_holder_name' => $request->card_holder_name,
                'card_transaction_no' => $request->card_transaction_no,
                'bank_name' => $request->bank_name,
                'cheque_number' => $request->cheque_number,
                'bank_deposit_slip' => $request->bank_deposit_slip,
                'note' => $request->note,
                'payment_account_id' => $request->payment_account_id,
                'paid_on' => now(),
                'created_by' => $user->id,
            ]);

            // Update transaction payment status
            $newTotalPaid = $totalPaid + $request->amount;
            if ($newTotalPaid >= $transaction->final_total) {
                $transaction->update(['payment_status' => 'paid']);
            } else {
                $transaction->update(['payment_status' => 'partial']);
            }

            DB::commit();

            return $this->successResponse([
                'payment' => $this->formatPayment($payment, true),
                'transaction' => [
                    'id' => $transaction->id,
                    'payment_status' => $transaction->payment_status,
                    'remaining_balance' => $transaction->final_total - $newTotalPaid,
                ],
            ], 'Pembayaran berhasil', 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->errorResponse('Gagal membuat pembayaran: ' . $e->getMessage());
        }
    }

    /**
     * Get payment methods
     * GET /api/android/v1/payments/methods
     */
    public function methods(Request $request)
    {
        $user = $request->user();
        $businessId = $user->business_id;

        $methods = [
            ['value' => 'cash', 'label' => 'Tunai', 'enabled' => true],
            ['value' => 'card', 'label' => 'Kartu Debit/Kredit', 'enabled' => true],
            ['value' => 'transfer', 'label' => 'Transfer Bank', 'enabled' => true],
            ['value' => 'cheque', 'label' => 'Cek', 'enabled' => true],
            ['value' => 'other', 'label' => 'Lainnya', 'enabled' => true],
        ];

        // Get active payment accounts
        $paymentAccounts = PaymentAccount::where('business_id', $businessId)
            ->where('is_active', 1)
            ->get();

        $formattedAccounts = $paymentAccounts->map(function ($account) {
            return [
                'id' => $account->id,
                'name' => $account->name,
                'account_number' => $account->account_number,
                'type' => $account->type,
            ];
        });

        return $this->successResponse([
            'methods' => $methods,
            'payment_accounts' => $formattedAccounts,
        ], 'Payment methods');
    }

    /**
     * Process cash payment
     * POST /api/android/v1/payments/cash
     */
    public function cash(Request $request)
    {
        $request->merge(['method' => 'cash']);
        return $this->store($request);
    }

    /**
     * Process transfer payment
     * POST /api/android/v1/payments/transfer
     */
    public function transfer(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'transaction_id' => 'required|exists:transactions,id',
            'amount' => 'required|numeric|min:0.01',
            'bank_name' => 'required|string|max:100',
            'bank_deposit_slip' => 'nullable|string|max:100',
            'note' => 'nullable|string|max:500',
            'payment_account_id' => 'nullable|exists:payment_accounts,id',
        ]);

        if ($validator->fails()) {
            return $this->validationError($validator->errors());
        }

        $request->merge(['method' => 'transfer']);
        return $this->store($request);
    }

    /**
     * Process card payment
     * POST /api/android/v1/payments/card
     */
    public function card(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'transaction_id' => 'required|exists:transactions,id',
            'amount' => 'required|numeric|min:0.01',
            'card_number' => 'nullable|string|max:50',
            'card_holder_name' => 'nullable|string|max:100',
            'card_transaction_no' => 'nullable|string|max:50',
            'note' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return $this->validationError($validator->errors());
        }

        $request->merge(['method' => 'card']);
        return $this->store($request);
    }

    /**
     * Get payments by order
     * GET /api/android/v1/payments/order/{orderId}
     */
    public function byOrder(Request $request, $orderId)
    {
        $user = $request->user();
        $businessId = $user->business_id;

        $transaction = Transaction::where('business_id', $businessId)
            ->where('id', $orderId)
            ->first();

        if (!$transaction) {
            return $this->notFound('Transaksi tidak ditemukan');
        }

        $payments = TransactionPayment::where('transaction_id', $orderId)
            ->orderBy('created_at', 'desc')
            ->get();

        $totalPaid = $payments->sum('amount');
        $remaining = $transaction->final_total - $totalPaid;

        $formattedPayments = $payments->map(function ($payment) {
            return $this->formatPayment($payment);
        });

        return $this->successResponse([
            'transaction' => [
                'id' => $transaction->id,
                'invoice_no' => $transaction->invoice_no,
                'total' => (float) $transaction->final_total,
            ],
            'payments' => $formattedPayments,
            'summary' => [
                'total_paid' => (float) $totalPaid,
                'remaining_balance' => (float) max(0, $remaining),
                'payment_status' => $transaction->payment_status,
            ],
        ], 'Payments for order');
    }

    /**
     * Refund payment
     * POST /api/android/v1/payments/{id}/refund
     */
    public function refund(Request $request, $id)
    {
        $user = $request->user();
        $businessId = $user->business_id;

        $payment = TransactionPayment::whereHas('transaction', function ($q) use ($businessId) {
                $q->where('business_id', $businessId);
            })
            ->where('id', $id)
            ->first();

        if (!$payment) {
            return $this->notFound('Pembayaran tidak ditemukan');
        }

        $validator = Validator::make($request->all(), [
            'amount' => 'required|numeric|min:0.01|max:' . $payment->amount,
            'reason' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return $this->validationError($validator->errors());
        }

        DB::beginTransaction();

        try {
            // Create refund record
            $refund = TransactionPayment::create([
                'transaction_id' => $payment->transaction_id,
                'amount' => -$request->amount, // Negative amount for refund
                'method' => $payment->method,
                'card_number' => $payment->card_number,
                'bank_name' => $payment->bank_name,
                'cheque_number' => $payment->cheque_number,
                'note' => 'Refund: ' . ($request->reason ?? 'No reason provided'),
                'paid_on' => now(),
                'created_by' => $user->id,
            ]);

            // Update transaction payment status
            $transaction = $payment->transaction;
            $totalPaid = TransactionPayment::where('transaction_id', $transaction->id)->sum('amount');

            if ($totalPaid <= 0) {
                $transaction->update(['payment_status' => 'due']);
            } elseif ($totalPaid < $transaction->final_total) {
                $transaction->update(['payment_status' => 'partial']);
            }

            DB::commit();

            return $this->successResponse([
                'refund' => $this->formatPayment($refund),
            ], 'Refund berhasil');
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->errorResponse('Gagal memproses refund: ' . $e->getMessage());
        }
    }

    /**
     * Format payment data
     */
    private function formatPayment($payment, $fullDetails = false)
    {
        $formatted = [
            'id' => $payment->id,
            'transaction_id' => $payment->transaction_id,
            'invoice_no' => $payment->transaction->invoice_no ?? null,
            'customer_id' => $payment->transaction->contact_id ?? null,
            'customer_name' => $payment->transaction->contact->name ?? null,
            'amount' => (float) $payment->amount,
            'method' => $payment->method,
            'method_label' => $this->getMethodLabel($payment->method),
            'paid_on' => $payment->paid_on ? $payment->paid_on->format('Y-m-d H:i:s') : null,
            'created_at' => $payment->created_at->format('Y-m-d H:i:s'),
        ];

        if ($fullDetails) {
            $formatted['card_number'] = $payment->card_number;
            $formatted['card_holder_name'] = $payment->card_holder_name;
            $formatted['card_transaction_no'] = $payment->card_transaction_no;
            $formatted['bank_name'] = $payment->bank_name;
            $formatted['cheque_number'] = $payment->cheque_number;
            $formatted['bank_deposit_slip'] = $payment->bank_deposit_slip;
            $formatted['note'] = $payment->note;
            $formatted['payment_account'] = $payment->payment_account ? [
                'id' => $payment->payment_account->id,
                'name' => $payment->payment_account->name,
            ] : null;
        }

        return $formatted;
    }

    /**
     * Get payment method label
     */
    private function getMethodLabel($method)
    {
        $labels = [
            'cash' => 'Tunai',
            'card' => 'Kartu',
            'transfer' => 'Transfer Bank',
            'cheque' => 'Cek',
            'other' => 'Lainnya',
        ];

        return $labels[$method] ?? ucfirst($method);
    }
}

