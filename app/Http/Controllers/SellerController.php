<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\Product;
use App\Models\Order;

class SellerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        Log::info('SellerController index: User', ['user' => $user]);

        $produks = Product::where('user_id', $user->id)->get();
        Log::info('SellerController: Products count', ['count' => $produks->count()]);

        return view('seller.index', compact('user', 'produks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('seller.produk.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif',
            'status' => 'required|string',
            'deskripsi' => 'required|string',
        ]);

        $data = $request->all();
        $data['user_id'] = Auth::id();

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('products', 'public');
        }

        Product::create($data);

        return redirect()->route('seller.index')->with('success', 'Product created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $produk = Product::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        return view('seller.produk.show', compact('produk'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $produk = Product::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        return view('seller.produk.edit', compact('produk'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $produk = Product::where('id', $id)->where('user_id', Auth::id())->firstOrFail();

        $request->validate([
            'nama' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|string',
            'deskripsi' => 'required|string',
        ]);

        $data = $request->all();

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('products', 'public');
        }

        $produk->update($data);

        return redirect()->route('seller.index')->with('success', 'Product updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $produk = Product::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        $produk->delete();

        return redirect()->route('seller.index')->with('success', 'Product deleted successfully.');
    }

    /**
     * Accept an order.
     */
    public function acceptOrder($id)
    {
        $order = Order::whereHas('product', function ($query) {
            $query->where('user_id', Auth::id());
        })->findOrFail($id);

        $order->update(['status' => 'accepted']);

        return redirect()->back()->with('success', 'Order accepted successfully.');
    }

    /**
     * Decline an order.
     */
    public function declineOrder($id)
    {
        $order = Order::whereHas('product', function ($query) {
            $query->where('user_id', Auth::id());
        })->findOrFail($id);

        $order->update(['status' => 'declined']);

        return redirect()->back()->with('success', 'Order declined successfully.');
    }

    /**
     * Show orders for the seller.
     */
    public function orders()
    {
        $orders = Order::whereHas('product', function ($query) {
            $query->where('user_id', Auth::id());
        })->with(['product', 'user'])->get();

        return view('seller.orders', compact('orders'));
    }
}
