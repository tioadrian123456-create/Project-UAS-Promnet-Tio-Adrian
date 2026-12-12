<div class="row g-3 mb-4">
    <div class="col-12">
        <label for="nama_produk" class="form-label">Nama Produk</label>
        <input type="text" id="nama_produk" name="nama_produk"
               value="{{ old('nama_produk', $produk->nama_produk) }}"
               class="form-control @error('nama_produk') is-invalid @enderror">
        @error('nama_produk')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="kategori" class="form-label">Kategori</label>
        <input type="text" id="kategori" name="kategori"
               value="{{ old('kategori', $produk->kategori) }}"
               class="form-control @error('kategori') is-invalid @enderror">
        @error('kategori')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="satuan" class="form-label">Satuan</label>
        <input type="text" id="satuan" name="satuan"
               value="{{ old('satuan', $produk->satuan) }}"
               class="form-control @error('satuan') is-invalid @enderror">
        @error('satuan')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="harga" class="form-label">Harga (Rp)</label>
        <input type="number" id="harga" name="harga" min="0"
               value="{{ old('harga', $produk->harga) }}"
               class="form-control @error('harga') is-invalid @enderror">
        @error('harga')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="stok" class="form-label">Stok</label>
        <input type="number" id="stok" name="stok" min="0"
               value="{{ old('stok', $produk->stok) }}"
               class="form-control @error('stok') is-invalid @enderror">
        @error('stok')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="deskripsi" class="form-label">Deskripsi</label>
        <textarea id="deskripsi" name="deskripsi" rows="3"
                  class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $produk->deskripsi) }}</textarea>
        @error('deskripsi')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="gambar" class="form-label">Gambar (opsional, JPG/PNG maks 2 MB)</label>
        <input type="file" id="gambar" name="gambar" accept="image/png,image/jpeg"
               class="form-control @error('gambar') is-invalid @enderror">
        @error('gambar')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        @if ($produk->exists)
            <img src="{{ $produk->gambar_url }}" alt="{{ $produk->nama_produk }}"
                 class="img-thumbnail mt-2" style="max-height: 120px;">
        @endif
    </div>
</div>
