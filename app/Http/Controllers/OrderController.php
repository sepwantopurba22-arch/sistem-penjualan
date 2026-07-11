<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $products = Product::where('stock', '>', 0)->latest()->get();
        return view('orders.index', compact('products'));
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

        $order = Order::create([
            'user_id' => auth()->id(),
            'product_id' => $product->id,
            'qty' => $validated['qty'],
            'price' => $product->selling_price,
            'total' => $product->selling_price * $validated['qty'],
            'status' => 'confirmed',
        ]);

        $product->decrement('stock', $validated['qty']);

        return redirect()->route('admin.orders.history')
            ->with('success', 'Pesanan berhasil dibuat!');
    }

    public function history()
    {
        $orders = Order::with(['product', 'payment'])
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('orders.history', compact('orders'));
    }

    public function manage()
    {
        $orders = Order::with(['product', 'user'])
            ->latest()
            ->get();

        return view('orders.manage', compact('orders'));
    }

    public function confirm(Order $order)
    {
        if ($order->status !== 'pending') {
            return back()->withErrors(['error' => 'Hanya pesanan dengan status menunggu yang dapat dikonfirmasi.']);
        }

        $order->update(['status' => 'confirmed']);

        return back()->with('success', 'Pesanan berhasil dikonfirmasi.');
    }

    public function cancel(Request $request, Order $order)
    {
        if ($order->status !== 'pending') {
            return back()->withErrors(['error' => 'Pesanan tidak dapat dibatalkan.']);
        }

        $validated = $request->validate([
            'notes' => 'required|string|max:500',
        ]);

        $order->product()->increment('stock', $order->qty);
        $order->update([
            'status' => 'cancelled',
            'notes' => $validated['notes'],
        ]);

        return back()->with('success', 'Pesanan berhasil dibatalkan.');
    }

    public function payment(Order $order)
    {
        if ($order->status !== 'confirmed') {
            return back()->withErrors(['error' => 'Hanya pesanan yang sudah dikonfirmasi yang dapat dibayar.']);
        }

        if ($order->payment && $order->payment->status === 'verified') {
            return back()->withErrors(['error' => 'Pesanan ini sudah dibayar.']);
        }

        $order->load('product');

        return view('orders.payment-qris', compact('order'));
    }

    public function processQris(Request $request, Order $order)
    {
        if ($order->status !== 'confirmed') {
            return back()->withErrors(['error' => 'Hanya pesanan yang sudah dikonfirmasi yang dapat dibayar.']);
        }

        if ($order->payment && $order->payment->status === 'verified') {
            return back()->withErrors(['error' => 'Pesanan ini sudah dibayar.']);
        }

        $validated = $request->validate([
            'notes' => 'nullable|string|max:500',
        ]);

        $payment = Payment::create([
            'order_id' => $order->id,
            'amount' => $order->total,
            'payment_method' => 'qris',
            'status' => 'verified',
            'notes' => $validated['notes'] ?? null,
            'verified_at' => now(),
            'verified_by' => auth()->id(),
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('admin.payments.receipt', $payment)
            ->with('success', 'Pembayaran QRIS berhasil dikonfirmasi.');
    }
}
