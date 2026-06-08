# 🔧 Category Creation 500 Error - Debugging Guide

## Problem Summary
```
POST http://127.0.0.1:8000/api/categories returning 500 (Internal Server Error)
```

---

## 📋 Frontend Debugging Checklist

### 1. Browser Console Logs
When you try to create a category, check the browser console (F12) for these logs:

```
✅ Appended name: [category name]
📸 File details: {...}  (if image selected)
📋 FormData entries: {...}
📡 Create URL: http://127.0.0.1:8000/api/categories
❌ CREATE API Error Details: {
  status: undefined,
  statusCode: 500,
  message: "[POST] ...",
  data: { ... }
}
```

**✓ These logs confirm the frontend is sending data correctly.**

### 2. Network Tab (F12 → Network)
1. Open Developer Tools (F12)
2. Go to "Network" tab
3. Try to create a category
4. Find the POST request to `/api/categories`
5. Check these details:

- **Request Headers:**
  - `Content-Type: multipart/form-data; boundary=...` ✅ (Should be automatic)
  - DO NOT have manual `Content-Type` ❌
  
- **Request Payload:**
  - Should show form fields: `name`, `image` (if provided)
  
- **Response:**
  - Status: 500
  - Check "Response" tab for error message from backend

### 3. Form Data Validation
The frontend now validates:
- ✅ Name length ≥ 2 characters
- ✅ No leading/trailing whitespace (uses `.trim()`)
- ✅ File size and type (if provided)
- ✅ FormData construction

---

## 🔍 Backend Debugging Checklist

### 1. Check API Endpoint Exists
```bash
# In your Laravel backend, verify route exists
php artisan route:list | grep categories

# Should show:
# POST   /api/categories  →  CategoryController@store
```

### 2. Check Database Structure
```sql
-- Verify categories table has required columns
DESCRIBE categories;

-- Should have at least:
-- id (PRIMARY KEY)
-- name (VARCHAR, NOT NULL)
-- image (VARCHAR, NULLABLE) -- if you support image uploads
-- created_at (TIMESTAMP)
-- updated_at (TIMESTAMP)
```

**If missing columns, run migration:**
```bash
# Create migration
php artisan make:migration create_categories_table

# Then run
php artisan migrate
```

### 3. Check Controller Method
**File:** `app/Http/Controllers/CategoryController.php`

```php
public function store(Request $request)
{
    // 1. Validate input
    $validated = $request->validate([
        'name' => 'required|string|min:2|max:255',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120' // 5MB
    ]);
    
    // 2. Handle file upload (if applicable)
    if ($request->hasFile('image')) {
        $path = $request->file('image')->store('categories', 'public');
        $validated['image'] = $path;
    }
    
    // 3. Create category
    $category = Category::create($validated);
    
    // 4. Return response
    return response()->json([
        'success' => true,
        'data' => $category,
        'message' => 'Category created successfully'
    ], 201);
}
```

### 4. Check Laravel Error Log
```bash
# View latest errors
tail -f storage/logs/laravel.log

# Should show detailed error if something fails
# Look for:
# - ValidationException (422)
# - QueryException (database issues)
# - ModelNotFoundException
# - Other exceptions
```

### 5. Enable Debug Mode
**File:** `.env`
```
APP_DEBUG=true
```

Then check `storage/logs/laravel.log` for full stack trace.

### 6. Test with cURL
```bash
# Test API endpoint directly
curl -X POST http://127.0.0.1:8000/api/categories \
  -H "Content-Type: application/json" \
  -d '{"name":"Test Category"}'

# Should return:
# {"success":true,"data":{...}}  ← 201 status
# or show error details
```

### 7. Check Middleware/Guards
**File:** `app/Http/Controllers/CategoryController.php` or `routes/api.php`

```php
// Make sure CategoryController is not protected by auth
// that doesn't have proper headers from frontend

// Check these don't interfere:
// - CORS middleware
// - Rate limiting
// - API authentication
```

### 8. Check CORS Configuration
**File:** `config/cors.php`

```php
'allowed_origins' => ['http://127.0.0.1:3000', '*'],
'allowed_methods' => ['*'],
'allowed_headers' => ['*'],
'exposed_headers' => [],
'max_age' => 0,
'supports_credentials' => false,
```

**Ensure:**
- ✅ Frontend origin is in `allowed_origins`
- ✅ `POST` is in `allowed_methods`
- ✅ `Content-Type`, `Authorization` are in `allowed_headers`

---

## 🎯 Common 500 Error Causes & Fixes

### Issue 1: Missing Database Table
**Symptom:** "SQLSTATE[42S02]: Table 'db.categories' doesn't exist"

**Fix:**
```bash
php artisan migrate
# or create table manually with migration
```

### Issue 2: Validation Failed
**Symptom:** ValidationException thrown but not caught properly

**Fix:**
```php
// Make sure ValidationException is handled in exception handler
// app/Exceptions/Handler.php should catch it and return JSON
```

### Issue 3: File Upload Issues
**Symptom:** Error when uploading image

**Fix:**
```bash
# Ensure storage/app/public is writable
chmod -R 777 storage/
chmod -R 777 bootstrap/cache/

# Create storage link if needed
php artisan storage:link
```

### Issue 4: Mass Assignment Error
**Symptom:** "Add [name] to fillable property to allow mass assignment"

**Fix:**
```php
// app/Models/Category.php
class Category extends Model {
    protected $fillable = ['name', 'image'];
}
```

### Issue 5: CORS Issue
**Symptom:** Browser console shows CORS error, backend doesn't get request

**Fix:**
- Make sure CORS middleware is registered in `app/Http/Kernel.php`
- Check headers are not blocking request

---

## 🧪 Step-by-Step Testing

### Frontend Test
1. Open `http://localhost:3000/kasir/categories` (or your Nuxt port)
2. Click "Tambah Kategori"
3. Enter: `Test Category`
4. Leave image empty first
5. Click "Simpan"
6. **Expected:** Success message OR detailed error in console
7. Check console logs (F12) for debugging information

### Network Test  
1. Same as above
2. Open F12 → Network tab
3. Check POST request:
   - Status code (should be 201 for success, 500 for error)
   - Response body (error message)
   - Request body (form data sent)

### Backend Test
```bash
# In Laravel project directory
php artisan tinker

# Try creating category directly
>>> Category::create(['name' => 'Test Category'])

# If this works, issue is in API handler
# If it fails, issue is in model/database
```

---

## 📊 Response Expected Formats

### Success Response (201)
```json
{
  "success": true,
  "data": {
    "id": 1,
    "name": "Test Category",
    "image": null,
    "created_at": "2024-01-01T00:00:00Z",
    "updated_at": "2024-01-01T00:00:00Z"
  },
  "message": "Category created successfully"
}
```

### Validation Error (422)
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "name": ["The name field is required."]
  }
}
```

### Server Error (500)
```json
{
  "message": "Server Error",
  "exception": "Exception class name",
  "file": "/path/to/file.php",
  "line": 123
}
```

---

## 🛠️ Advanced Debugging

### Using Browser DevTools
```javascript
// In browser console, inspect the fetch request/response
const response = await fetch('http://127.0.0.1:8000/api/categories', {
  method: 'POST',
  body: new FormData(document.querySelector('form')),
  // No Content-Type header - let browser set it
})
const data = await response.json()
console.log({status: response.status, data})
```

### Using Postman
1. Create POST request to `http://127.0.0.1:8000/api/categories`
2. Go to "Body" tab
3. Select "form-data"
4. Add fields:
   - `name` = "Test Category" (Text)
   - `image` = (File, if testing)
5. Send request
6. Check response and status code

### Backend File Structure Check
```bash
# Verify these files exist:
app/Http/Controllers/CategoryController.php
app/Models/Category.php
routes/api.php
database/migrations/*_create_categories_table.php
```

---

## 📝 Debugging Checklist Summary

- [ ] Check browser console for frontend logs
- [ ] Check Network tab for request/response details
- [ ] Verify API endpoint exists in `routes/api.php`
- [ ] Verify Category model and controller exist
- [ ] Verify database table has correct structure
- [ ] Run migrations if needed
- [ ] Check Laravel error log: `storage/logs/laravel.log`
- [ ] Enable `APP_DEBUG=true` in `.env`
- [ ] Test with cURL or Postman
- [ ] Check CORS configuration
- [ ] Verify file upload storage is writable
- [ ] Check model has `$fillable` property set correctly

---

## 💡 Quick Fixes to Try

1. **Clear cache:**
   ```bash
   php artisan cache:clear
   php artisan config:clear
   php artisan route:clear
   ```

2. **Check file permissions:**
   ```bash
   chmod -R 777 storage/ bootstrap/cache/
   ```

3. **Verify database:**
   ```bash
   php artisan migrate:reset
   php artisan migrate
   ```

4. **Check if server is running:**
   ```bash
   # Laravel
   php artisan serve
   
   # Nuxt (separate terminal)
   npm run dev
   ```

---

## 📞 Getting Help

If still stuck, provide:
1. Full error message from `storage/logs/laravel.log`
2. Screenshot of Network tab response
3. Output of `php artisan migrate:status`
4. Output of `php artisan route:list | grep categories`
5. Content of `app/Http/Controllers/CategoryController.php`
