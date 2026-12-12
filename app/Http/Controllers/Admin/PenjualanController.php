<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Penjualan;

class PenjualanController extends Controller
{
    // Daftar semua transaksi penjualan (terbaru di atas)
    public function index()
    {
        $penjualan = Penjualan::with('user', 'detail.produk')
            ->latest()
            ->paginate(10);

        return view('admin.penjualan.index', compact('penjualan'));
    }
}
