# 🚀 LANGKAH-LANGKAH SETUP BARCODE DATABASE - UNTUK BACKEND LARAVEL

## 🎯 Yang Dibutuhkan Frontend

Frontend sudah siap mengirim request ke endpoint:
```
POST /api/products/{id}/barcode
```

Dengan payload:
```json
{
  "product_id": 9,
  "barcode_data": "8990000000009",
  "barcode_type": "EAN13"
}
```

**STATUS**: ❌ Backend belum ada → Error 404

---

## 📋 SOLUSI - 4 Step Setup

### STEP 1: Create Database Migration

Buka terminal Laravel dan jalankan:

```bash
php artisan make:migration create_product_barcodes_table
```

Edit file yang dibuat di `database/migrations/YYYY_MM_DD_XXXXXX_create_product_barcodes_table.php`:

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_barcodes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')
                  ->constrained('produk')
                  ->onDelete('cascade');
            $table->string('barcode_data', 50)->unique(); // EAN-13: 13 digit
            $table->string('barcode_type', 20)->default('EAN13');
            $table->timestamps();
            
            // Index untuk cepat lookup
            $table->index('barcode_data');
            $table->index('product_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_barcodes');
    }
};
```

Jalankan migration:
```bash
php artisan migrate
```

---

### STEP 2: Create Model ProductBarcode

```bash
php artisan make:model ProductBarcode
```

Edit `app/Models/ProductBarcode.php`:

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductBarcode extends Model
{
    protected $table = 'product_barcodes';
    
    protected $fillable = [
        'product_id',
        'barcode_data',
        'barcode_type'
    ];

    public function product()
    {
        return $this->belongsTo(Produk::class, 'product_id');
    }
}
```

---

### STEP 3: Create Controller

```bash
php artisan make:controller BarcodeController
```

Edit `app/Http/Controllers/BarcodeController.php`:

```php
<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\ProductBarcode;
use Illuminate\Http\Request;

class BarcodeController extends Controller
{
    /**
     * Save barcode untuk product
     * POST /api/products/{id}/barcode
     */
    public function saveBarcode($id, Request $request)
    {
        try {
            // Validate
            $validated = $request->validate([
                'barcode_data' => 'required|string|size:13',
                'barcode_type' => 'required|string|in:EAN13,QR,CODE128'
            ]);

            // Check product exists
            $product = Produk::findOrFail($id);

            // Check if barcode already exists
            $existingBarcode = ProductBarcode::where('barcode_data', $validated['barcode_data'])->first();
            
            if ($existingBarcode) {
                // Update if same product
                if ($existingBarcode->product_id === (int)$id) {
                    $existingBarcode->update($validated);
                    return response()->json([
                        'success' => true,
                        'message' => 'Barcode updated',
                        'data' => $existingBarcode
                    ]);
                }
                // Reject if different product
                return response()->json([
                    'success' => false,
                    'message' => 'Barcode already assigned to another product'
                ], 409);
            }

            // Create new barcode
            $barcode = ProductBarcode::create([
                'product_id' => $id,
                'barcode_data' => $validated['barcode_data'],
                'barcode_type' => $validated['barcode_type']
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Barcode saved successfully',
                'data' => $barcode
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $e->errors()
            ], 422);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get barcode for product
     * GET /api/products/{id}/barcode
     */
    public function getBarcode($id)
    {
        try {
            $barcode = ProductBarcode::where('product_id', $id)->firstOrFail();
            return response()->json([
                'success' => true,
                'data' => $barcode
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Barcode not found'
            ], 404);
        }
    }

    /**
     * Get product by barcode
     * GET /api/barcode/{barcode}
     */
    public function getProductByBarcode($barcode)
    {
        try {
            $productBarcode = ProductBarcode::where('barcode_data', $barcode)->firstOrFail();
            $product = $productBarcode->product;
            
            return response()->json([
                'success' => true,
                'data' => $product
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found'
            ], 404);
        }
    }
}
```

---

### STEP 4: Register Routes

Edit `routes/api.php` dan tambahkan di section `products`:

```php
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarcodeController;
use App\Http\Controllers\ProductController; // existing

Route::middleware('auth:sanctum')->group(function () {
    // ... existing routes ...
    
    Route::prefix('products')->group(function () {
        // Existing product routes
        // Route::get('/', [ProductController::class, 'index']);
        // etc...
        
        // NEW: Barcode endpoints
        Route::post('/{id}/barcode', [BarcodeController::class, 'saveBarcode']);
        Route::get('/{id}/barcode', [BarcodeController::class, 'getBarcode']);
    });
    
    // NEW: Global barcode lookup
    Route::get('/barcode/{barcode}', [BarcodeController::class, 'getProductByBarcode']);
});
```

---

## ✅ VERIFICATION - Test Setelah Setup Selesai

### Test 1: Save Barcode

```bash
curl -X POST http://127.0.0.1:8000/api/products/9/barcode \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -d '{
    "barcode_data": "8990000000009",
    "barcode_type": "EAN13"
  }'
```

Expected Response (201):
```json
{
  "success": true,
  "message": "Barcode saved successfully",
  "data": {
    "id": 1,
    "product_id": 9,
    "barcode_data": "8990000000009",
    "barcode_type": "EAN13",
    "created_at": "2025-11-24T10:30:00.000000Z",
    "updated_at": "2025-11-24T10:30:00.000000Z"
  }
}
```

### Test 2: Get Barcode

```bash
curl http://127.0.0.1:8000/api/products/9/barcode \
  -H "Authorization: Bearer YOUR_TOKEN"
```

### Test 3: Get Product by Barcode

```bash
curl http://127.0.0.1:8000/api/barcode/8990000000009 \
  -H "Authorization: Bearer YOUR_TOKEN"
```

---

## 🐛 Common Issues & Solutions

| Error | Cause | Solution |
|-------|-------|----------|
| **404 Not Found** | Route belum didaftar | Pastikan route sudah di `routes/api.php` dan cache cleared |
| **500 Server Error** | Model/Controller error | Check `php artisan tinker` untuk syntax errors |
| **Table doesn't exist** | Migration belum jalan | Run `php artisan migrate` |
| **CORS Error** | Frontend berbeda domain | Check CORS config di `config/cors.php` |
| **Unauthorized (401)** | No auth token | Pastikan frontend send auth header |

### Clear Cache & Restart

Jika masih error setelah setup:

```bash
# Clear all caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear

# Restart server
php artisan serve
```

---

## 📝 Database Schema

Setelah migration, table `product_barcodes` akan memiliki struktur:

| Column | Type | Notes |
|--------|------|-------|
| id | bigint | Primary key |
| product_id | bigint | FK to produk.id |
| barcode_data | varchar(50) | EAN-13 (13 digit), UNIQUE |
| barcode_type | varchar(20) | 'EAN13', 'QR', 'CODE128' |
| created_at | timestamp | Auto |
| updated_at | timestamp | Auto |

---

## ✨ Frontend Status

Frontend sudah siap:
- ✅ Generates EAN-13 barcode
- ✅ Renders barcode visual with JsBarcode
- ✅ Sends POST to `/api/products/{id}/barcode` after generation
- ✅ Shows "Barcode saved" toast on success
- ✅ Shows "Database save failed" warning if endpoint returns error
- ✅ Barcode still scannable even if database save fails

**Sekarang tinggal setup backend sesuai 4 step di atas!**

