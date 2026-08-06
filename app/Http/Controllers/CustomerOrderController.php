<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;


class CustomerOrderController extends Controller
{
    public function products()
    {
        $products = Product::where('stock', '>', 0)->latest()->get();
        return view('customer.products', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'qty' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($validated['product_id']);

        if ($validated['qty'] > $product->stock) {
            return back()->withErrors(['qty' => 'Stok tidak mencukupi. Stok tersedia: ' . $product->stock]);
        }

        Order::create([
            'user_id' => auth()->id(),
            'product_id' => $product->id,
            'product_name' => $product->name,
            'distributor_id' => $product->distributor_id,
            'qty' => $validated['qty'],
            'price' => $product->selling_price,
            'total' => $product->selling_price * $validated['qty'],
            'status' => 'pending',
        ]);

        $product->decrement('stock', $validated['qty']);

        return redirect()->route('customer.orders')
            ->with('success', 'Pesanan berhasil dibuat!');
    }

    public function orders()
    {
        $orders = Order::with('product', 'payment')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('customer.orders', compact('orders'));
    }

    public function cancel(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        if ($order->status !== 'pending') {
            return back()->withErrors(['error' => 'Pesanan tidak dapat dibatalkan.']);
        }

        $order->product()->increment('stock', $order->qty);
        $order->update(['status' => 'cancelled']);

        return redirect()->route('customer.orders')
            ->with('success', 'Pesanan berhasil dibatalkan.');
    }
}
