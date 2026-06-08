# ⚙️ Backend Setup Checklist for Categories API

## 🚀 Quick Start - What You Need

Run these checks to ensure everything is set up correctly in your Laravel backend:

---

## ✅ Step 1: Verify Database Setup

### Check if categories table exists:
```bash
# Check table structure
php artisan tinker
>>> Schema::hasTable('categories')
# Should return: true
```

### If table doesn't exist, create migration:
```bash
php artisan make:migration create_categories_table
```

### Migration file should contain:
```php
Schema::create('categories', function (Blueprint $table) {
    $table->id();
    $table->string('name')->unique();
    $table->string('image')->nullable();
    $table->timestamps();
});
```

### Run migration:
```bash
php artisan migrate
```

---

## ✅ Step 2: Verify Model

### File: `app/Models/Category.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    // IMPORTANT: These fields can be mass assigned
    protected $fillable = ['name', 'image'];
    
    // Optional: if you have relationships
    // public function products()
    // {
    //     return $this->hasMany(Product::class);
    // }
}
```

**Checklist:**
- [ ] Model exists at `app/Models/Category.php`
- [ ] Has `$fillable = ['name', 'image']` (or your fields)
- [ ] Extends `Model`

---

## ✅ Step 3: Verify Controller

### File: `app/Http/Controllers/CategoryController.php`

```php
<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // GET all categories
    public function index()
    {
        $categories = Category::all();
        return response()->json([
            'success' => true,
            'data' => $categories
        ]);
    }

    // POST create new category
    public function store(Request $request)
    {
        // Validate input
        $validated = $request->validate([
            'name' => 'required|string|min:2|max:255|unique:categories',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120'
        ]);

        try {
            // Handle file upload
            if ($request->hasFile('image')) {
                $path = $request->file('image')->store('categories', 'public');
                $validated['image'] = $path;
            }

            // Create category
            $category = Category::create($validated);

            return response()->json([
                'success' => true,
                'data' => $category,
                'message' => 'Category created successfully'
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create category',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // GET single category
    public function show($id)
    {
        $category = Category::findOrFail($id);
        return response()->json([
            'success' => true,
            'data' => $category
        ]);
    }

    // PUT update category
    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|min:2|max:255|unique:categories,name,' . $id,
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120'
        ]);

        try {
            if ($request->hasFile('image')) {
                $path = $request->file('image')->store('categories', 'public');
                $validated['image'] = $path;
            }

            $category->update($validated);

            return response()->json([
                'success' => true,
                'data' => $category,
                'message' => 'Category updated successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update category',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // DELETE category
    public function destroy($id)
    {
        try {
            $category = Category::findOrFail($id);
            $category->delete();

            return response()->json([
                'success' => true,
                'message' => 'Category deleted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete category',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // DELETE multiple categories
    public function bulkDelete(Request $request)
    {
        $ids = $request->input('ids', []);

        try {
            Category::whereIn('id', $ids)->delete();

            return response()->json([
                'success' => true,
                'message' => 'Categories deleted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete categories',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
```

**Checklist:**
- [ ] Controller exists at `app/Http/Controllers/CategoryController.php`
- [ ] Has `index()`, `store()`, `show()`, `update()`, `destroy()` methods
- [ ] Returns JSON responses with `success` field
- [ ] Validates input with clear rules
- [ ] Handles file uploads (if applicable)

---

## ✅ Step 4: Verify Routes

### File: `routes/api.php`

```php
<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;

Route::middleware('api')->group(function () {
    // Categories routes
    Route::apiResource('categories', CategoryController::class);
    
    // Optional: Bulk delete route
    Route::post('categories/bulk-delete', [CategoryController::class, 'bulkDelete']);
});
```

### Or add individually:
```php
Route::get('/categories', [CategoryController::class, 'index']);
Route::post('/categories', [CategoryController::class, 'store']);
Route::get('/categories/{id}', [CategoryController::class, 'show']);
Route::put('/categories/{id}', [CategoryController::class, 'update']);
Route::delete('/categories/{id}', [CategoryController::class, 'destroy']);
Route::post('/categories/bulk-delete', [CategoryController::class, 'bulkDelete']);
```

### Verify routes are registered:
```bash
php artisan route:list | Select-String "categories"
```

**Expected output:**
```
POST      api/categories ........ CategoryController@store
GET       api/categories ........ CategoryController@index
GET       api/categories/{id} ... CategoryController@show
PUT       api/categories/{id} ... CategoryController@update
DELETE    api/categories/{id} ... CategoryController@destroy
```

**Checklist:**
- [ ] Routes file includes CategoryController
- [ ] All needed endpoints are registered
- [ ] Routes return correct HTTP status codes

---

## ✅ Step 5: Check CORS Configuration

### File: `config/cors.php`

```php
'allowed_origins' => [
    'http://localhost:3000',      // Nuxt dev server
    'http://127.0.0.1:3000',
    'http://localhost:8000',      // Laravel dev server
    '*'                           // Allow all (development only!)
],

'allowed_methods' => ['*'],      // Allow all HTTP methods

'allowed_headers' => ['*'],      // Allow all headers

'exposed_headers' => [],

'max_age' => 0,

'supports_credentials' => false,
```

### Or register middleware in `app/Http/Kernel.php`:
```php
protected $middleware = [
    // ...
    \Illuminate\Http\Middleware\HandleCors::class,
];
```

**Checklist:**
- [ ] CORS middleware is enabled
- [ ] Frontend origin is in `allowed_origins`
- [ ] All HTTP methods are allowed for POST

---

## ✅ Step 6: Check File Upload Permissions

```bash
# Make storage writable
chmod -R 777 storage/
chmod -R 777 bootstrap/cache/

# Create symbolic link for public storage (if not exists)
php artisan storage:link
```

**Checklist:**
- [ ] `storage/app/public` is writable
- [ ] `storage/logs` is writable
- [ ] Symbolic link exists: `public/storage` → `storage/app/public`

---

## ✅ Step 7: Enable Debug Mode

### File: `.env`

```env
APP_DEBUG=true        # Enable for development, disable in production
APP_LOG_LEVEL=debug   # Set to debug for detailed logs
```

### Check error log:
```bash
# PowerShell
Get-Content .\storage\logs\laravel.log -Tail 50

# Or watch live
Get-Content .\storage\logs\laravel.log -Wait -Tail 10
```

**Checklist:**
- [ ] `APP_DEBUG=true` in `.env`
- [ ] Can access `storage/logs/laravel.log`
- [ ] Log shows detailed error messages

---

## ✅ Step 8: Test the Endpoint

### Method 1: Using cURL (PowerShell)
```powershell
$body = @{
    name = "Test Category"
} | ConvertTo-Json

curl -X POST http://127.0.0.1:8000/api/categories `
  -H "Content-Type: application/json" `
  -d $body
```

### Method 2: Using Postman
1. Create POST request to `http://127.0.0.1:8000/api/categories`
2. Body → form-data
3. Add: `name` = "Test Category"
4. Click Send
5. Should get 201 response with created category

### Method 3: Using Tinker
```bash
php artisan tinker
>>> Category::create(['name' => 'Test Category'])
# If this works, the model/database is fine
```

**Checklist:**
- [ ] API returns 201 status for POST
- [ ] Response includes `success: true`
- [ ] Response includes created category data
- [ ] No 500 error

---

## 🔍 Troubleshooting

### Problem: "SQLSTATE[42S02]: Table 'db.categories' doesn't exist"
**Solution:** Run migrations
```bash
php artisan migrate
```

### Problem: "Add [name] to fillable property to allow mass assignment"
**Solution:** Update model
```php
// In app/Models/Category.php
protected $fillable = ['name', 'image'];
```

### Problem: "CORS policy: No 'Access-Control-Allow-Origin' header"
**Solution:** Enable CORS middleware in `app/Http/Kernel.php`
```php
\Illuminate\Http\Middleware\HandleCors::class,
```

### Problem: "File does not exist at path" (for image)
**Solution:** Create symbolic link
```bash
php artisan storage:link
```

### Problem: "Call to undefined method $request->validate()"
**Solution:** Make sure controller uses proper namespace
```php
use Illuminate\Http\Request;  // Add this at top
```

---

## 📋 Final Checklist

- [ ] Database table `categories` exists with columns: `id`, `name`, `image`, `created_at`, `updated_at`
- [ ] Model `app/Models/Category.php` exists with `$fillable` property
- [ ] Controller `app/Http/Controllers/CategoryController.php` exists with all CRUD methods
- [ ] Routes are registered in `routes/api.php`
- [ ] CORS is configured properly
- [ ] File storage is writable and linked
- [ ] Debug mode is enabled
- [ ] POST /api/categories returns 201 with category data
- [ ] Error log is accessible at `storage/logs/laravel.log`
- [ ] Frontend can reach http://127.0.0.1:8000/api/categories

---

## 🎯 Success Criteria

When everything is set up correctly:

1. ✅ `GET /api/categories` returns list (even if empty)
2. ✅ `POST /api/categories` with `{name: "Test"}` returns 201
3. ✅ Category appears in list
4. ✅ Frontend shows "Kategori berhasil dibuat!" message
5. ✅ No 500 errors in console or logs

---

## 📞 If Issues Persist

Check these in order:
1. `php artisan migrate` - Run migrations
2. `php artisan cache:clear` - Clear cache
3. `php artisan config:clear` - Clear config cache
4. Check `storage/logs/laravel.log` for actual error
5. Verify controller has try-catch with proper error responses
6. Test with `php artisan tinker` first
7. Check CORS settings if frontend gets blocked

---

**Status:** Backend setup guide ready. Follow this checklist to ensure all API endpoints work correctly.
