# 📱 Rencana Pembuatan Aplikasi Android PakeSistem

## Bagian 1: API Laravel (Backend)

### 1.1 Auth API ✅ (Selesai)
- [x] POST `/api/android/v1/auth/login` - Login dengan email/password
- [x] POST `/api/android/v1/auth/logout` - Logout
- [x] GET `/api/android/v1/auth/me` - Get current user
- [x] POST `/api/android/v1/auth/refresh` - Refresh token
- [x] POST `/api/android/v1/auth/change-password` - Change password

### 1.2 Dashboard API ✅ (Selesai)
- [x] GET `/api/android/v1/dashboard/stats` - Statistik dashboard
- [x] GET `/api/android/v1/dashboard/sales-today` - Penjualan hari ini
- [x] GET `/api/android/v1/dashboard/top-products` - Produk terlaris
- [x] GET `/api/android/v1/dashboard/recent-transactions` - Transaksi terbaru
- [x] GET `/api/android/v1/dashboard/summary` - Ringkasan dashboard
- [x] GET `/api/android/v1/dashboard/business` - Pengaturan bisnis
- [x] GET `/api/android/v1/dashboard/pos` - Pengaturan POS
- [x] GET `/api/android/v1/dashboard/taxes` - Daftar pajak

### 1.3 Locations API ✅ (Selesai)
- [x] GET `/api/android/v1/locations` - List semua lokasi
- [x] GET `/api/android/v1/locations/{id}` - Detail lokasi
- [x] GET `/api/android/v1/locations/default` - Lokasi default

### 1.4 Categories API ✅ (Selesai)
- [x] GET `/api/android/v1/categories` - List semua kategori
- [x] GET `/api/android/v1/categories/{id}` - Detail kategori
- [x] GET `/api/android/v1/categories/{id}/products` - Produk per kategori

### 1.5 Products API ✅ (Selesai)
- [x] GET `/api/android/v1/products` - List produk dengan pagination
- [x] GET `/api/android/v1/products/search` - Cari produk
- [x] GET `/api/android/v1/products/barcode/{barcode}` - Cari barcode
- [x] GET `/api/android/v1/products/{id}` - Detail produk
- [x] GET `/api/android/v1/products/{id}/variations` - Variasi produk
- [x] GET `/api/android/v1/products/featured` - Produk terlaris

### 1.6 Cart API ✅ (Selesai)
- [x] GET `/api/android/v1/cart` - Get cart
- [x] POST `/api/android/v1/cart/add` - Tambah ke cart
- [x] PUT `/api/android/v1/cart/update/{productId}` - Update quantity
- [x] DELETE `/api/android/v1/cart/remove/{productId}` - Hapus dari cart
- [x] DELETE `/api/android/v1/cart/clear` - Clear cart
- [x] POST `/api/android/v1/cart/apply-discount` - Apply discount
- [x] POST `/api/android/v1/cart/remove-discount` - Remove discount

### 1.7 Customers API ✅ (Selesai)
- [x] GET `/api/android/v1/customers` - List customer dengan pagination
- [x] GET `/api/android/v1/customers/search` - Cari customer
- [x] GET `/api/android/v1/customers/{id}` - Detail customer
- [x] POST `/api/android/v1/customers` - Tambah customer
- [x] PUT `/api/android/v1/customers/{id}` - Update customer
- [x] GET `/api/android/v1/customers/{id}/balance` - Saldo customer
- [x] GET `/api/android/v1/customers/{id}/transactions` - Transaksi customer

### 1.8 Orders API ✅ (Selesai)
- [x] GET `/api/android/v1/orders` - List pesanan dengan filters
- [x] GET `/api/android/v1/orders/{id}` - Detail pesanan
- [x] POST `/api/android/v1/orders` - Buat pesanan baru
- [x] PUT `/api/android/v1/orders/{id}` - Update pesanan
- [x] PUT `/api/android/v1/orders/{id}/status` - Update status pesanan
- [x] DELETE `/api/android/v1/orders/{id}` - Hapus pesanan
- [x] GET `/api/android/v1/orders/{id}/invoice` - Invoice pesanan
- [x] GET `/api/android/v1/orders/statuses` - List status pesanan

### 1.9 Payments API ✅ (Selesai)
- [x] GET `/api/android/v1/payments` - List pembayaran
- [x] GET `/api/android/v1/payments/{id}` - Detail pembayaran
- [x] POST `/api/android/v1/payments` - Buat pembayaran
- [x] GET `/api/android/v1/payments/methods` - Metode pembayaran
- [x] POST `/api/android/v1/payments/cash` - Pembayaran cash
- [x] POST `/api/android/v1/payments/transfer` - Pembayaran transfer
- [x] POST `/api/android/v1/payments/card` - Pembayaran kartu
- [x] GET `/api/android/v1/payments/order/{orderId}` - Pembayaran per pesanan

### 1.10 Reports API ✅ (Selesai)
- [x] GET `/api/android/v1/reports/sales` - Laporan penjualan
- [x] GET `/api/android/v1/reports/sales/daily` - Laporan harian
- [x] GET `/api/android/v1/reports/sales/weekly` - Laporan mingguan
- [x] GET `/api/android/v1/reports/sales/monthly` - Laporan bulanan
- [x] GET `/api/android/v1/reports/products` - Laporan produk
- [x] GET `/api/android/v1/reports/customers` - Laporan customer
- [x] GET `/api/android/v1/reports/payments` - Laporan pembayaran

---

## Bagian 2: Aplikasi Android (Flutter) - BELUM DIMULAI

### 2.1 Setup Project
- [ ] Inisialisasi Flutter project
- [ ] Setup dependencies (dio, getx, flutter_secure_storage, dll)
- [ ] Setup environment (dev/prod)
- [ ] Setup theme dan constants

### 2.2 Authentication
- [ ] Login Screen UI
- [ ] Login API integration
- [ ] Token storage (secure storage)
- [ ] Logout functionality
- [ ] Session management

### 2.3 Dashboard Screen
- [ ] Dashboard UI
- [ ] Today's sales card
- [ ] Transaction count
- [ ] Top products widget
- [ ] Quick actions

### 2.4 Products Screen
- [ ] Products list UI
- [ ] Search functionality
- [ ] Category filter
- [ ] Product detail view
- [ ] Barcode scanner integration

### 2.5 Cart/Order Screen
- [ ] Cart UI
- [ ] Add/remove items
- [ ] Quantity adjustment
- [ ] Discount calculation
- [ ] Tax calculation
- [ ] Total calculation

### 2.6 Customer Screen
- [ ] Customer list UI
- [ ] Search customer
- [ ] Add new customer
- [ ] Select customer for order

### 2.7 Payment Screen
- [ ] Payment method selection
- [ ] Cash payment
- [ ] Transfer payment
- [ ] Payment confirmation
- [ ] Print receipt option

### 2.8 Reports Screen
- [ ] Sales report UI
- [ ] Date range picker
- [ ] Export options

### 2.9 General Features
- [ ] Error handling
- [ ] Loading states
- [ ] Pull to refresh
- [ ] Offline support (basic)
- [ ] Push notifications setup

---

## 📁 File yang Telah Dibuat

```
app/Http/Controllers/Api/
├── ApiController.php (Base controller)
├── AuthController.php ✅
├── DashboardController.php ✅
├── CategoryController.php ✅
├── LocationController.php ✅
├── CartController.php ✅
├── ProductController.php ✅
├── CustomerController.php ✅
├── OrderController.php ✅
├── PaymentController.php ✅
└── ReportController.php ✅
```

---

## Cara Menjalankan Backend

```bash
cd /Users/mac/Documents/website/pakesistem
php artisan serve --port=8888
```

### Testing API dengan cURL

```bash
# Login
curl -X POST http://localhost:8888/api/android/v1/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@example.com","password":"password"}'

# Get Dashboard Stats
curl -X GET http://localhost:8888/api/android/v1/dashboard/stats \
  -H "Authorization: Bearer {token}"

# Get Products
curl -X GET "http://localhost:8888/api/android/v1/products?page=1&per_page=20" \
  -H "Authorization: Bearer {token}"
```

---

## Catatan
- **Base URL API**: `http://localhost:8888/api/android/v1` (dev) / `https://pakesistem.com/api/android/v1` (prod)
- **Bahasa**: Indonesia
- **Payment Methods**: Cash, Card, Transfer, Cheque, Other
- **Authentication**: Laravel Sanctum (Bearer Token)
- **Response Format**: `{ "success": true, "message": "...", "data": {...} }`

