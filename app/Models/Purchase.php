<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    protected $fillable = [
        'no_pembelian',
        'tanggal',
        'supplier',
        'total_qty',
        'total_nilai'
    ];

    public function details()
    {
        return $this->hasMany(PurchaseDetail::class);
    }
}
