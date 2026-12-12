<x-app-layout>
    <h4 class="mb-3">Tambah Produk</h4>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.produk.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                @include('admin.produk._form')

                <button type="submit" class="btn btn-success">Simpan</button>
                <a href="{{ route('admin.produk.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</x-app-layout>
