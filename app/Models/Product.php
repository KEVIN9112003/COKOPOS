<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    /**
     * Kolom yang diizinkan untuk diisi secara massal.
     * Kita harus menambahkan 'category' di sini agar Laravel mau menyimpan data kategori ke database.
     */
    protected $fillable = [
        'name', 
        'category', // <--- Tambahkan ini agar kategori bisa diupdate
        'stock', 
        'price', 
        'image'
    ];

    /**
     * Relasi ke model Sale
     * Satu produk bisa memiliki banyak catatan penjualan
     */
    public function sales()
    {
        return $this->hasMany(Sale::class);
    }
}