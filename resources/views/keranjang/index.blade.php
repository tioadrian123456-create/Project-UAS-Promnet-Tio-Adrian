<x-app-layout>
    <h4 class="mb-3">Keranjang Belanja</h4>

    @if (count($items) > 0)
        <div class="card shadow-sm">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Produk</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $item)
                            <tr>
                                <td>
                                    <img src="{{ $item['produk']->gambar_url }}" alt="{{ $item['produk']->nama_produk }}"
                                         width="50" height="50" class="rounded me-2" style="object-fit: cover;">
                                    {{ $item['produk']->nama_produk }}
                                </td>
                                <td>Rp {{ number_format($item['produk']->harga, 0, ',', '.') }}</td>
                                <td>{{ $item['jumlah'] }} {{ $item['produk']->satuan }}</td>
                                <td>Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</td>
                                <td>
                                    <form action="{{ route('keranjang.hapus', $item['produk']) }}" method="POST"
                                          onsubmit="return confirm('Hapus produk dari keranjang?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3" class="text-end">Total</th>
                            <th colspan="2">Rp {{ number_format($total, 0, ',', '.') }}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <div class="d-flex gap-2 mt-3">
            <a href="{{ route('user.beranda') }}" class="btn btn-secondary">Lanjut Belanja</a>

            <form action="{{ route('checkout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-success">Checkout</button>
            </form>
        </div>
    @else
        <div class="alert alert-info">
            Keranjang masih kosong. <a href="{{ route('user.beranda') }}">Lihat produk</a>
        </div>
    @endif
</x-app-layout>
