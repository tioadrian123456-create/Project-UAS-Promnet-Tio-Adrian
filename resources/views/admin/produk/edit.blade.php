<x-app-layout>
    <h4 class="mb-3">Ubah Produk</h4>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.produk.update', $produk) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                @include('admin.produk._form')

                <button type="submit" class="btn btn-success">Simpan Perubahan</button>
                <a href="{{ route('admin.produk.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</x-app-layout>
