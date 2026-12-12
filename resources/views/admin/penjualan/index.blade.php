<x-app-layout>
    <h4 class="mb-3">Data Penjualan</h4>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Pembeli</th>
                        <th>Produk yang Dibeli</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($penjualan as $item)
                        <tr>
                            <td>{{ $penjualan->firstItem() + $loop->index }}</td>
                            <td>{{ $item->created_at->format('d-m-Y H:i') }}</td>
                            <td>{{ $item->user->name }}</td>
                            <td>
                                @foreach ($item->detail as $d)
                                    {{ $d->produk->nama_produk }} &times; {{ $d->jumlah }}
                                    (Rp {{ number_format($d->harga, 0, ',', '.') }})<br>
                                @endforeach
                            </td>
                            <td>Rp {{ number_format($item->total, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Belum ada transaksi penjualan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $penjualan->links() }}
    </div>
</x-app-layout>
