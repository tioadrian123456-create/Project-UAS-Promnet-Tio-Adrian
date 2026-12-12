<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    // Daftar produk + pencarian + pagination
    public function index(Request $request)
    {
        $produk = Produk::when($request->q, fn ($query, $cari) => $query->where('nama_produk', 'like', "%{$cari}%"))
            ->orderBy('nama_produk')
            ->paginate(5)
            ->withQueryString();

        return view('admin.produk.index', compact('produk'));
    }

    // Form tambah
    public function create()
    {
        $produk = new Produk();

        return view('admin.produk.create', compact('produk'));
    }

    // Simpan produk baru
    public function store(Request $request)
    {
        $data = $this->validasi($request);

        unset($data['gambar']);
        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('produk', 'public');
        }

        Produk::create($data);

        return redirect()->route('admin.produk.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    // Form ubah
    public function edit(Produk $produk)
    {
        return view('admin.produk.edit', compact('produk'));
    }

    // Simpan perubahan produk
    public function update(Request $request, Produk $produk)
    {
        $data = $this->validasi($request);

        unset($data['gambar']);
        if ($request->hasFile('gambar')) {
            // Hapus gambar lama, lalu simpan gambar baru
            if ($produk->gambar) {
                Storage::disk('public')->delete($produk->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('produk', 'public');
        }

        $produk->update($data);

        return redirect()->route('admin.produk.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    // Hapus produk
    public function destroy(Produk $produk)
    {
        // Produk yang sudah pernah terjual tidak boleh dihapus
        if ($produk->detail()->exists()) {
            return redirect()->route('admin.produk.index')
                ->with('error', 'Produk "' . $produk->nama_produk . '" sudah pernah terjual sehingga tidak bisa dihapus.');
        }

        if ($produk->gambar) {
            Storage::disk('public')->delete($produk->gambar);
        }

        $produk->delete();

        return redirect()->route('admin.produk.index')
            ->with('success', 'Produk "' . $produk->nama_produk . '" berhasil dihapus.');
    }

    // Aturan validasi yang dipakai bersama oleh store dan update
    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama_produk' => 'required|string|max:150',
            'kategori'    => 'required|string|max:60',
            'harga'       => 'required|integer|min:0',
            'stok'        => 'required|integer|min:0',
            'satuan'      => 'required|string|max:30',
            'deskripsi'   => 'required|string',
            'gambar'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'nama_produk.required' => 'Nama produk wajib diisi.',
            'kategori.required'    => 'Kategori wajib diisi.',
            'harga.required'       => 'Harga wajib diisi.',
            'harga.integer'        => 'Harga harus berupa angka bulat.',
            'harga.min'            => 'Harga tidak boleh negatif.',
            'stok.required'        => 'Stok wajib diisi.',
            'stok.integer'         => 'Stok harus berupa angka bulat.',
            'stok.min'             => 'Stok tidak boleh negatif.',
            'satuan.required'      => 'Satuan wajib diisi.',
            'deskripsi.required'   => 'Deskripsi wajib diisi.',
            'gambar.image'         => 'File harus berupa gambar.',
            'gambar.mimes'         => 'Gambar harus berformat JPG atau PNG.',
            'gambar.max'           => 'Ukuran gambar maksimal 2 MB.',
        ]);
    }
}
