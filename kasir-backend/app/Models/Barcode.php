<?php
// app/Models/Barcode.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barcode extends Model
{
    use HasFactory;

    protected $table = 'barcodes';

    protected $fillable = [
        'product_id',
        'barcode_number',
        'barcode_type',
        'barcode_data',
        'product_name',
        'price',
        'is_active'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_active' => 'boolean'
    ];

    /**
     * Relasi ke produk
     */
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id_produk');
    }

    /**
     * Scope untuk barcode aktif
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Get barcode image URL
     */
    public function getBarcodeImageAttribute()
    {
        if ($this->barcode_data) {
            return 'data:image/png;base64,' . $this->barcode_data;
        }
        return null;
    }
}