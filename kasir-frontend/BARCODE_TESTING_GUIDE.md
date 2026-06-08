# Panduan Testing Fitur Barcode Scanner

## Status Implementasi ✅
Fitur barcode scanner sudah selesai di-implement dan siap untuk ditest.

## Komponen yang Sudah Ditambahkan

### 1. **Input Field untuk Scanner** (Template)
- Input field berwarna biru di area search/filter
- Placeholder: "Scan barcode EAN-13..."
- Auto-focus saat halaman load
- Ada tombol clear untuk menghapus input
- Menampilkan nama produk terakhir yang di-scan

### 2. **State Variables** (Script)
```javascript
const barcodeInput = ref(null)        // Ref untuk input field
const scannedBarcode = ref('')        // Value dari barcode yang di-scan
const lastScannedProduct = ref('')    // Nama produk terakhir yang di-scan
```

### 3. **Fungsi Utama: processScannedBarcode()**
Dipanggil saat tekan Enter di input field barcode.

**Fitur:**
- ✅ Validasi barcode minimum 3 karakter
- ✅ Cek apakah products sudah ter-load
- ✅ Method 1: Cari berdasarkan EAN-13 (generate dari product ID)
- ✅ Method 2: Ekstrak ID dari barcode (format 899+9digit+checksum)
- ✅ Method 3: Fuzzy match berdasarkan nama/ID
- ✅ Validasi stok sebelum add to cart
- ✅ Validasi status ketersediaan (must be 'tersedia')
- ✅ Auto-add ke keranjang
- ✅ Tampilkan nama produk selama 3 detik
- ✅ Auto-open cart setelah 1 detik
- ✅ Clear input dan refocus otomatis
- ✅ Detailed logging ke console

### 4. **Improved addToCart() Function**
- ✅ Validasi product object
- ✅ Check stock > 0
- ✅ Check availability === 'tersedia'
- ✅ Add product atau increment quantity
- ✅ Save ke localStorage
- ✅ Detailed logging untuk debugging

### 5. **EAN-13 Barcode Generation**
```javascript
generateEAN13(productId)         // Generate valid EAN-13
calculateEAN13Checksum(ean12)    // Calculate checksum digit
```

Format: `899` (Indonesia) + `9-digit product ID` + `1 checksum digit`

Contoh: Product ID 1 → `8990000000001`

## Cara Testing

### Step 1: Jalankan Dev Server
```bash
cd c:\Users\ARIA RENALDI\kasir-frontend
npm run dev
```

Tunggu sampai server running di `http://localhost:3000`

### Step 2: Buka Halaman Products
1. Navigasi ke `http://localhost:3000/kasir/products`
2. Login jika diperlukan
3. Tunggu sampai data produk ter-load (lihat console untuk "✅ Products loaded")

### Step 3: Test Barcode Scanning

#### Scenario A: Scan dengan EAN-13 Valid
1. Klik input field barcode (berwarna biru)
2. Buka browser console (`F12` → Console tab)
3. Cari salah satu produk di halaman (misal: "Product 1")
4. Lihat di console, EAN-13-nya akan ditampilkan di debug logs
5. Ketik EAN-13 tersebut di input field
6. Tekan **Enter**

**Expected Result:**
- ✅ Console log: "🔍 Scanning barcode: [ean13]"
- ✅ Console log: "✅ Product found: [product name]"
- ✅ Toast notif: "✓ [product name] ditambahkan ke keranjang"
- ✅ Produk muncul di keranjang (cart sidebar)
- ✅ Input field auto-clear
- ✅ Input field auto-focus untuk scan berikutnya

#### Scenario B: Scan dengan Product ID
1. Buka console dan lihat product ID (contoh: 1)
2. Ekstrak sebagai barcode format: `899` + `000000000` + `1` = `8990000000001`
3. Ketik di input field dan tekan Enter

**Expected Result:**
- Sama seperti Scenario A

#### Scenario C: Scan dengan Partial Product ID
1. Ketik hanya product ID (contoh: `1`)
2. Tekan Enter

**Expected Result:**
- ✅ Method 3 fallback akan mencari produk dengan ID = 1
- ✅ Produk ditambahkan ke keranjang

#### Scenario D: Stok Habis
1. Edit product dan set stok menjadi 0
2. Scan barcode produk tersebut

**Expected Result:**
- ✅ Error toast: "⚠️ [product name] - Stok Habis"
- ✅ Produk TIDAK ditambahkan ke keranjang
- ✅ Input field auto-focus

#### Scenario E: Produk Tidak Ditemukan
1. Ketik barcode random/tidak valid (contoh: `9999999999999`)
2. Tekan Enter

**Expected Result:**
- ✅ Error toast: "❌ Barcode '[barcode]' tidak ditemukan"
- ✅ Console log: Available products list dengan EAN-13 mereka
- ✅ Produk TIDAK ditambahkan ke keranjang

## Console Logs untuk Monitoring

### Success Flow
```
🔍 Scanning barcode: 8990000000001
📦 Total products loaded: 5
  Checking product 1 (Product Name): EAN-13 8990000000001 vs 8990000000001
✅ Product found: {
  id: 1,
  name: "Product Name",
  stock: 10,
  price: 50000,
  availability: "tersedia"
}
🛒 Adding to cart: {...}
📝 Product already in cart, incrementing quantity
📦 Cart updated, total items: 2
✓ [product name] ditambahkan ke keranjang
```

### Error Flow
```
🔍 Scanning barcode: [invalid]
📦 Total products loaded: 5
  Checking product 1: EAN-13 8990000000001 vs [invalid]
  ... (checking all products)
⚠️ Produk tidak ditemukan: [invalid]
Available products: [
  {id: 1, name: "...", ean13: "8990000000001"},
  ...
]
```

## Field Names untuk Reference

API mengirimkan fields ini untuk setiap product:
- `id` - Product ID (dari: id_produk)
- `name` - Product name (dari: nama_produk)
- `price` - Harga jual (dari: harga_jual)
- `stock` - Stok (dari: stok)
- `cost_price` - Harga modal
- `availability` - Ketersediaan ("tersedia" atau "tidaktersedia")
- `category_id` - ID kategori
- `category_name` - Nama kategori
- `photo_url` - URL foto produk

## Troubleshooting

### Problem: Produk tidak ditemukan saat di-scan
**Solusi:**
1. Check console log untuk melihat available products dan EAN-13 mereka
2. Pastikan barcode format benar
3. Pastikan products.value sudah ter-load (lihat log "Products loaded: X")

### Problem: Produk ditambahkan tapi cart tidak otomatis buka
**Solusi:**
1. Check browser console untuk errors
2. Pastikan `showCart` ref berfungsi normal
3. Refresh halaman dan coba lagi

### Problem: Input field tidak auto-focus setelah scan
**Solusi:**
1. Pastikan `barcodeInput` ref sudah ter-set
2. Check console untuk error logs
3. Manual click di input field, pastikan ref bekerja

### Problem: Toast notifikasi tidak muncul
**Solusi:**
1. Pastikan fungsi `showToast()` tidak error
2. Check browser developer tools untuk CSS/display issues
3. Pastikan z-index CSS tidak bentrok

## Next Steps (Optional Enhancements)

1. **Store EAN-13 di Database**
   - Simpan barcode di kolom `barcode` di tabel `produk`
   - Query by barcode akan lebih cepat

2. **Duplicate Scan Prevention**
   - Ignore rapid consecutive scans dari produk yang sama
   - Implement cooldown period (1-2 detik)

3. **Quantity Override**
   - Scan multiple times untuk increment quantity
   - atau custom quantity input dialog

4. **Sound/Vibration Feedback**
   - Beep saat barcode berhasil di-scan
   - Vibration untuk mobile

5. **Barcode Validation**
   - Validate EAN-13 checksum
   - Reject invalid format barcodes

## File yang Ter-edit

- `c:\Users\ARIA RENALDI\kasir-frontend\pages\kasir\products.vue`
  - Added: Barcode scanner input field (template)
  - Added: State refs (barcodeInput, scannedBarcode, lastScannedProduct)
  - Added: processScannedBarcode() function
  - Enhanced: addToCart() function dengan better validation & logging
  - Added: EAN-13 generation functions (generateEAN13, calculateEAN13Checksum)
  - Added: Barcode rendering functions (renderEAN13Barcode, renderEAN13Fallback)
  - Unchanged: API endpoints di backend (sudah compatible)

## Testing Checklist

- [ ] Dev server running
- [ ] Products page loaded dengan data
- [ ] Barcode input field visible (biru, dengan icon)
- [ ] Scan produk valid → ditambah ke cart
- [ ] Scan produk stok 0 → error, tidak ditambah
- [ ] Scan produk tidak ada → error, tidak ditambah
- [ ] Cart auto-open setelah scan sukses
- [ ] Input field auto-clear setelah scan
- [ ] Nama produk ditampilkan 3 detik
- [ ] Console log detail untuk setiap action
- [ ] LocalStorage cart persists setelah refresh

---

**Status:** ✅ Ready for Testing
**Last Updated:** November 24, 2025
**Author:** GitHub Copilot
