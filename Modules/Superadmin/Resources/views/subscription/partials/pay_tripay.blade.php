<div class="col-md-12">
    <a href="{{ action([\Modules\Superadmin\Http\Controllers\SubscriptionController::class, 'tripayCheckout'], [$package->id]) }}" class="btn btn-primary btn-block btn-lg">
        <i class="fas fa-qrcode"></i> Pay with Tripay
    </a>
</div>
