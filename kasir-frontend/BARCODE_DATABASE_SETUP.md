# 📊 Setup Database Barcode - Laravel Backend

## 📌 Overview
Frontend sudah disiapkan untuk save barcode ke database setelah barcode digenerate. Sekarang diperlukan:
1. **Database Migration** - Untuk create table `product_barcodes`
2. **API Endpoint** - POST `/api/products/{id}/barcode` untuk save barcode
3. **Model** - ProductBarcode untuk interact dengan database

---

## ✅ Step 1: Create Database Migration

Jalankan command di terminal Laravel:

```bash
php artisan make:migration create_product_barcodes_table
```

Kemudian edit file migration yang baru di `database/migrations/`:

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
            $table->unsignedBigInteger('product_id');
            $table->string('barcode_data', 50)->unique(); // EAN-13 format: 13 digits
            $table->string('barcode_type', 20)->default('EAN13'); // EAN13, QR, etc
            $table->timestamps();
            
            // Foreign key constraint
            $table->foreign('product_id')
                  ->references('id')
                  ->on('produk')
                  ->onDelete('cascade');
            
            // Indexes untuk quick lookup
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

## ✅ Step 2: Create ProductBarcode Model

Jalankan command:

```bash
php artisan make:model ProductBarcode
```

Edit file `app/Models/ProductBarcode.php`:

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

## ✅ Step 3: Create API Endpoint

Edit atau buat `app/Http/Controllers/BarcodeController.php`:

```php
<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\ProductBarcode;
use Illuminate\Http\Request;

class BarcodeController extends Controller
{
    /**
     * Save barcode untuk produk
     * 
     * @param int $id - Product ID
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function saveBarcode($id, Request $request)
    {
        try {
            // Validate input
            $validated = $request->validate([
                'barcode_data' => 'required|string|size:13', // EAN-13 is exactly 13 digits
                'barcode_type' => 'required|string|in:EAN13,QR,CODE128' // Supported types
            ]);

            // Check if product exists
            $product = Produk::findOrFail($id);

            // Check if barcode already exists
            $existingBarcode = ProductBarcode::where('barcode_data', $validated['barcode_data'])->first();
            
            if ($existingBarcode) {
                // If barcode exists for same product, update it
                if ($existingBarcode->product_id === $id) {
                    $existingBarcode->update($validated);
                    return response()->json([
                        'success' => true,
                        'message' => 'Barcode updated successfully',
                        'data' => $existingBarcode
                    ]);
                }
                // If barcode exists for different product, reject
                return response()->json([
                    'success' => false,
                    'message' => 'Barcode already assigned to another product'
                ], 409);
            }

            // Create new barcode record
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
                'message' => 'Error saving barcode: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get barcode for product
     * 
     * @param int $id - Product ID
     * @return \Illuminate\Http\JsonResponse
     */
    public function getBarcode($id)
    {
        try {
            $barcode = ProductBarcode::where('product_id', $id)->firstOrFail();
            
            return response()->json([
                'success' => true,
                'data' => $barcode
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Barcode not found for this product'
            ], 404);
        }
    }

    /**
     * Get product by barcode
     * 
     * @param string $barcode - Barcode data (EAN-13)
     * @return \Illuminate\Http\JsonResponse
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
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found for this barcode'
            ], 404);
        }
    }
}
```

---

## ✅ Step 4: Register Routes

Edit `routes/api.php` dan tambahkan:

```php
<?php

use App\Http\Controllers\BarcodeController;

Route::prefix('products')->group(function () {
    // ... existing product routes ...
    
    // Barcode endpoints
    Route::post('/{id}/barcode', [BarcodeController::class, 'saveBarcode']);
    Route::get('/{id}/barcode', [BarcodeController::class, 'getBarcode']);
    Route::get('/barcode/{barcode}', [BarcodeController::class, 'getProductByBarcode']);
});
```

---

## 🧪 Testing

### Test Save Barcode (POST)
```bash
curl -X POST http://127.0.0.1:8000/api/products/1/barcode \
  -H "Content-Type: application/json" \
  -d '{
    "barcode_data": "8990000000001",
    "barcode_type": "EAN13"
  }'
```

Expected Response (Success):
```json
{
  "success": true,
  "message": "Barcode saved successfully",
  "data": {
    "id": 1,
    "product_id": 1,
    "barcode_data": "8990000000001",
    "barcode_type": "EAN13",
    "created_at": "2024-01-15T10:30:00.000000Z",
    "updated_at": "2024-01-15T10:30:00.000000Z"
  }
}
```

### Test Get Product by Barcode (GET)
```bash
curl http://127.0.0.1:8000/api/products/barcode/8990000000001
```

---

## 🔄 Frontend Workflow

Sekarang ketika user generate barcode dari frontend:

1. **generateBarcode()** function dipanggil
2. EAN-13 digenerate: `899 + 9-digit ID + checksum`
3. Barcode dirender di canvas dengan JsBarcode
4. **API call** dibuat ke `POST /api/products/{id}/barcode`
5. Backend save barcode ke `product_barcodes` table
6. Success toast ditampilkan ke user

---

## ✅ Verification

Setelah setup selesai, verify dengan:

```bash
# Check table exists
php artisan tinker
>>> DB::table('product_barcodes')->count();
// Should return 0 initially

# Check after generating barcode from frontend
# Generate barcode dari UI, then:
>>> DB::table('product_barcodes')->get();
// Should show new barcode record
```

---

## 🐛 Troubleshooting

### Error: SQLSTATE[HY000]: General error
**Cause**: Migration not run yet
**Fix**: 
```bash
php artisan migrate
```

### Error: Column not found
**Cause**: Produk table doesn't exist
**Fix**: Make sure produk table exists, or update foreign key reference

### Error: Barcode already exists
**Cause**: Same barcode assigned to different product
**Fix**: This is expected behavior - barcodes are unique

---

## 📚 References

- **Barcode Format**: EAN-13 (13 digits)
- **Format Pattern**: `899 + 9-digit zero-padded product ID + 1 checksum digit`
- **Example**: Product ID `1` → `8990000000001`
- **Checksum Algorithm**: Modulo 10 algorithm

