<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    protected $table = 'penjualan';

    protected $fillable = ['user_id', 'total'];

    // Satu penjualan dimiliki satu pembeli (user)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Satu penjualan punya banyak rincian barang
    public function detail()
    {
        return $this->hasMany(DetailPenjualan::class);
    }
}