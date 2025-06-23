<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        $orders = $user ? $user->orders()->latest()->paginate(10) : collect();
        
        return view('themes.indotoko.orders.index', compact('orders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('themes.indotoko.orders.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'address_id' => 'required|exists:addresses,id',
            'payment_method' => 'required|in:transfer,cod,ewallet',
            'notes' => 'nullable|string|max:500',
        ]);

        // Logika untuk menyimpan pesanan
        // Ini akan diimplementasikan sesuai dengan model yang ada
        
        return redirect()->route('orders.index')->with('success', 'Pesanan berhasil dibuat!');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $user = Auth::user();
        $order = $user ? $user->orders()->findOrFail($id) : null;
        
        return view('themes.indotoko.orders.show', compact('order'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $user = Auth::user();
        $order = $user ? $user->orders()->findOrFail($id) : null;
        
        return view('themes.indotoko.orders.edit', compact('order'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled',
        ]);

        $user = Auth::user();
        $order = $user ? $user->orders()->findOrFail($id) : null;
        
        if ($order) {
            $order->update(['status' => $request->status]);
            return redirect()->route('orders.show', $order->id)->with('success', 'Status pesanan berhasil diperbarui!');
        }

        return redirect()->route('orders.index')->with('error', 'Pesanan tidak ditemukan!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $user = Auth::user();
        $order = $user ? $user->orders()->findOrFail($id) : null;
        
        if ($order && $order->status === 'pending') {
            $order->delete();
            return redirect()->route('orders.index')->with('success', 'Pesanan berhasil dibatalkan!');
        }

        return redirect()->route('orders.index')->with('error', 'Pesanan tidak dapat dibatalkan!');
    }

    /**
     * Show the success page after order creation.
     */
    public function success(Request $request)
    {
        $orderNumber = $request->get('orderNumber', 'ORD123456');
        return view('orders.success', compact('orderNumber'));
    }

    /**
     * Show the checkout page for orders.
     */
    public function checkout()
    {
        return view('orders.checkout');
    }
} 