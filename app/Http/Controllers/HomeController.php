<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    // Beranda pengunjung: daftar produk + pencarian
    public function index(Request $request)
    {
        $produk = Produk::when($request->q, fn ($query, $cari) => $query->where('nama_produk', 'like', "%{$cari}%"))
            ->orderBy('nama_produk')
            ->paginate(8)
            ->withQueryString();

        return view('user.beranda', compact('produk'));
    }
}
