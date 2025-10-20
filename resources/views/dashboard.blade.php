<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-blue-950 via-indigo-900 to-blue-800 dark:from-gray-950 dark:via-gray-900 dark:to-gray-800 p-10 text-gray-100">

        <!-- Main Header -->
        <div class="text-center mb-12 animate-fade-in">
            <h1 class="text-5xl font-extrabold mb-3">
                <span class="bg-clip-text text-transparent bg-gradient-to-r from-cyan-400 via-indigo-400 to-blue-500 drop-shadow-lg">
                    {{ __('Hello') }}, {{ $user->name ?? __('User') }}
                </span>
                @if($user->role === 'seller') <span class="text-3xl">👨‍💼</span> @endif
            </h1>
            <p class="text-gray-300 text-sm tracking-wide uppercase">
                Welcome to your futuristic dashboard
            </p>
        </div>

        @if($user->role === 'seller')
        <!-- Seller Dashboard Header -->
        <div class="rounded-3xl border border-indigo-400/30 bg-white/10 backdrop-blur-md shadow-[0_0_25px_-5px_rgba(99,102,241,0.5)] p-8 mb-12 hover:shadow-[0_0_35px_-5px_rgba(99,102,241,0.7)] transition">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-3">
                <div>
                    <h2 class="text-2xl font-bold text-cyan-300">📦 Produk Kamu</h2>
                    <p class="text-sm text-indigo-200">Kelola produk yang tersedia di toko kamu</p>
                </div>
            </div>
        </div>
        @else
        <!-- User Dashboard Header -->
        <div class="rounded-3xl border border-indigo-400/30 bg-white/10 backdrop-blur-md shadow-[0_0_25px_-5px_rgba(99,102,241,0.5)] p-8 mb-12 text-center hover:shadow-[0_0_35px_-5px_rgba(99,102,241,0.7)] transition">
            <h2 class="text-3xl font-bold text-cyan-300">🛍️ Jelajahi Produk</h2>
            <p class="text-sm text-indigo-200">Pesan barang favoritmu dengan tampilan futuristik!</p>
        </div>
        @endif

        @if($user->role !== 'seller')
        <!-- Waiting Orders Table -->
        <div class="rounded-3xl border border-indigo-400/30 bg-white/10 backdrop-blur-md shadow-[0_0_25px_-5px_rgba(99,102,241,0.5)] p-8 mb-12">
            <h2 class="text-2xl font-bold text-cyan-300 mb-5 flex items-center gap-2">
                ⏳ Waiting Orders
            </h2>
            @if($waitingOrders->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm text-gray-100 border-collapse">
                        <thead class="bg-indigo-800/60">
                            <tr>
                                <th class="px-4 py-3 text-left font-semibold uppercase text-cyan-300">Product</th>
                                <th class="px-4 py-3 text-left font-semibold uppercase text-cyan-300">Qty</th>
                                <th class="px-4 py-3 text-left font-semibold uppercase text-cyan-300">Total</th>
                                <th class="px-4 py-3 text-left font-semibold uppercase text-cyan-300">Status</th>
                                <th class="px-4 py-3 text-left font-semibold uppercase text-cyan-300">Date</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-indigo-400/20">
                            @foreach($waitingOrders as $order)
                            <tr class="hover:bg-indigo-700/30 transition duration-200">
                                <td class="px-4 py-3">{{ $order->product->nama }}</td>
                                <td class="px-4 py-3">{{ $order->quantity }}</td>
                                <td class="px-4 py-3">Rp{{ number_format($order->total_price, 0, ',', '.') }}</td>
                                <td class="px-4 py-3">
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full
                                        @if($order->status == 'pending')
                                            bg-yellow-400/30 text-yellow-200
                                        @elseif($order->status == 'accepted')
                                            bg-green-400/30 text-green-200
                                        @else
                                            bg-red-400/30 text-red-200
                                        @endif">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">{{ $order->created_at->format('d M Y') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-indigo-200 italic">Belum ada pesanan menunggu.</p>
            @endif
        </div>
        @endif

        <!-- Product Cards -->
        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-10 max-w-7xl mx-auto">
            @forelse($produks as $produk)
                <div class="group relative rounded-3xl overflow-hidden bg-white/10 backdrop-blur-md border border-indigo-400/30 shadow-[0_0_25px_-5px_rgba(99,102,241,0.5)] hover:shadow-[0_0_40px_-5px_rgba(99,102,241,0.8)] transition transform hover:-translate-y-1 flex flex-col">

                    <!-- Product Image -->
                    <div class="relative h-56 w-full overflow-hidden">
                        @if($produk->gambar)
                            <img src="{{ asset('storage/' . $produk->gambar) }}" alt="{{ $produk->nama }}"
                                class="object-cover w-full h-full transform group-hover:scale-110 transition duration-500 ease-out">
                        @else
                            <div class="flex items-center justify-center h-full bg-indigo-900/40">
                                <span class="text-indigo-300 italic">No Image</span>
                            </div>
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-t from-indigo-950/70 to-transparent opacity-70 group-hover:opacity-100 transition"></div>
                    </div>

                    <!-- Product Info -->
                    <div class="p-6 flex-1 flex flex-col justify-between">
                        <div>
                            <h3 class="text-xl font-bold text-cyan-300 mb-1">{{ $produk->nama }}</h3>
                            <p class="text-indigo-200 font-semibold mb-2">
                                Rp{{ number_format($produk->harga, 0, ',', '.') }}
                            </p>
                            <p class="text-sm text-indigo-100/80 mb-3 line-clamp-3">{{ $produk->deskripsi }}</p>
                            <p class="text-xs text-indigo-200/70">
                                Stok: <span class="font-medium">{{ $produk->stok }}</span>
                            </p>
                            <span class="inline-block mt-3 px-3 py-1 text-xs rounded-full font-semibold
                                @if($produk->status == 'aktif')
                                    bg-green-400/20 text-green-200
                                @else
                                    bg-gray-400/20 text-gray-200
                                @endif">
                                {{ ucfirst($produk->status) }}
                            </span>
                        </div>

                        @if($user->role !== 'seller')
                        <!-- Order Form -->
                        <div class="mt-5">
                            <form action="{{ route('orders.store') }}" method="POST" class="flex gap-2">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $produk->id }}">
                                <input type="number" name="quantity" min="1" max="{{ $produk->stok }}" value="1"
                                    class="flex-1 px-3 py-2 bg-indigo-900/40 border border-indigo-500/40 rounded-lg text-white placeholder-gray-300 focus:ring-2 focus:ring-cyan-400 focus:outline-none">
                                <button type="submit"
                                    class="bg-gradient-to-r from-cyan-400 to-blue-500 hover:from-cyan-300 hover:to-blue-400 text-white font-bold py-2 px-4 rounded-lg shadow-md transition">
                                    Order
                                </button>
                            </form>
                        </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-16 text-indigo-200 italic">
                    Tidak ada produk yang tersedia saat ini.
                </div>
            @endforelse
        </section>
    </div>
</x-app-layout>
