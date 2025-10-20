<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        Log::info('ProdukController index: User details', ['user_id' => $user->id, 'role' => $user->role, 'name' => $user->name]);

        if ($user->role === 'seller') {
            $produks = Product::where('user_id', $user->id)->get();
            Log::info('ProdukController: Seller products', ['user_id' => $user->id, 'count' => $produks->count(), 'products' => $produks->toArray()]);
        } else {
            // For regular users, show all available products
            $produks = Product::where('status', 'aktif')->get();
            Log::info('ProdukController: Available products for user', ['status_filter' => 'aktif', 'count' => $produks->count(), 'products' => $produks->toArray()]);
        }
        $produks = Product::all();
        $waitingOrders = Order::where('user_id', $user->id)->where('status', 'pending')->with('product')->get();
        return view('dashboard', compact('produks', 'user', 'waitingOrders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
