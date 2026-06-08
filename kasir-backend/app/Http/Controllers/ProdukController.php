<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function index()
    {
        $produk = Produk::with('kategori')->get();
        return response()->json([
            'success' => true,
            'data' => $produk
        ]);
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'kode_produk' => 'required|unique:produks,kode_produk',
            'nama_produk' => 'required',
            'fid_kategori' => 'required|exists:kategoris,id',
            'stok' => 'required|integer',
            'harga_beli' => 'required|integer',
            'harga_jual' => 'required|integer',
            'gambar' => 'nullable|image'
        ]);

        if ($r->hasFile('gambar')) {
            $data['gambar'] = $r->file('gambar')->store('produk', 'public');
        }

        $produk = Produk::create($data);
        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil dibuat',
            'data' => $produk
        ]);
    }

    public function show($id)
    {
        $produk = Produk::with('kategori')->findOrFail($id);
        return response()->json([
            'success' => true,
            'data' => $produk
        ]);
    }

    public function update(Request $r, $id)
    {
        $produk = Produk::findOrFail($id);

        $data = $r->validate([
            'kode_produk' => 'required',
            'nama_produk' => 'required',
            'fid_kategori' => 'required',
            'stok' => 'required|integer',
            'harga_beli' => 'required|integer',
            'harga_jual' => 'required|integer',
            'gambar' => 'nullable|image'
        ]);

        if ($r->hasFile('gambar')) {
            $data['gambar'] = $r->file('gambar')->store('produk', 'public');
        }

        $produk->update($data);
        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil diupdate',
            'data' => $produk
        ]);
    }

    public function destroy($id)
    {
        Produk::findOrFail($id)->delete();
        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil dihapus'
        ]);
    }
}
