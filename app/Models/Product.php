<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'kode_produk',
        'nama_produk',
        'stok',
        'stok_minimum',
        'gambar'
        
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
