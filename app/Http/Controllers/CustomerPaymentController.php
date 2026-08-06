<?php

namespace App\Http\Controllers;

use App\Models\BankAccount;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CustomerPaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with('order.product', 'transaction.orders.product')
            ->where(function ($q) {
                $q->whereHas('order', function ($q2) {
                    $q2->where('user_id', auth()->id());
                })->orWhereHas('transaction', function ($q2) {
                    $q2->where('user_id', auth()->id());
                });
            })
            ->latest()
            ->get();

        $canPay = Order::where('user_id', auth()->id())
            ->where('status', 'confirmed')
            ->whereDoesntHave('payment', function ($q) {
                $q->whereIn('status', ['pending', 'verified']);
            })
            ->whereDoesntHave('transaction.payment', function ($q) {
                $q->whereIn('status', ['pending', 'verified']);
            })
            ->with('product')
            ->latest()
            ->get();

        return view('customer.payments.index', compact('payments', 'canPay'));
    }

    public function create(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        if ($order->status !== 'confirmed') {
            return redirect()->route('customer.payments.index')
                ->withErrors(['error' => 'Pesanan belum dikonfirmasi, belum bisa dibayar.']);
        }

        if ($order->payment && in_array($order->payment->status, ['pending', 'verified'])) {
            return redirect()->route('customer.payments.index')
                ->withErrors(['error' => 'Pembayaran untuk pesanan ini sudah ada.']);
        }

        $bankAccounts = BankAccount::active()->get();
        return view('customer.payments.create', compact('order', 'bankAccounts'));
    }

    public function store(Request $request)
    {
        $rules = [
            'order_id' => 'required|exists:orders,id',
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'required|in:transfer,cash',
        ];

        if ($request->payment_method === 'transfer') {
            $rules['proof'] = 'required|image|mimes:jpg,jpeg,png|max:2048';
            $rules['bank_account_id'] = 'required|exists:bank_accounts,id';
        } else {
            $rules['proof'] = 'nullable|image|mimes:jpg,jpeg,png|max:2048';
        }

        $validated = $request->validate($rules);

        $order = Order::findOrFail($validated['order_id']);

        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        if ($order->status !== 'confirmed') {
            return back()->withErrors(['error' => 'Pesanan belum dikonfirmasi.']);
        }

        if ($order->payment && in_array($order->payment->status, ['pending', 'verified'])) {
            return back()->withErrors(['error' => 'Pembayaran sudah pernah diajukan.']);
        }

        $data = [
            'order_id' => $order->id,
            'amount' => $validated['amount'],
            'payment_method' => $validated['payment_method'],
            'status' => 'pending',
        ];

        if ($request->payment_method === 'transfer') {
            $data['bank_account_id'] = $validated['bank_account_id'];
        }

        if ($request->hasFile('proof')) {
            $data['proof'] = $request->file('proof')->store('payments', 'public');
        }

        Payment::create($data);

        return redirect()->route('customer.payments.index')
            ->with('success', 'Bukti pembayaran berhasil dikirim, menunggu verifikasi admin.');
    }

    public function receipt(Payment $payment)
    {
        if ($payment->order->user_id !== auth()->id()) {
            abort(403);
        }

        if ($payment->status !== 'verified') {
            return back()->withErrors(['error' => 'Kwitansi hanya tersedia untuk pembayaran yang sudah diverifikasi.']);
        }

        $payment->load(['order.product', 'order.user', 'verifier']);

        return view('payments.receipt', compact('payment'));
    }
}