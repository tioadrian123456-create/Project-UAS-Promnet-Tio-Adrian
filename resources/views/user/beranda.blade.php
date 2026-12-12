<x-app-layout>
    <h4 class="mb-3">Daftar Produk</h4>

    {{-- Pesan error validasi jumlah --}}
    @if ($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    {{-- Form pencarian (method GET, tanpa @csrf) --}}
    <form action="{{ route('user.beranda') }}" method="GET" class="d-flex gap-2 mb-4" style="max-width: 480px;">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama produk...">
        <button type="submit" class="btn btn-outline-success">Cari</button>
        @if (request('q'))
            <a href="{{ route('user.beranda') }}" class="btn btn-outline-secondary">Reset</a>
        @endif
    </form>

    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-3">
        @forelse ($produk as $item)
            <div class="col">
                <div class="card h-100 shadow-sm">
                    <img src="{{ $item->gambar_url }}" alt="{{ $item->nama_produk }}"
                         class="card-img-top" style="height: 180px; object-fit: cover;">

                    <div class="card-body d-flex flex-column">
                        <small class="text-muted">{{ $item->kategori }}</small>
                        <h6 class="card-title">{{ $item->nama_produk }}</h6>
                        <p class="small text-muted">{{ Str::limit($item->deskripsi, 70) }}</p>
                        <p class="fw-bold text-success mb-1">Rp {{ number_format($item->harga, 0, ',', '.') }}</p>
                        <p class="small">Stok: {{ $item->stok }} {{ $item->satuan }}</p>

                        <div class="mt-auto">
                            @guest
                                <a href="{{ route('login') }}" class="btn btn-outline-success btn-sm w-100">Login untuk membeli</a>
                            @else
                                @if (! Auth::user()->isAdmin())
                                    @if ($item->stok > 0)
                                        <form action="{{ route('keranjang.tambah', $item) }}" method="POST" class="d-flex gap-2">
                                            @csrf
                                            <input type="number" name="jumlah" value="1" min="1" max="{{ $item->stok }}"
                                                   class="form-control form-control-sm" style="width: 70px;">
                                            <button type="submit" class="btn btn-success btn-sm flex-grow-1">+ Keranjang</button>
                                        </form>
                                    @else
                                        <button type="button" class="btn btn-secondary btn-sm w-100" disabled>Stok habis</button>
                                    @endif
                                @endif
                            @endguest
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info">Produk tidak ditemukan.</div>
            </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $produk->links() }}
    </div>
</x-app-layout>
