<!DOCTYPE html>
<html>
<head>
    <title>Redirecting to iPay88...</title>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            padding: 50px;
            background-color: #f5f5f5;
        }
        .loading {
            font-size: 18px;
            color: #333;
        }
        .spinner {
            border: 4px solid #f3f3f3;
            border-top: 4px solid #3498db;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
            margin: 20px auto;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <div class="loading">
        <div class="spinner"></div>
        <p>Mengarahkan ke halaman pembayaran iPay88...</p>
        <p style="font-size: 14px; color: #666;">Mohon tunggu, jangan tutup halaman ini</p>
    </div>

    <form id="ipay88_form" method="POST" action="{{ $payment_url }}">
        <input type="hidden" name="MerchantCode" value="{{ $merchant_code }}">
        <input type="hidden" name="PaymentId" value="">
        <input type="hidden" name="RefNo" value="{{ $ref_no }}">
        <input type="hidden" name="Amount" value="{{ $amount }}">
        <input type="hidden" name="Currency" value="IDR">
        <input type="hidden" name="ProdDesc" value="Pembayaran Invoice {{ $transaction->invoice_no }}">
        <input type="hidden" name="UserName" value="{{ $customer_name }}">
        <input type="hidden" name="UserEmail" value="test@example.com">
        <input type="hidden" name="UserContact" value="{{ $customer_phone }}">
        <input type="hidden" name="Remark" value="Transaction ID: {{ $transaction->id }}">
        <input type="hidden" name="Lang" value="UTF-8">
        <input type="hidden" name="Signature" value="{{ $signature }}">
        <input type="hidden" name="ResponseURL" value="{{ $return_url }}">
        <input type="hidden" name="BackendURL" value="{{ $response_url }}">
        <input type="hidden" name="ReturnURL" value="{{ $return_url }}">
    </form>

    <script>
        // Auto submit form
        document.getElementById('ipay88_form').submit();
    </script>
</body>
</html>

