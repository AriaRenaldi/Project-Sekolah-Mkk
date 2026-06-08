# ⚡ QUICK SETUP GUIDE - BARCODE FEATURE

## 3 Langkah Cepat

### 1️⃣ Run Migration (30 detik)
```bash
cd c:\Users\ARIA RENALDI\kasir-backend
php artisan migrate
```

### 2️⃣ Restart Laravel Server (10 detik)
```bash
php artisan serve
```

### 3️⃣ Test di UI (1 menit)
- Buka: http://localhost:3000/kasir/products
- Click "Generate Barcode" button pada produk
- Lihat barcode muncul
- Ketik barcode dan scan - produk masuk ke cart

---

## ✅ Apa Yang Sudah Selesai

### Frontend
- ✅ Barcode input field dengan loading state
- ✅ Generate barcode button
- ✅ Scanner dengan 3 lookup methods
- ✅ Auto-add to cart setelah scan
- ✅ Auto-open cart sidebar

### Backend
- ✅ POST /api/products/{id}/barcode (save)
- ✅ GET /api/products/{id}/barcode (get)
- ✅ Database migration file

---

## 🔍 Testing

### Generate & Save
```bash
curl -X POST http://127.0.0.1:8000/api/products/9/barcode \
  -H "Content-Type: application/json" \
  -d '{"barcode_data":"8990000000009","barcode_type":"EAN13"}'
```

### Get Barcode
```bash
curl http://127.0.0.1:8000/api/products/9/barcode
```

### Check Database
```bash
php artisan tinker
>>> DB::table('product_barcodes')->get()
```

---

## 📊 Barcode Format

**EAN-13 (13 digit): `899` + Product ID (9 digit padded) + Checksum (1 digit)**

Contoh: Product ID = 9
```
899 + 000000009 + 9 = 8990000000009
```

---

## 🚨 Jika Ada Error

| Error | Fix |
|-------|-----|
| 404 Not Found | Belum run `php artisan migrate` |
| 500 Server Error | Check `storage/logs/laravel.log` |
| Database save warning | Endpoint running tapi ada issue, check logs |
| Scan tidak masuk cart | Tunggu products loading selesai |

---

## 📝 Files Created/Modified

```
Frontend:
✅ pages/kasir/products.vue
   - generateBarcode() with API call
   - processScannedBarcode()
   - addToCart()
   - onMounted async/await
   - Barcode input disabled on loading

Backend:
✅ routes/api.php
   - Route::post('/{id}/barcode')
   - Route::get('/{id}/barcode')

✅ database/migrations/2025_11_24_000000_create_product_barcodes_table.php
   - product_barcodes table structure
```

---

## 🎯 What to Do Now

1. Open terminal di `kasir-backend` folder
2. Run: `php artisan migrate`
3. Run: `php artisan serve`
4. Buka UI dan test generate barcode + scan

**Done!** 🎉

