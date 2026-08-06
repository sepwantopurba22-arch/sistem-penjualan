<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Order;
use Illuminate\Http\Request;

class AdminTransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaction::with('user', 'orders.product', 'payment');

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('payment_method')) {
            $query->whereHas('payment', function ($q) use ($request) {
                $q->where('payment_method', $request->payment_method);
            });
        }

        $transactions = $query->latest()->get();

        $summary = [
            'total'         => $transactions->count(),
            'total_amount'  => $transactions->where('status', '!=', 'cancelled')->sum('total'),
            'pending'       => $transactions->where('status', 'pending')->count(),
            'confirmed'     => $transactions->where('status', 'confirmed')->count(),
            'cancelled'     => $transactions->where('status', 'cancelled')->count(),
            'paid'          => $transactions->where('status', 'confirmed')->filter(fn($t) => $t->payment && $t->payment->status === 'verified')->count(),
            'unpaid'        => $transactions->where('status', 'confirmed')->filter(fn($t) => !$t->payment || $t->payment->status !== 'verified')->count(),
            'total_paid'    => $transactions->filter(fn($t) => $t->payment && $t->payment->status === 'verified')->sum('total'),
            'total_unpaid'  => $transactions->where('status', 'confirmed')->filter(fn($t) => !$t->payment || $t->payment->status !== 'verified')->sum('total'),
        ];

        return view('admin.transactions.index', compact('transactions', 'summary'));
    }

    public function show(Transaction $transaction)
    {
        $transaction->load('user', 'orders.product', 'payment.verifier', 'orders.product.distributor');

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