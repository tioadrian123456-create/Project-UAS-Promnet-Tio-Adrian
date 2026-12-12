<x-app-layout>
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h4 class="mb-0">Data Produk</h4>
        <a href="{{ route('admin.produk.create') }}" class="btn btn-success">+ Tambah Produk</a>
    </div>

    {{-- Form pencarian (method GET, tanpa @csrf) --}}
    <form action="{{ route('admin.produk.index') }}" method="GET" class="d-flex gap-2 mb-3" style="max-width: 480px;">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama produk...">
        <button type="submit" class="btn btn-outline-success">Cari</button>
        @if (request('q'))
            <a href="{{ route('admin.produk.index') }}" class="btn btn-outline-secondary">Reset</a>
        @endif
    </form>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Gambar</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($produk as $item)
                        <tr>
                            <td>{{ $produk->firstItem() + $loop->index }}</td>
                            <td>
                                <img src="{{ $item->gambar_url }}" alt="{{ $item->nama_produk }}"
                                     width="60" height="60" class="rounded" style="object-fit: cover;">
                            </td>
                            <td>{{ $item->nama_produk }}</td>
                            <td>{{ $item->kategori }}</td>
                            <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                            <td>{{ $item->stok }} {{ $item->satuan }}</td>
                            <td>
                                <a href="{{ route('admin.produk.edit', $item) }}" class="btn btn-sm btn-warning">Edit</a>

                                <form action="{{ route('admin.produk.destroy', $item) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus produk ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Data produk tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $produk->links() }}
    </div>
</x-app-layout>
