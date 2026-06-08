<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\TransaksiItem;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index()
    {
        return Transaksi::with('items.produk')->latest()->get();
    }

    public function store(Request $r)
    {
        $r->validate([
            'items' => 'required|array',
        ]);

        $no_faktur = "FK-" . time();

        $total_harga = 0;
        $total_keuntungan = 0;

        foreach ($r->items as $item) {
            $produk = Produk::find($item['produk_id']);

            if ($produk->stok < $item['qty']) {
                return response()->json(['msg' => 'Stok tidak cukup untuk '.$produk->nama_produk], 400);
            }

            $subtotal = $produk->harga_jual * $item['qty'];
            $keuntungan = ($produk->harga_jual - $produk->harga_beli) * $item['qty'];

            $total_harga += $subtotal;
            $total_keuntungan += $keuntungan;

            // Kurangi stok
            $produk->stok -= $item['qty'];
            $produk->save();
        }

        $transaksi = Transaksi::create([
            'no_faktur' => $no_faktur,
            'fid_admin' => auth()->id(),
            'total_harga' => $total_harga,
            'total_keuntungan' => $total_keuntungan,
            'tanggal_pembelian' => now()
        ]);

        foreach ($r->items as $item) {
            $produk = Produk::find($item['produk_id']);

            TransaksiItem::create([
                'transaksi_id' => $transaksi->id,
                'produk_id' => $item['produk_id'],
                'qty' => $item['qty'],
                'subtotal' => $produk->harga_jual * $item['qty'],
                'keuntungan' => ($produk->harga_jual - $produk->harga_beli) * $item['qty']
            ]);
        }

        return Transaksi::with('items.produk')->find($transaksi->id);
    }

    public function show($id)
    {
        return Transaksi::with('items.produk')->findOrFail($id);
    }
}
