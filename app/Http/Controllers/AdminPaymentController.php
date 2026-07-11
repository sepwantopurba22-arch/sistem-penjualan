<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminPaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with(['transaction.orders.product', 'transaction.user', 'order.product', 'order.user'])
            ->latest()
            ->get();

        return view('admin.payments.index', compact('payments'));
    }

    public function verify(Payment $payment)
    {
        if ($payment->status !== 'pending') {
            return back()->withErrors(['error' => 'Pembayaran sudah diverifikasi atau ditolak sebelumnya.']);
        }

        $payment->update([
            'status' => 'verified',
            'verified_at' => now(),
            'verified_by' => auth()->id(),
        ]);

        return back()->with('success', 'Pembayaran berhasil diverifikasi.');
    }

    public function reject(Request $request, Payment $payment)
    {
        if ($payment->status !== 'pending') {
            return back()->withErrors(['error' => 'Pembayaran sudah diverifikasi atau ditolak sebelumnya.']);
        }

        $validated = $request->validate([
            'notes' => 'required|string|max:500',
        ]);

        $payment->update([
            'status' => 'rejected',
            'notes' => $validated['notes'],
            'verified_at' => now(),
            'verified_by' => auth()->id(),
        ]);

        return back()->with('success', 'Pembayaran ditolak.');
    }

    public function receipt(Payment $payment)
    {
        if ($payment->status !== 'verified') {
            return back()->withErrors(['error' => 'Kwitansi hanya tersedia untuk pembayaran yang sudah diverifikasi.']);
        }

        $payment->load(['transaction.orders.product', 'transaction.user', 'order.product', 'order.user', 'verifier']);

        return view('payments.receipt', compact('payment'));
    }
}