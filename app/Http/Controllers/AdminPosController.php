<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminPosController extends Controller
{
    public function create()
    {
        $products = Product::where('stock', '>', 0)->orderBy('name')->get();
        return view('admin.pos.create', compact('products'));
    }

    public function scanBarcode(Request $request)
    {
        $request->validate(['barcode' => 'required|string']);

        $product = Product::where('barcode', $request->barcode)->first();

        if (!$product) {
            return response()->json([
                'found' => false,
                'message' => 'Produk dengan barcode "' . $request->barcode . '" tidak ditemukan',
            ]);
        }

        if ($product->stock <= 0) {
            return response()->json([
                'found' => false,
                'message' => 'Stok ' . $product->name . ' habis',
            ]);
        }

        return response()->json([
            'found' => true,
            'product' => [
                'id' => $product->id,
                'barcode' => $product->barcode,
                'name' => $product->name,
                'price' => (int) $product->selling_price,
                'stock' => $product->stock,
                'unit' => $product->unit,
            ],
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.qty' => 'required|integer|min:1',
            'metode_pembayaran' => 'required|in:edc,tunai',
            'total_bayar' => 'required|numeric|min:0',
            'jenis_kartu' => 'required_if:metode_pembayaran,edc',
            'nomor_kartu' => 'required_if:metode_pembayaran,edc',
            'nama_pemilik_kartu' => 'required_if:metode_pembayaran,edc',
            'bank_edc' => 'required_if:metode_pembayaran,edc',
        ]);

        DB::beginTransaction();
        try {
            $totalHarga = 0;
            $orderItems = [];

            foreach ($request->items as $item) {
                $product = Product::findOrFail($item['product_id']);

                if ($product->stock < $item['qty']) {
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
                ];
            }

            $totalBayar = $request->total_bayar;
            $kembalian = $totalBayar - $totalHarga;

            if ($kembalian < 0) {
                return back()->with('error', 'Total bayar kurang dari total belanja');
            }

            $kodeTransaksi = 'POS-' . now()->format('Ymd') . '-' . strtoupper(substr(uniqid(), -6));

            $transaction = Transaction::create([
                'user_id' => auth()->id(),
                'code' => $kodeTransaksi,
                'total' => $totalHarga,
                'status' => 'confirmed',
                'notes' => 'Pembayaran via POS ' . strtoupper($request->metode_pembayaran),
            ]);

            foreach ($orderItems as $detail) {
                Order::create([
                    'transaction_id' => $transaction->id,
                    'user_id' => auth()->id(),
                    'product_id' => $detail['product_id'],
                    'qty' => $detail['qty'],
                    'price' => $detail['price'],
                    'total' => $detail['subtotal'],
                    'status' => 'confirmed',
                ]);

                Product::where('id', $detail['product_id'])->decrement('stock', $detail['qty']);
            }

            $paymentData = [
                'transaction_id' => $transaction->id,
                'amount' => $totalBayar,
                'payment_method' => $request->metode_pembayaran == 'edc' ? 'edc' : 'cash',
                'status' => 'verified',
                'verified_at' => now(),
                'verified_by' => auth()->id(),
            ];

            if ($request->metode_pembayaran == 'edc') {
                $merchantId = 'EDC-' . strtoupper(substr($request->bank_edc, 0, 3)) . '-' . rand(100000, 999999);
                $approvalCode = strtoupper(substr(md5(uniqid()), 0, 8));

                $paymentData = array_merge($paymentData, [
                    'jenis_kartu' => $request->jenis_kartu,
                    'nomor_kartu' => '**** **** **** ' . substr($request->nomor_kartu, -4),
                    'nama_pemilik_kartu' => strtoupper($request->nama_pemilik_kartu),
                    'bank_edc' => $request->bank_edc,
                    'merchant_id' => $merchantId,
                    'approval_code' => $approvalCode,
                ]);
            }

            Payment::create($paymentData);

            DB::commit();

            return redirect()->route('admin.pos.show', $transaction->id)
                ->with('success', 'Transaksi POS berhasil!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }

    public function show(Transaction $transaction)
    {
        $transaction->load('orders.product', 'payment', 'user');
        return view('admin.pos.show', compact('transaction'));
    }

    public function receipt(Transaction $transaction)
    {
        $transaction->load('orders.product', 'payment', 'user');
        return view('admin.pos.receipt', compact('transaction'));
    }
}
