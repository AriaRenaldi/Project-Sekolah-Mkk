## BARCODE SCANNING FLOW DIAGRAM

```
┌─────────────────────────────────────────────────────────────────┐
│                     PAGE LOAD (onMounted)                        │
│                                                                   │
│  1. loadProducts() → GET /api/products → products.value         │
│  2. loadCategories() → GET /api/categories                      │
│  3. loadCartFromLocalStorage() → restore cart                   │
│  4. Load JsBarcode library from CDN                             │
└─────────────────────────────────────────────────────────────────┘
                              ↓
┌─────────────────────────────────────────────────────────────────┐
│              BARCODE SCANNER INPUT (Template)                    │
│                                                                   │
│  <input v-model="scannedBarcode"                                │
│         @keyup.enter="processScannedBarcode"                    │
│         placeholder="Scan barcode EAN-13..." />                 │
│                                                                   │
│  Color: Blue (#3b82f6)                                          │
│  Position: First in search/filter section                       │
└─────────────────────────────────────────────────────────────────┘
                              ↓
                    USER PRESSES ENTER
                              ↓
┌─────────────────────────────────────────────────────────────────┐
│              processScannedBarcode() FUNCTION                    │
│                                                                   │
│  1. Validate input length >= 3 chars                            │
│  2. Check if products.value.length > 0                         │
│  3. Trim whitespace                                             │
└─────────────────────────────────────────────────────────────────┘
                              ↓
┌─────────────────────────────────────────────────────────────────┐
│                    PRODUCT LOOKUP (3 Methods)                    │
│                                                                   │
│  METHOD 1: Direct EAN-13 Match                                  │
│  ┌───────────────────────────────────────────────────────────┐ │
│  │ For each product:                                         │ │
│  │   ean13 = generateEAN13(product.id)                       │ │
│  │   IF ean13 === scannedBarcode → FOUND!                  │ │
│  │                                                           │ │
│  │ Example:                                                  │ │
│  │   Product ID: 1                                           │ │
│  │   EAN-13: 8990000000001                                  │ │
│  └───────────────────────────────────────────────────────────┘ │
│                                                                   │
│  IF NOT FOUND ↓                                                  │
│                                                                   │
│  METHOD 2: Extract ID from Barcode                              │
│  ┌───────────────────────────────────────────────────────────┐ │
│  │ IF barcode includes '899':                                │ │
│  │   productId = parseInt(barcode.substring(3, 12))         │ │
│  │   Find product with id === productId                     │ │
│  │                                                           │ │
│  │ Example:                                                  │ │
│  │   Barcode: 8990000000001                                 │ │
│  │   Extract: substring(3,12) = "000000001"                │ │
│  │   ID: 1                                                   │ │
│  └───────────────────────────────────────────────────────────┘ │
│                                                                   │
│  IF NOT FOUND ↓                                                  │
│                                                                   │
│  METHOD 3: Fuzzy Name/ID Match                                  │
│  ┌───────────────────────────────────────────────────────────┐ │
│  │ Find product where:                                       │ │
│  │   product.name.includes(barcode) OR                       │ │
│  │   product.id.toString().includes(barcode)               │ │
│  │                                                           │ │
│  │ Example:                                                  │ │
│  │   Barcode: "1" or "Product"                             │ │
│  │   Will match product with name/id containing it          │ │
│  └───────────────────────────────────────────────────────────┘ │
└─────────────────────────────────────────────────────────────────┘
                              ↓
                    ┌─────────┴─────────┐
                    ↓                   ↓
        ┌───────────────────┐  ┌──────────────────────┐
        │ PRODUCT FOUND ✅  │  │ PRODUCT NOT FOUND ❌ │
        └───────────────────┘  └──────────────────────┘
                    ↓                   ↓
                    │         • showToast(error)
                    │         • Clear input
                    │         • Refocus
                    │         • Log available products
                    │
    ┌───────────────┴──────────────────┐
    ↓                                  ↓
┌─────────────────────┐      ┌────────────────────┐
│ CHECK AVAILABILITY  │      │ VALIDATION FAILED? │
├─────────────────────┤      └────────────────────┘
│ Stock > 0? ✅        │           ↓ YES
│ Status = 'tersedia'? │      showToast(error)
│         ↓ NO          │      Clear input
│   showToast(error)   │      Refocus
│   Clear input        │      STOP
│   Refocus            │
│   STOP               │
└─────────────────────┘
    ↓ YES (all checks pass)
┌─────────────────────────────────────────────────────────────────┐
│                      addToCart(product)                          │
│                                                                   │
│  1. Find existing item in cartItems                             │
│  2. If exists: quantity++                                       │
│  3. If new: push {...product, quantity: 1}                      │
│  4. showToast('✓ ... ditambahkan ke keranjang')                │
│  5. saveCartToLocalStorage()                                    │
└─────────────────────────────────────────────────────────────────┘
                              ↓
                    ┌─────────┴─────────┐
                    ↓                   ↓
        ┌────────────────────┐  ┌──────────────────────┐
        │ Store last product │  │ Clear barcode input  │
        │ name (3s display)  │  │ (scannedBarcode = '')│
        └────────────────────┘  └──────────────────────┘
                    ↓                   ↓
        ┌────────────────────┐  ┌──────────────────────┐
        │ Auto-open cart     │  │ Refocus input field  │
        │ (1s delay)         │  │ (barcodeInput.focus) │
        │ showCart = true    │  │ Ready for next scan! │
        └────────────────────┘  └──────────────────────┘
                    ↓
        ┌────────────────────┐
        │ USER SEES:         │
        │ • Product in cart  │
        │ • Cart sidebar     │
        │ • Success toast    │
        │ • Last product name│
        └────────────────────┘


EXAMPLE EXECUTION TRACE:

User Scan: "8990000000001" (Product ID: 1) + Press Enter

Console Output:
  🔍 Scanning barcode: 8990000000001
  📦 Total products loaded: 5
    Checking product 1 (Nike Shoes): EAN-13 8990000000001 vs 8990000000001 ✅
  ✅ Product found: {
    id: 1,
    name: "Nike Shoes",
    stock: 10,
    price: 250000,
    availability: "tersedia"
  }
  🛒 Adding to cart: {id: 1, name: "Nike Shoes", ...}
  ✅ Adding new product to cart
  📦 Cart updated, total items: 1
  ✓ Nike Shoes ditambahkan ke keranjang

UI Output:
  • Toast notification (green): "✓ Nike Shoes ditambahkan ke keranjang"
  • Input field clears
  • Product name shown: "✓ Nike Shoes" (for 3 seconds)
  • Cart sidebar auto-opens (after 1 second)
  • Input field auto-focuses
  • Cart shows: [Nike Shoes × 1] | Total: Rp 250.000

Ready for next scan! ↻


ERROR EXAMPLE TRACE:

User Scan: "9999999999999" (Invalid) + Press Enter

Console Output:
  🔍 Scanning barcode: 9999999999999
  📦 Total products loaded: 5
    Checking product 1: EAN-13 8990000000001 vs 9999999999999 ❌
    Checking product 2: EAN-13 8990000000002 vs 9999999999999 ❌
    ... (checking all products)
  ⚠️ Produk tidak ditemukan: 9999999999999
  Available products: [
    {id: 1, name: "Nike Shoes", ean13: "8990000000001"},
    {id: 2, name: "Adidas Shoes", ean13: "8990000000002"},
    ...
  ]
  ❌ Barcode '9999999999999' tidak ditemukan

UI Output:
  • Toast notification (red): "❌ Barcode '9999999999999' tidak ditemukan"
  • Input field clears
  • Input field auto-focuses
  • Cart unchanged
  • No product added

User can scan again ↻
```

---

## State Management

```javascript
// Before Scan
cartItems = []
scannedBarcode = ""
lastScannedProduct = ""
showCart = false

// After Valid Scan (Enter pressed)
cartItems = [{id: 1, name: "...", quantity: 1, ...}]
scannedBarcode = ""  // cleared after processing
lastScannedProduct = "Nike Shoes"  // shows for 3s
showCart = true  // opens after 1s delay

// After 3 seconds
lastScannedProduct = ""  // clears display

// LocalStorage
localStorage.cartItems = JSON.stringify(cartItems)  // persisted
```

---

## Error Handling

```
Entry Point: processScannedBarcode()

Error Scenarios:
1. scannedBarcode.length < 3
   → showToast('Barcode tidak valid')
   → Return early

2. products.value.length === 0
   → showToast('Data produk belum dimuat, tunggu sebentar...')
   → Return early

3. Product not found (all 3 methods)
   → showToast('❌ Barcode "..." tidak ditemukan')
   → Log available products
   → Clear input & refocus

4. Stock === 0
   → showToast('⚠️ ... - Stok Habis')
   → Clear input & refocus
   → DON'T add to cart

5. Availability !== 'tersedia'
   → showToast('⚠️ ... - Tidak Tersedia')
   → Clear input & refocus
   → DON'T add to cart

6. addToCart() error
   → showToast('Error message')
   → Clear input
   → Already handled by addToCart validation

All errors logged to console with emoji prefixes:
  🔍 = Scanning started
  📦 = Products info
  ✅ = Success
  ⚠️ = Warning
  ❌ = Error
  🚨 = Exception
```

---

## Performance Notes

- **Product lookup:** O(n) where n = number of products
  - Acceptable for most retail stores (< 10,000 products)
  - Can be optimized with indexing if needed

- **Barcode generation:** O(1) per product
  - EAN-13 generation is instant

- **localStorage:** Async in background
  - Doesn't block UI

- **Console logging:** Only in dev (can add LOG_LEVEL flag)

---

Generated: November 24, 2025
