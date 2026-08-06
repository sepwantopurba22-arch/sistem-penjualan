<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $products = Product::where('stock', '>', 0)->orderBy('name')->get();
        return view('orders.index', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.qty' => 'required|integer|min:1',
        ]);

        DB::beginTransaction();
        try {
            $totalHarga = 0;
            $orderItems = [];

            foreach ($validated['items'] as $item) {
                $product = Product::findOrFail($item['product_id']);

                if ($item['qty'] > $product->stock) {
                    DB::rollBack();
                    return back()->with('error', "Stok {$product->name} tidak mencukupi. Sisa: {$product->stock}");
                }

                $subtotal = $product->selling_price * $item['qty'];
                $totalHarga += $subtotal;

                $orderItems[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'price' => $product->selling_price,
                    'qty' => $item['qty'],
                    'subtotal' => $subtotal,
                    'distributor_id' => $product->distributor_id,
                ];
            }

            $kodeTransaksi = 'ORD-' . now()->format('Ymd') . '-' . strtoupper(substr(uniqid(), -6));

            $transaction = Transaction::create([
                'user_id' => auth()->id(),
                'code' => $kodeTransaksi,
                'total' => $totalHarga,
                'status' => 'pending',
                'notes' => 'Pesanan Manual',
            ]);

            foreach ($orderItems as $detail) {
                Order::create([
                    'transaction_id' => $transaction->id,
                    'user_id' => auth()->id(),
                    'product_id' => $detail['product_id'],
                    'product_name' => $detail['product_name'],
                    'qty' => $detail['qty'],
                    'price' => $detail['price'],
                    'total' => $detail['subtotal'],
                    'status' => 'pending',
                ]);

                Product::where('id', $detail['product_id'])->decrement('stock', $detail['qty']);
            }

            DB::commit();

            return redirect()->route('admin.transactions.show', $transaction->id)
                ->with('success', 'Pesanan manual berhasil dibuat!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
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

        return view('orders.payment', compact('order'));
    }

    public function processPayment(Request $request, Order $order)
    {
        if ($order->status !== 'confirmed') {
            return back()->withErrors(['error' => 'Hanya pesanan yang sudah dikonfirmasi yang dapat dibayar.']);
        }

        if ($order->payment && $order->payment->status === 'verified') {
            return back()->withErrors(['error' => 'Pesanan ini sudah dibayar.']);
        }

        $validated = $request->validate([
            'payment_method' => 'required|in:qris,cash',
        ]);

        $paymentData = [
            'order_id' => $order->id,
            'amount' => $order->total,
            'payment_method' => $validated['payment_method'],
            'status' => 'verified',
            'verified_at' => now(),
            'verified_by' => auth()->id(),
            'created_by' => auth()->id(),
        ];

        $payment = Payment::create($paymentData);

        $methodLabel = $validated['payment_method'] === 'qris' ? 'QRIS' : 'Tunai';

        return redirect()->route('admin.payments.receipt', $payment)
            ->with('success', "Pembayaran {$methodLabel} berhasil dikonfirmasi.");
    }
}
