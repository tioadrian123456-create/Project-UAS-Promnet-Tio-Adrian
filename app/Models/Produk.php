<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $table = 'produk';

    protected $fillable = [
        'nama_produk', 'kategori', 'harga', 'stok',
        'satuan', 'deskripsi', 'gambar',
    ];

    // Satu produk bisa muncul di banyak rincian penjualan
    public function detail()
    {
        return $this->hasMany(DetailPenjualan::class);
    }

    // Alamat gambar: jika kosong pakai gambar bawaan
    public function getGambarUrlAttribute(): string
    {
        if (! $this->gambar) {
            return asset('default_sembako.svg');
        }

        return asset('storage/' . $this->gambar);
    }
}
