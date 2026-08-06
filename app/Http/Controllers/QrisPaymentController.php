<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Transaction;
use App\Services\QrisService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QrisPaymentController extends Controller
{
    public function show(Transaction $transaction)
    {
        $transaction->load('orders.product', 'payment', 'user');

        $payment = $transaction->payment;

        if (!$payment || $payment->payment_method !== 'qris') {
            return redirect()->route('admin.pos.show', $transaction->id)
                ->with('error', 'Transaksi ini bukan pembayaran QRIS');
        }

        $qris = new QrisService();
        $payload = $qris->generatePayload($transaction->code, $transaction->total);

        if ($payment->paid_at) {
            return view('admin.pos.qris-paid', compact('transaction', 'payment'));
        }

        return view('admin.pos.qris', compact('transaction', 'payment', 'payload'));
    }

    public function checkStatus(Transaction $transaction)
    {
        $payment = $transaction->payment;

        if (!$payment) {
            return response()->json(['status' => 'not_found']);
        }

        if ($payment->paid_at) {
            return response()->json([
                'status' => 'paid',
                'paid_at' => $payment->paid_at->format('d/m/Y H:i:s'),
            ]);
        }

        if ($payment->qris_expires_at && $payment->qris_expires_at->isPast()) {
            return response()->json(['status' => 'expired']);
        }

        return response()->json(['status' => 'waiting']);
    }

    public function simulatePaid(Transaction $transaction)
    {
        DB::beginTransaction();
        try {
            $payment = $transaction->payment;

            if (!$payment) {
                DB::rollBack();
                return back()->with('error', 'Pembayaran tidak ditemukan');
            }

            if ($payment->paid_at) {
                DB::rollBack();
                return back()->with('error', 'Pembayaran sudah dikonfirmasi');
            }

            $payment->update([
                'status' => 'verified',
                'paid_at' => now(),
                'verified_at' => now(),
                'verified_by' => auth()->id(),
            ]);

            $transaction->update(['status' => 'confirmed']);

            $transaction->orders->each(function ($order) {
                $order->update(['status' => 'confirmed']);
            });

            DB::commit();

            return response()->json([
                'status' => 'paid',
                'paid_at' => $payment->fresh()->paid_at->format('d/m/Y H:i:s'),
                'redirect' => route('admin.pos.show', $transaction->id),
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
