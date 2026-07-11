<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Order;
use Illuminate\Http\Request;

class AdminTransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with('user', 'orders.product', 'payment')
            ->latest()
            ->get();

        return view('admin.transactions.index', compact('transactions'));
    }

    public function show(Transaction $transaction)
    {
        $transaction->load('user', 'orders.product', 'payment.verifier');

        return view('admin.transactions.show', compact('transaction'));
    }

    public function confirm(Transaction $transaction)
    {
        if ($transaction->status !== 'pending') {
            return back()->withErrors(['error' => 'Transaksi sudah diproses sebelumnya.']);
        }

        $transaction->update(['status' => 'confirmed']);
        $transaction->orders()->update(['status' => 'confirmed']);

        return back()->with('success', 'Pesanan berhasil dikonfirmasi.');
    }

    public function cancel(Request $request, Transaction $transaction)
    {
        if ($transaction->status !== 'pending') {
            return back()->withErrors(['error' => 'Transaksi sudah diproses sebelumnya.']);
        }

        $validated = $request->validate([
            'notes' => 'required|string|max:500',
        ]);

        foreach ($transaction->orders as $order) {
            $order->product()->increment('stock', $order->qty);
        }

        $transaction->update([
            'status' => 'cancelled',
            'notes' => $validated['notes'],
        ]);
        $transaction->orders()->update([
            'status' => 'cancelled',
            'notes' => $validated['notes'],
        ]);

        return back()->with('success', 'Pesanan berhasil dibatalkan.');
    }
}