<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use HasFactory;

    // Pastikan 'points' ada di sini agar bisa di-update otomatis
    protected $fillable = ['name', 'phone', 'points'];
}