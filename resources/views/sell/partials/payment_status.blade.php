<a href="{{ action([\App\Http\Controllers\TransactionPaymentController::class, 'show'], [$id])}}" class="view_payment_modal payment-status-label" data-orig-value="{{$payment_status}}" data-status-name="{{__('lang_v1.' . $payment_status)}}" style="text-decoration: none;">
    <span class="label @payment_status($payment_status)" style="padding: 5px 10px; font-size: 12px; font-weight: 500; border-radius: 4px; display: inline-block;">
        <i class="fas fa-money-bill-wave" style="margin-right: 5px;"></i>{{__('lang_v1.' . $payment_status)}}
    </span>
</a>