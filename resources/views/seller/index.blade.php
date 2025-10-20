<x-app-layout>
    <div class="p-8 bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen dark:from-gray-900 dark:to-gray-800">
        
        <!-- Header -->
        <h1 class="text-4xl font-extrabold text-center text-indigo-700 dark:text-indigo-300 mb-6">
            {{ __('Hello') }}, {{ $user->name ?? __('Seller') }} 
        </h1>

        <!-- Product Management Header -->
        <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl p-6 mb-8 border border-gray-200 dark:border-gray-700">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-3">
                <div>
                    <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100">Kelola Produk</h2>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Atur dan pantau produk Anda dengan mudah di sini</p>
                </div>
                <a href="{{ route('seller.create') }}"
                   class="px-5 py-2.5 bg-indigo-600 text-white font-medium rounded-lg shadow hover:bg-indigo-700 transition">
                   + Tambah Produk
                </a>
            </div>
        </div>

        <!-- Product Table -->
        <section class="bg-white dark:bg-gray-900 rounded-xl shadow-xl overflow-hidden">
            <div class="p-5 overflow-x-auto">
                <table class="min-w-full text-sm text-gray-700 dark:text-gray-300">
                    <thead class="bg-indigo-100 dark:bg-gray-700 text-gray-900 dark:text-gray-200 uppercase text-xs tracking-wider">
                        <tr>
                            <th class="px-4 py-3 text-left">Nama</th>
                            <th class="px-4 py-3 text-left">Harga</th>
                            <th class="px-4 py-3 text-left">Stok</th>
                            <th class="px-4 py-3 text-left">Gambar</th>
                            <th class="px-4 py-3 text-left">Status</th>
                            <th class="px-4 py-3 text-left">Deskripsi</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @forelse($produks as $produk)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                                <td class="px-4 py-3 font-medium text-gray-900 dark:text-white">{{ $produk->nama }}</td>
                                <td class="px-4 py-3">{{ $produk->harga }}</td>
                                <td class="px-4 py-3">{{ $produk->stok }}</td>
                                <td class="px-4 py-3">
                                    @if($produk->gambar)
                                        <img src="{{ asset('storage/' . $produk->gambar) }}" alt="Gambar Produk" class="w-12 h-12 object-cover rounded-lg border border-gray-300 dark:border-gray-600">
                                    @else
                                        <span class="text-gray-400 italic">No Image</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-1 rounded-full text-xs font-semibold
                                        {{ $produk->status == 'aktif' ? 'bg-green-100 text-green-700 dark:bg-green-700 dark:text-white' : 'bg-gray-200 text-gray-700 dark:bg-gray-600 dark:text-gray-100' }}">
                                        {{ ucfirst($produk->status) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 max-w-xs truncate">{{ $produk->deskripsi }}</td>
                                <td class="px-4 py-3 flex justify-end space-x-2">
                                    <a href="{{ route('seller.show', $produk->id) }}"
                                       class="px-3 py-1.5 bg-emerald-500 hover:bg-emerald-600 text-white rounded-lg shadow text-xs font-semibold">
                                       View
                                    </a>
                                    <a href="{{ route('seller.edit', $produk->id) }}"
                                       class="px-3 py-1.5 bg-blue-500 hover:bg-blue-600 text-white rounded-lg shadow text-xs font-semibold">
                                       Edit
                                    </a>
                                    <form method="POST" action="{{ route('seller.destroy', $produk->id) }}" onsubmit="return confirm('Are you sure?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="px-3 py-1.5 bg-red-500 hover:bg-red-600 text-white rounded-lg shadow text-xs font-semibold">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-6 text-gray-500 dark:text-gray-400">Tidak ada produk yang ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

    </div>
</x-app-layout>
