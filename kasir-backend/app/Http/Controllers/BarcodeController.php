<?php
// app/Http/Controllers/BarcodeController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class BarcodeController extends Controller
{
    /**
     * Generate barcode for a single product
     */
    public function generate(Request $request)
    {
        \Log::info('=== BARCODE GENERATE REQUEST START ===');
        \Log::info('Request Data:', $request->all());

        try {
            // Validasi input
            $validator = Validator::make($request->all(), [
                'product_id' => 'required|integer|exists:products,id_produk',
                'type' => 'sometimes|string|in:EAN13,CODE128,UPC'
            ]);

            if ($validator->fails()) {
                \Log::error('Validation failed:', $validator->errors()->toArray());
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $productId = $request->product_id;
            $barcodeType = $request->type ?? 'EAN13';

            \Log::info('Processing product ID:', ['product_id' => $productId]);

            // Get product data
            $product = DB::table('products')
                        ->where('id_produk', $productId)
                        ->first();

            if (!$product) {
                \Log::error('Product not found:', ['product_id' => $productId]);
                return response()->json([
                    'success' => false,
                    'message' => 'Product not found'
                ], 404);
            }

            \Log::info('Product found:', [
                'id_produk' => $product->id_produk,
                'nama_produk' => $product->nama_produk,
                'existing_barcode' => $product->barcode
            ]);

            // Check if barcode already exists
            if (!empty($product->barcode)) {
                \Log::info('Barcode already exists for product:', [
                    'product_id' => $productId,
                    'existing_barcode' => $product->barcode
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Barcode already exists',
                    'data' => [
                        'product_id' => $product->id_produk,
                        'product_name' => $product->nama_produk,
                        'barcode_number' => $product->barcode,
                        'barcode_type' => $barcodeType,
                        'price' => $product->harga_jual,
                        'stock' => $product->stok
                    ]
                ]);
            }

            // Generate new barcode
            $barcodeNumber = $this->generateEAN13();
            
            \Log::info('Generated new barcode:', [
                'barcode' => $barcodeNumber,
                'type' => $barcodeType
            ]);

            // Update product with new barcode
            $updated = DB::table('products')
                        ->where('id_produk', $productId)
                        ->update([
                            'barcode' => $barcodeNumber,
                            'updated_at' => now()
                        ]);

            if (!$updated) {
                \Log::error('Failed to update product with barcode');
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to update product with barcode'
                ], 500);
            }

            \Log::info('Product updated successfully with barcode');

            // Return success response
            $responseData = [
                'success' => true,
                'message' => 'Barcode generated successfully',
                'data' => [
                    'product_id' => $product->id_produk,
                    'product_name' => $product->nama_produk,
                    'barcode_number' => $barcodeNumber,
                    'barcode_type' => $barcodeType,
                    'price' => $product->harga_jual,
                    'stock' => $product->stok,
                    'category_id' => $product->fid_kategori
                ]
            ];

            \Log::info('=== BARCODE GENERATE RESPONSE ===', $responseData);

            return response()->json($responseData);

        } catch (\Exception $e) {
            \Log::error('Barcode generation error:', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Server error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Generate barcodes for multiple products
     */
    public function bulkGenerate(Request $request)
    {
        \Log::info('=== BULK BARCODE GENERATE REQUEST START ===');
        \Log::info('Request Data:', $request->all());

        try {
            // Validasi input
            $validator = Validator::make($request->all(), [
                'product_ids' => 'required|array',
                'product_ids.*' => 'integer|exists:products,id_produk',
                'type' => 'sometimes|string|in:EAN13,CODE128,UPC'
            ]);

            if ($validator->fails()) {
                \Log::error('Bulk validation failed:', $validator->errors()->toArray());
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $productIds = $request->product_ids;
            $barcodeType = $request->type ?? 'EAN13';

            \Log::info('Processing product IDs:', $productIds);

            $generated = [];
            $failed = [];

            foreach ($productIds as $productId) {
                try {
                    \Log::info('Processing product:', ['product_id' => $productId]);

                    // Get product data
                    $product = DB::table('products')
                                ->where('id_produk', $productId)
                                ->first();

                    if (!$product) {
                        $failed[] = [
                            'product_id' => $productId,
                            'error' => 'Product not found'
                        ];
                        continue;
                    }

                    // Check if barcode already exists
                    if (!empty($product->barcode)) {
                        $failed[] = [
                            'product_id' => $productId,
                            'error' => 'Barcode already exists: ' . $product->barcode
                        ];
                        continue;
                    }

                    // Generate new barcode
                    $barcodeNumber = $this->generateEAN13();

                    // Update product with new barcode
                    $updated = DB::table('products')
                                ->where('id_produk', $productId)
                                ->update([
                                    'barcode' => $barcodeNumber,
                                    'updated_at' => now()
                                ]);

                    if ($updated) {
                        $generated[] = [
                            'product_id' => $productId,
                            'product_name' => $product->nama_produk,
                            'barcode_number' => $barcodeNumber,
                            'price' => $product->harga_jual
                        ];
                        
                        \Log::info('Barcode generated for product:', [
                            'product_id' => $productId,
                            'barcode' => $barcodeNumber
                        ]);
                    } else {
                        $failed[] = [
                            'product_id' => $productId,
                            'error' => 'Failed to update product with barcode'
                        ];
                    }

                } catch (\Exception $e) {
                    \Log::error('Error processing product:', [
                        'product_id' => $productId,
                        'error' => $e->getMessage()
                    ]);

                    $failed[] = [
                        'product_id' => $productId,
                        'error' => $e->getMessage()
                    ];
                }
            }

            $responseData = [
                'success' => true,
                'message' => 'Bulk barcode generation completed',
                'data' => [
                    'generated' => $generated,
                    'failed' => $failed,
                    'total_generated' => count($generated),
                    'total_failed' => count($failed)
                ]
            ];

            \Log::info('=== BULK BARCODE GENERATE RESPONSE ===', $responseData);

            return response()->json($responseData);

        } catch (\Exception $e) {
            \Log::error('Bulk barcode generation error:', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Server error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get barcode for a product
     */
    public function getBarcode($productId)
    {
        try {
            $product = DB::table('products')
                        ->where('id_produk', $productId)
                        ->first();

            if (!$product) {
                return response()->json([
                    'success' => false,
                    'message' => 'Product not found'
                ], 404);
            }

            if (empty($product->barcode)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Barcode not found for this product'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'product_id' => $product->id_produk,
                    'product_name' => $product->nama_produk,
                    'barcode_number' => $product->barcode,
                    'price' => $product->harga_jual,
                    'stock' => $product->stok
                ]
            ]);

        } catch (\Exception $e) {
            \Log::error('Get barcode error:', [
                'product_id' => $productId,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Server error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Generate EAN13 barcode number
     */
    private function generateEAN13()
    {
        // Format: 89 (Indonesia) + 10 digit random + checksum
        $prefix = '89';
        $random = str_pad(random_int(0, 9999999999), 10, '0', STR_PAD_LEFT);
        $base = $prefix . $random;
        
        // Calculate EAN13 checksum
        $checksum = $this->calculateEAN13Checksum($base);
        
        return $base . $checksum;
    }

    /**
     * Calculate EAN13 checksum
     */
    private function calculateEAN13Checksum($number)
    {
        $sum = 0;
        
        // Loop through first 12 digits
        for ($i = 0; $i < 12; $i++) {
            $digit = (int)$number[$i];
            // Multiply by 3 if position is even (0-based index)
            $sum += ($i % 2 === 0) ? $digit : $digit * 3;
        }
        
        $checksum = (10 - ($sum % 10)) % 10;
        return $checksum;
    }

    /**
     * Search product by barcode
     */
    public function search($barcode)
    {
        \Log::info('=== BARCODE SEARCH REQUEST ===', ['barcode' => $barcode]);

        try {
            // Clean the barcode (remove non-numeric characters)
            $cleanBarcode = preg_replace('/[^0-9]/', '', $barcode);

            \Log::info('Searching for barcode:', ['original' => $barcode, 'clean' => $cleanBarcode]);

            // Search for product with this barcode
            $product = DB::table('products')
                        ->where('barcode', $cleanBarcode)
                        ->first();

            if (!$product) {
                \Log::info('Product not found for barcode:', ['barcode' => $cleanBarcode]);
                return response()->json([
                    'success' => false,
                    'message' => 'Product not found for barcode: ' . $barcode
                ], 404);
            }

            \Log::info('Product found:', [
                'id_produk' => $product->id_produk,
                'nama_produk' => $product->nama_produk,
                'barcode' => $product->barcode
            ]);

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $product->id_produk,
                    'name' => $product->nama_produk,
                    'price' => $product->harga_jual,
                    'stock' => $product->stok,
                    'description' => $product->deskripsi,
                    'category_name' => $product->nama_kategori,
                    'availability' => $product->ketersediaan,
                    'cost_price' => $product->harga_modal,
                    'profit' => $product->keuntungan,
                    'estimate' => $product->estimasi,
                    'photo_url' => $product->foto ? url('storage/' . $product->foto) : null,
                    'barcode_number' => $product->barcode
                ]
            ]);

        } catch (\Exception $e) {
            \Log::error('Barcode search error:', [
                'barcode' => $barcode,
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Search error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Scan barcode (alias for search)
     */
    public function scan($barcode)
    {
        return $this->search($barcode);
    }

    /**
     * Verify EAN13 barcode
     */
    public function verifyBarcode($barcode)
    {
        try {
            if (strlen($barcode) !== 13) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid barcode length'
                ], 400);
            }

            $base = substr($barcode, 0, 12);
            $providedChecksum = (int)substr($barcode, 12, 1);
            $calculatedChecksum = $this->calculateEAN13Checksum($base);

            $isValid = ($providedChecksum === $calculatedChecksum);

            return response()->json([
                'success' => true,
                'data' => [
                    'barcode' => $barcode,
                    'is_valid' => $isValid,
                    'provided_checksum' => $providedChecksum,
                    'calculated_checksum' => $calculatedChecksum
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Verification error: ' . $e->getMessage()
            ], 500);
        }
    }
}