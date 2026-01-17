# 📋 Rencana Pengembangan API Android PakeSistem

## Status Saat Ini

### ✅ SEMUA CONTROLLER TELAH SELESAI

| Controller | Status | Endpoint Count |
|------------|--------|----------------|
| **AuthController** | ✅ Selesai | 5 |
| **ApiController** | ✅ Selesai | Base Class |
| **DashboardController** | ✅ Selesai | 8 |
| **CategoryController** | ✅ Selesai | 6 |
| **LocationController** | ✅ Selesai | 5 |
| **CartController** | ✅ Selesai | 8 |
| **ProductController** | ✅ Selesai | 6 |
| **CustomerController** | ✅ Selesai | 7 |
| **OrderController** | ✅ Selesai | 8 |
| **PaymentController** | ✅ Selesai | 8 |
| **ReportController** | ✅ Selesai | 8 |

**Total Endpoints: 69+ API Endpoints**

---

## 📌 Rencana Pengembangan

### Fase 1: Controller Dasar (Basic Controllers)
#### 1.1 CategoryController
- [ ] GET `/api/android/v1/categories` - List semua kategori
- [ ] GET `/api/android/v1/categories/{id}` - Detail kategori
- [ ] GET `/api/android/v1/categories/{id}/products` - Produk per kategori

#### 1.2 LocationController
- [ ] GET `/api/android/v1/locations` - List semua lokasi
- [ ] GET `/api/android/v1/locations/{id}` - Detail lokasi
- [ ] GET `/api/android/v1/locations/default` - Lokasi default

#### 1.3 CartController
- [ ] GET `/api/android/v1/cart` - Get cart
- [ ] POST `/api/android/v1/cart/add` - Tambah ke cart
- [ ] PUT `/api/android/v1/cart/update/{productId}` - Update quantity
- [ ] DELETE `/api/android/v1/cart/remove/{productId}` - Hapus dari cart
- [ ] DELETE `/api/android/v1/cart/clear` - Clear cart
- [ ] POST `/api/android/v1/cart/apply-discount` - Apply discount
- [ ] POST `/api/android/v1/cart/remove-discount` - Remove discount

### Fase 2: ProductController
- [ ] GET `/api/android/v1/products` - List produk dengan pagination & filters
- [ ] GET `/api/android/v1/products/search` - Cari produk
- [ ] GET `/api/android/v1/products/barcode/{barcode}` - Cari barcode
- [ ] GET `/api/android/v1/products/{id}` - Detail produk
- [ ] GET `/api/android/v1/products/{id}/variations` - Variasi produk
- [ ] GET `/api/android/v1/products/featured` - Produk featured

### Fase 3: CustomerController
- [ ] GET `/api/android/v1/customers` - List customer dengan pagination
- [ ] GET `/api/android/v1/customers/search` - Cari customer
- [ ] GET `/api/android/v1/customers/{id}` - Detail customer
- [ ] POST `/api/android/v1/customers` - Tambah customer baru
- [ ] PUT `/api/android/v1/customers/{id}` - Update customer
- [ ] GET `/api/android/v1/customers/{id}/balance` - Saldo customer
- [ ] GET `/api/android/v1/customers/{id}/transactions` - Transaksi customer

### Fase 4: OrderController
- [ ] GET `/api/android/v1/orders` - List pesanan dengan filters
- [ ] GET `/api/android/v1/orders/{id}` - Detail pesanan
- [ ] POST `/api/android/v1/orders` - Buat pesanan baru
- [ ] PUT `/api/android/v1/orders/{id}` - Update pesanan
- [ ] PUT `/api/android/v1/orders/{id}/status` - Update status pesanan
- [ ] DELETE `/api/android/v1/orders/{id}` - Hapus pesanan (draft only)
- [ ] GET `/api/android/v1/orders/{id}/invoice` - Invoice pesanan
- [ ] GET `/api/android/v1/orders/statuses` - List status pesanan

### Fase 5: PaymentController
- [ ] GET `/api/android/v1/payments` - List pembayaran
- [ ] GET `/api/android/v1/payments/{id}` - Detail pembayaran
- [ ] POST `/api/android/v1/payments` - Buat pembayaran
- [ ] GET `/api/android/v1/payments/methods` - Metode pembayaran
- [ ] POST `/api/android/v1/payments/cash` - Pembayaran cash
- [ ] POST `/api/android/v1/payments/transfer` - Pembayaran transfer
- [ ] POST `/api/android/v1/payments/card` - Pembayaran kartu
- [ ] GET `/api/android/v1/payments/order/{orderId}` - Pembayaran per pesanan

### Fase 6: ReportController
- [ ] GET `/api/android/v1/reports/sales` - Laporan penjualan
- [ ] GET `/api/android/v1/reports/sales/daily` - Harian
- [ ] GET `/api/android/v1/reports/sales/weekly` - Mingguan
- [ ] GET `/api/android/v1/reports/sales/monthly` - Bulanan
- [ ] GET `/api/android/v1/reports/products` - Laporan produk
- [ ] GET `/api/android/v1/reports/customers` - Laporan customer
- [ ] GET `/api/android/v1/reports/payments` - Laporan pembayaran

---

## 📁 Struktur File yang Akan Dibuat

```
app/Http/Controllers/Api/
├── ApiController.php (sudah ada)
├── AuthController.php (sudah ada)
├── DashboardController.php (sudah ada)
├── CategoryController.php (BARU)
├── LocationController.php (BARU)
├── CartController.php (BARU)
├── ProductController.php (BARU)
├── CustomerController.php (BARU)
├── OrderController.php (BARU)
├── PaymentController.php (BARU)
└── ReportController.php (BARU)
```

---

## 🔧 Catatan Teknis

### Response Format Standard
```json
{
    "success": true,
    "message": "Success message",
    "data": { ... }
}
```

### Error Response
```json
{
    "success": false,
    "message": "Error message",
    "errors": { ... } // optional validation errors
}
```

### Authentication
- Menggunakan Laravel Sanctum (auth:api)
- Token-based authentication
- Bearer token di header

### Pagination
- Menggunakan page dan per_page parameters
- Include total, current_page, last_page, etc.

### Filtering
- location_id (optional)
- date_range (start/end)
- status
- search (q)

