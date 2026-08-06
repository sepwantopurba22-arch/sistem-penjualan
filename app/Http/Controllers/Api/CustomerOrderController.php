<?php

namespace App\Http\Controllers\Api;

use App\Models\Order;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class CustomerOrderController
{
    public function index(Request $request)
    {
        $orders = Order::with(['product', 'payment'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar pesanan berhasil diambil.',
            'data' => $orders,
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|integer|exists:products,id',
            'items.*.qty' => 'required|integer|min:1',
            'notes' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $items = [];
        foreach ($validator->validated()['items'] as $item) {
            $items[$item['product_id']] = ($items[$item['product_id']] ?? 0) + $item['qty'];
        }

        $products = Product::whereIn('id', array_keys($items))->get()->keyBy('id');

        $total = 0;
        $lines = [];
        foreach ($items as $productId => $qty) {
            $product = $products->get($productId);
            if (!$product) {
                return response()->json([
                    'success' => false,
                    'message' => 'Produk tidak ditemukan.',
                ], 422);
            }
            if ($qty > $product->stock) {
                return response()->json([
                    'success' => false,
                    'message' => 'Stok "' . $product->name . '" tidak mencukupi. Stok tersedia: ' . $product->stock,
                ], 422);
            }
            $subtotal = $product->selling_price * $qty;
            $total += $subtotal;
            $lines[] = [
                'product' => $product,
                'qty' => $qty,
                'subtotal' => $subtotal,
            ];
        }

        try {
            $transaction = DB::transaction(function () use ($request, $lines, $total) {
                $code = 'TRX-' . now()->format('Ymd') . '-' . strtoupper(substr(uniqid(), -6));

                $transaction = Transaction::create([
                    'user_id' => $request->user()->id,
                    'code' => $code,
                    'total' => $total,
                    'status' => 'pending',
                ]);

                foreach ($lines as $line) {
                    Order::create([
                        'user_id' => $request->user()->id,
                        'transaction_id' => $transaction->id,
                        'product_id' => $line['product']->id,
                        'product_name' => $line['product']->name,
                        'qty' => $line['qty'],
                        'price' => $line['product']->selling_price,
                        'total' => $line['subtotal'],
                        'status' => 'pending',
                    ]);

                    $line['product']->decrement('stock', $line['qty']);
                }

                return $transaction;
            });

            $transaction->load(['orders.product', 'payment']);

            return response()->json([
                'success' => true,
                'message' => 'Pesanan berhasil dibuat.',
                'data' => $transaction,
            ], 201);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat pesanan. Silakan coba lagi.',
            ], 500);
        }
    }

    public function cancel(Request $request, Order $order)
    {
        if ($order->user_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Pesanan tidak ditemukan.',
            ], 403);
        }

        if ($order->status !== 'pending' || $order->transaction_id) {
            return response()->json([
                'success' => false,
                'message' => 'Pesanan tidak dapat dibatalkan.',
            ], 422);
        }

        try {
            DB::transaction(function () use ($order) {
                $order->product()->increment('stock', $order->qty);
                $order->update(['status' => 'cancelled']);
            });

            return response()->json([
                'success' => true,
                'message' => 'Pesanan berhasil dibatalkan.',
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal membatalkan pesanan.',
            ], 500);
        }
    }
}
