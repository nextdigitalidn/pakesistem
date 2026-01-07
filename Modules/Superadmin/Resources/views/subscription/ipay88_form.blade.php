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
        <input type="hidden" name="ProdDesc" value="{{ $prod_desc }}">
        <input type="hidden" name="UserName" value="{{ $user_name }}">
        <input type="hidden" name="UserEmail" value="{{ $user_email }}">
        <input type="hidden" name="UserContact" value="{{ $user_contact }}">
        <input type="hidden" name="Remark" value="{{ $remark }}">
        <input type="hidden" name="Lang" value="UTF-8">
        <input type="hidden" name="Signature" value="{{ $signature }}">
        <input type="hidden" name="ResponseURL" value="{{ $response_url }}">
        <input type="hidden" name="BackendURL" value="{{ $backend_url }}">
    </form>

    <script>
        // Auto submit form
        document.getElementById('ipay88_form').submit();
    </script>
</body>
</html>
