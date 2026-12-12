<?php

namespace App\Http\Controllers;

use App\Models\DetailPenjualan;
use App\Models\Penjualan;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KeranjangController extends Controller
{
    // Menampilkan isi keranjang (disimpan di session: [id_produk => jumlah])
    public function index()
    {
        $keranjang = session('keranjang', []);

        $items = [];
        $total = 0;

        foreach (Produk::whereIn('id', array_keys($keranjang))->get() as $produk) {
            $jumlah   = $keranjang[$produk->id];
            $subtotal = $produk->harga * $jumlah;

            $items[] = [
                'produk'   => $produk,
                'jumlah'   => $jumlah,
                'subtotal' => $subtotal,
            ];
            $total += $subtotal;
        }

        return view('keranjang.index', compact('items', 'total'));
    }

    // Menambah produk ke keranjang
    public function tambah(Request $request, Produk $produk)
    {
        $request->validate([
            'jumlah' => 'required|integer|min:1',
        ], [
            'jumlah.required' => 'Jumlah wajib diisi.',
            'jumlah.integer'  => 'Jumlah harus berupa angka bulat.',
            'jumlah.min'      => 'Jumlah minimal 1.',
        ]);

        $keranjang  = session('keranjang', []);
        $jumlahBaru = ($keranjang[$produk->id] ?? 0) + $request->jumlah;

        // Jumlah di keranjang tidak boleh melebihi stok
        if ($jumlahBaru > $produk->stok) {
            return back()->with('error', 'Stok ' . $produk->nama_produk . ' hanya tersisa ' . $produk->stok . '.');
        }

        $keranjang[$produk->id] = $jumlahBaru;
        session(['keranjang' => $keranjang]);

        return back()->with('success', $produk->nama_produk . ' ditambahkan ke keranjang.');
    }

    // Menghapus satu produk dari keranjang
    public function hapus(Produk $produk)
    {
        $keranjang = session('keranjang', []);
        unset($keranjang[$produk->id]);
        session(['keranjang' => $keranjang]);

        return redirect()->route('keranjang.index')
            ->with('success', $produk->nama_produk . ' dihapus dari keranjang.');
    }

    // Checkout: simpan penjualan dan kurangi stok
    public function checkout()
    {
        $keranjang = session('keranjang', []);

        if (empty($keranjang)) {
            return redirect()->route('keranjang.index')->with('error', 'Keranjang masih kosong.');
        }

        $daftarProduk = Produk::whereIn('id', array_keys($keranjang))->get();

        // 1. Pastikan stok semua produk masih cukup
        foreach ($daftarProduk as $produk) {
            if ($keranjang[$produk->id] > $produk->stok) {
                return redirect()->route('keranjang.index')
                    ->with('error', 'Stok ' . $produk->nama_produk . ' tidak cukup (sisa ' . $produk->stok . ').');
            }
        }

        // 2. Hitung total belanja
        $total = 0;
        foreach ($daftarProduk as $produk) {
            $total += $produk->harga * $keranjang[$produk->id];
        }

        // 3. Simpan penjualan
        $penjualan = Penjualan::create([
            'user_id' => Auth::id(),
            'total'   => $total,
        ]);

        // 4. Simpan rincian dan kurangi stok di database
        foreach ($daftarProduk as $produk) {
            $jumlah = $keranjang[$produk->id];

            DetailPenjualan::create([
                'penjualan_id' => $penjualan->id,
                'produk_id'    => $produk->id,
                'jumlah'       => $jumlah,
                'harga'        => $produk->harga,
            ]);

            $produk->update(['stok' => $produk->stok - $jumlah]);
        }

        // 5. Kosongkan keranjang
        session()->forget('keranjang');

        return redirect()->route('user.beranda')
            ->with('success', 'Checkout berhasil! Total belanja Rp ' . number_format($total, 0, ',', '.') . '.');
    }
}
