<?php
// app/Models/Product.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;

    protected $table = 'produks';
    protected $primaryKey = 'id';

    protected $fillable = [
        'kode_produk',
        'nama_produk',
        'fid_kategori',
        'stok',
        'harga_beli',
        'harga_jual',
        'gambar'
    ];

    protected $casts = [
        'stok' => 'integer',
        'modal' => 'decimal:2',
        'harga_jual' => 'decimal:2',
        'keuntungan' => 'decimal:2'
    ];

    /**
     * Relasi ke barcode
     */
    public function barcode()
    {
        return $this->hasOne(Barcode::class, 'product_id', 'id_produk');
    }

    /**
     * Relasi ke kategori
     */
    public function category()
    {
        return $this->belongsTo(Category::class, 'fid_kategori', 'id_kategori');
    }

    /**
     * Cek apakah produk memiliki barcode
     */
    public function hasBarcode()
    {
        return !empty($this->barcode) || !empty($this->barcode_number);
    }

    /**
     * Get barcode number
     */
    public function getBarcodeNumberAttribute()
    {
        if ($this->barcode) {
            return $this->barcode->barcode_number;
        }
        return $this->attributes['barcode'] ?? null;
    }
}