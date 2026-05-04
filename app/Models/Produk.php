<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    // INI DIA KUNCINYA! Kasih izin buat kolom-kolom ini:
    protected $fillable = [
        'nama_produk', 
        'harga', 
        'stok'
    ];
}