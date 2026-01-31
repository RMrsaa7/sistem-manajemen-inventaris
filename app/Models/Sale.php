<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $fillable = [
        'no_pesanan','tanggal','penerima','total_qty','total_nilai'
    ];

    public function details()
    {
        return $this->hasMany(SaleDetail::class);
    }
    
}

