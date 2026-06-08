<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $fillable = [
        'no_faktur',
        'fid_admin',
        'total_harga',
        'total_keuntungan',
        'tanggal_pembelian'
    ];

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'fid_admin');
    }

    public function items()
    {
        return $this->hasMany(TransaksiItem::class, 'transaksi_id');
    }
}
