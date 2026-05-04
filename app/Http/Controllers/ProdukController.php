<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    // 1. Tampilkan Semua Data
public function index(Request $request)
{
    $cari = $request->search;

    $semuaProduk = \App\Models\Produk::when($cari, function ($query) use ($cari) {
        return $query->where('nama_produk', 'like', '%' . $cari . '%');
    })->get();

    return view('produk.index', compact('semuaProduk'));
}

    // 2. Form Tambah
    public function create()
    {
        return view('produk.create');
    }

    // 3. Simpan Data Baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required',
            'harga' => 'required|numeric',
            'stok' => 'required|numeric',
        ]);

        Produk::create($request->all());

        return redirect('/produk')->with('success', 'Barang berhasil ditambah!');
    }

    // 4. Form Edit
    public function edit($id)
    {
        $produk = Produk::findOrFail($id);
        return view('produk.edit', compact('produk'));
    }

    // 5. Update Data
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_produk' => 'required',
            'harga' => 'required|numeric',
            'stok' => 'required|numeric',
        ]);

        $produk = Produk::findOrFail($id);
        $produk->update($request->all());

        return redirect('/produk')->with('success', 'Product updated successfully');
    }

    // 6. Hapus Data
    public function destroy($id)
    {
        $produk = Produk::findOrFail($id);
        $produk->delete();

        return redirect('/produk')->with('success', 'Barang berhasil dihapus!');
    }
}