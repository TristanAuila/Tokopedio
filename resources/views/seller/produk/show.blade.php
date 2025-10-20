<x-app-layout>
    <div class="p-5">
        <h1 class="text-3xl font-bold mb-4">{{ $produk->nama }}</h1>

        @if($produk->gambar)
            <img src="{{ asset('storage/' . $produk->gambar) }}" alt="Gambar Produk" class="w-64 h-64 object-cover mb-4">
        @endif

        <p><strong>Harga:</strong> Rp {{ number_format($produk->harga, 0, ',', '.') }}</p>
        <p><strong>Stok:</strong> {{ $produk->stok }}</p>
        <p><strong>Status:</strong> {{ $produk->status }}</p>
        <p><strong>Deskripsi:</strong> {{ $produk->deskripsi }}</p>

        <div class="mt-4">
            <a href="{{ route('seller.edit', $produk->id) }}" class="bg-blue-500 text-white px-4 py-2 rounded mr-2">Edit</a>
            <form action="{{ route('seller.destroy', $produk->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded">Delete</button>
            </form>
        </div>
    </div>
</x-app-layout>
