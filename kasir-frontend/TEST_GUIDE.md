# 🎯 Action Guide - Test Category Creation

## What Was Fixed

The backend API was using wrong column names when creating categories:
- ❌ Was trying: `INSERT INTO kategori (kategori, gambar)`
- ✅ Now uses: `INSERT INTO kategori (nama_kategori, gambar)`

---

## Test It Now

### Step 1: Open Your Nuxt Frontend
```
http://localhost:3000/kasir/categories
```

### Step 2: Create a Category
1. Click **"Tambah Kategori"** button
2. Enter category name: `Test Category`
3. Leave image empty (optional)
4. Click **"Simpan"**

### Expected Results ✅

**Success:**
- ✅ Green notification: "Kategori berhasil dibuat!"
- ✅ New category appears in the table
- ✅ No 500 error in console

**Console Logs (F12):**
```
✅ Appended name: Test Category
⚠️ No image file selected
📋 FormData entries: {name: "Test Category"}
📡 Create URL: http://127.0.0.1:8000/api/categories
✅ Create response: {success: true, data: {...}}
✅ Category created
```

### If Still Getting 500 Error

Check the backend error log:
```powershell
# In your Laravel project folder
Get-Content .\storage\logs\laravel.log -Tail 50
```

Look for new error messages - they will now show more detail.

---

## What Was Changed in Backend

### Files Modified
- `routes/api.php` (3 locations)

### Changes Summary

**1. Category Creation (POST)**
```php
// OLD - WRONG ❌
'kategori' => $request->name,

// NEW - CORRECT ✅
'nama_kategori' => trim($request->name),
```

**2. Category Listing (GET)**
```php
// OLD - WRONG ❌
->select('id', 'kategori as name', 'gambar as image')
->orderBy('kategori', 'asc')

// NEW - CORRECT ✅
->select('id', 'nama_kategori as name', 'gambar as image')
->orderBy('nama_kategori', 'asc')
```

**3. Category Update (PUT)**
```php
// OLD - WRONG ❌
'kategori' => $request->name,
'unique:kategori,kategori,'

// NEW - CORRECT ✅
'nama_kategori' => trim($request->name),
'unique:kategori,nama_kategori,'
```

---

## Validation & Error Handling

The API now properly validates:
- ✅ Category name is required (min 2 chars, max 255 chars)
- ✅ Category name must be unique
- ✅ Image file is optional but must be valid image
- ✅ Image file max 5MB
- ✅ Returns 422 for validation errors
- ✅ Returns 500 with detailed error for server issues

---

## Database Structure

Your `kategori` table has:
```
id (INT)
nama_kategori (VARCHAR) - CORRECT COLUMN NAME
gambar (VARCHAR, NULL)
created_at (TIMESTAMP)
updated_at (TIMESTAMP)
```

All endpoints now use `nama_kategori` instead of `kategori`. ✅

---

## Troubleshooting Checklist

- [ ] Backend Laravel server is running: `php artisan serve`
- [ ] Frontend Nuxt server is running: `npm run dev`
- [ ] Both servers are on correct ports (8000 and 3000)
- [ ] Database is connected and running
- [ ] Table `kategori` exists in database
- [ ] Column `nama_kategori` exists in `kategori` table
- [ ] Can see detailed logs in browser console (F12)
- [ ] Can see error logs in `storage/logs/laravel.log`

---

## Quick Test Commands

**Test 1: Check if API is reachable**
```powershell
curl http://127.0.0.1:8000/api/health
```

**Test 2: List categories**
```powershell
curl http://127.0.0.1:8000/api/categories
```

**Test 3: Check database table**
```bash
php artisan tinker
>>> DB::select("DESCRIBE kategori")
>>> DB::table('kategori')->get()
```

---

## Support

If you encounter any issues:

1. **Check browser console (F12)** - Look for detailed error logs
2. **Check Laravel log** - `storage/logs/laravel.log` has the actual error
3. **Verify table structure** - Make sure `nama_kategori` column exists
4. **Restart servers** - Sometimes helps clear cache issues

---

**Status:** 🟢 Ready to test! Try creating a category now.
