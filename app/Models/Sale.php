<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id', 
        'member_id', 
        'qty', 
        'variant', 
        'total_price', 
        'is_printed'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    /**
     * Logika Transaksi: Mendukung pembayaran Tunai (Cash) dan Tukar Poin (Point)
     * 1 Poin = Rp 1.000
     */
    public static function processTransaction($productId, $qty, $memberId = null, $variant = null, $paymentMethod = 'cash')
    {
        $product = Product::find($productId);

        if (!$product || $product->stock < $qty) {
            return false;
        }

        $totalPrice = $product->price * $qty;
        
        // Pengecekan jika menggunakan metode pembayaran Poin
        if ($memberId && $paymentMethod == 'point') {
            $member = Member::find($memberId);
            if ($member) {
                $pointsNeeded = $totalPrice / 1000; // 1 Poin = 1000 Rupiah
                
                if ($member->points < $pointsNeeded) {
                    return 'insufficient_points'; // Poin tidak cukup
                }
                
                // Potong Poin Member
                $member->decrement('points', $pointsNeeded);
                
                // Set total_price jadi 0 karena sudah lunas pakai poin
                $totalPrice = 0;
            }
        } 
        // Pengecekan jika pembayaran Tunai (Cash), member dapat poin tambahan
        elseif ($memberId && $paymentMethod == 'cash') {
            $member = Member::find($memberId);
            if ($member) {
                // Member dapat 1 poin per qty (atau sesuaikan dengan keinginanmu)
                $member->increment('points', $qty); 
            }
        }

        // Potong stok produk
        $product->decrement('stock', $qty);

        // Simpan data transaksi
        return self::create([
            'product_id'  => $productId,
            'member_id'   => $memberId,
            'qty'         => $qty, 
            'variant'     => $variant,
            'total_price' => $totalPrice,
            'is_printed'  => false 
        ]);
    }
}