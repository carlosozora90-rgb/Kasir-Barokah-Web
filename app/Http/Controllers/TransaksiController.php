<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;

class TransaksiController extends Controller
{
    public function index()
    {
        // Ambil produk yang stoknya masih ada
        $produk = Produk::where('stok', '>', 0)->get();
        return view('transaksi.index', compact('produk'));
    }

public function simpan(Request $request)
    {
        if (!$request->items) return response()->json(['status' => 'error']);

        foreach ($request->items as $id => $item) {
            $produk = \App\Models\Produk::find($id); // Tambahin backslash (\) di depan App
            if ($produk) {
                // Cara manual biar VS Code nggak bingung
                $produk->stok = $produk->stok - $item['qty'];
                $produk->save();
            }
        }

        return response()->json(['status' => 'success']);
    }
}