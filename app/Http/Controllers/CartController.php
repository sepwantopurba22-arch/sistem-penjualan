<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\Order;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $products = collect();
        $total = 0;

        if (!empty($cart)) {
            $ids = array_keys($cart);
            $products = Product::whereIn('id', $ids)->get()->keyBy('id');
            foreach ($cart as $id => $item) {
                $p = $products->get($id);
                if ($p) {
                    $total += $p->selling_price * $item['qty'];
                }
            }
        }

        return view('customer.cart.index', compact('cart', 'products', 'total'));
    }

    public function add(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'qty' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($validated['product_id']);

        if ($validated['qty'] > $product->stock) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Stok tidak mencukupi. Stok tersedia: ' . $product->stock]);
            }
            return back()->withErrors(['qty' => 'Stok tidak mencukupi. Stok tersedia: ' . $product->stock]);
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {
            $newQty = $cart[$product->id]['qty'] + $validated['qty'];
            if ($newQty > $product->stock) {
                if ($request->ajax()) {
                    return response()->json(['success' => false, 'message' => 'Total melebihi stok. Sisa stok: ' . $product->stock]);
                }
                return back()->withErrors(['qty' => 'Total melebihi stok. Sisa stok: ' . $product->stock]);
            }
            $cart[$product->id]['qty'] = $newQty;
        } else {
            $cart[$product->id] = [
                'qty' => $validated['qty'],
            ];
        }

        session()->put('cart', $cart);

        $totalItems = array_sum(array_column($cart, 'qty'));

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $product->name . ' berhasil ditambahkan ke keranjang.',
                'total_items' => $totalItems,
            ]);
        }

        return redirect()->route('customer.cart.index')
            ->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'qty' => 'required|integer|min:0',
        ]);

        $cart = session()->get('cart', []);

        if ($validated['qty'] == 0) {
            unset($cart[$validated['product_id']]);
        } else {
            $product = Product::findOrFail($validated['product_id']);
            if ($validated['qty'] > $product->stock) {
                return back()->withErrors(['qty' => 'Stok tidak mencukupi. Stok tersedia: ' . $product->stock]);
            }
            $cart[$validated['product_id']]['qty'] = $validated['qty'];
        }

        session()->put('cart', $cart);

        return redirect()->route('customer.cart.index')
            ->with('success', 'Keranjang berhasil diperbarui.');
    }

    public function remove($id)
    {
        $cart = session()->get('cart', []);
        unset($cart[$id]);
        session()->put('cart', $cart);

        return redirect()->route('customer.cart.index')
            ->with('success', 'Produk dihapus dari keranjang.');
    }

    public function checkout(Request $request)
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('customer.products')
                ->withErrors(['error' => 'Keranjang belanja kosong.']);
        }

        $productIds = array_keys($cart);
        $products = Product::whereIn('id', $productIds)->get()->keyBy('id');

        $total = 0;
        $items = [];

        foreach ($cart as $id => $item) {
            $product = $products->get($id);
            if (!$product) {
                return back()->withErrors(['error' => 'Produk tidak ditemukan.']);
            }
            if ($item['qty'] > $product->stock) {
                return back()->withErrors(['qty' => 'Stok "' . $product->name . '" tidak mencukupi. Stok: ' . $product->stock]);
            }
            $subtotal = $product->selling_price * $item['qty'];
            $total += $subtotal;
            $items[] = [
                'product' => $product,
                'qty' => $item['qty'],
                'subtotal' => $subtotal,
            ];
        }

        $code = 'TRX-' . now()->format('Ymd') . '-' . strtoupper(substr(uniqid(), -6));

        $transaction = Transaction::create([
            'user_id' => auth()->id(),
            'code' => $code,
            'total' => $total,
            'status' => 'pending',
        ]);

        foreach ($items as $item) {
            Order::create([
                'user_id' => auth()->id(),
                'transaction_id' => $transaction->id,
                'product_id' => $item['product']->id,
                'product_name' => $item['product']->name,
                'qty' => $item['qty'],
                'price' => $item['product']->selling_price,
                'total' => $item['subtotal'],
                'status' => 'pending',
            ]);

            $item['product']->decrement('stock', $item['qty']);
        }

        session()->forget('cart');

        return redirect()->route('customer.transactions.show', $transaction)
            ->with('success', 'Pesanan berhasil dibuat!');
    }
}