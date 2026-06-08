<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
    {
        return Kategori::all();
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'kategori' => 'required',
            'gambar' => 'nullable|image'
        ]);

        if ($r->hasFile('gambar')) {
            $data['gambar'] = $r->file('gambar')->store('kategori', 'public');
        }

        return Kategori::create($data);
    }

    public function show($id)
    {
        return Kategori::findOrFail($id);
    }

    public function update(Request $r, $id)
    {
        $kategori = Kategori::findOrFail($id);

        $data = $r->validate([
            'kategori' => 'required',
            'gambar' => 'nullable|image'
        ]);

        if ($r->hasFile('gambar')) {
            $data['gambar'] = $r->file('gambar')->store('kategori', 'public');
        }

        $kategori->update($data);
        return $kategori;
    }

    public function destroy($id)
    {
        Kategori::findOrFail($id)->delete();
        return ['msg' => 'Berhasil dihapus'];
    }
}
