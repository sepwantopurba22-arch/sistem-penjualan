<?php

namespace App\Http\Controllers\Api;

use App\Models\BankAccount;
use App\Models\Payment;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CustomerPaymentController
{
    public function index(Request $request)
    {
        $user = $request->user();

        $payments = Payment::with(['transaction', 'order', 'bankAccount'])
            ->where(function ($query) use ($user) {
                $query->whereHas('transaction', fn ($q) => $q->where('user_id', $user->id))
                    ->orWhereHas('order', fn ($q) => $q->where('user_id', $user->id));
            })
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar pembayaran berhasil diambil.',
            'data' => $payments,
        ]);
    }

    public function bankAccounts()
    {
        return response()->json([
            'success' => true,
            'message' => 'Daftar rekening berhasil diambil.',
            'data' => BankAccount::active()->get(),
        ]);
    }

    public function store(Request $request)
    {
        $rules = [
            'transaction_id' => 'required|exists:transactions,id',
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'required|in:transfer,cash',
        ];

        if ($request->payment_method === 'transfer') {
            $rules['proof'] = 'required|image|mimes:jpg,jpeg,png|max:2048';
            $rules['bank_account_id'] = 'required|exists:bank_accounts,id';
        } else {
            $rules['proof'] = 'nullable|image|mimes:jpg,jpeg,png|max:2048';
        }

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $transaction = Transaction::find($request->transaction_id);

        if (!$transaction || $transaction->user_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Transaksi tidak ditemukan.',
            ], 403);
        }

        if ($transaction->status !== 'confirmed') {
            return response()->json([
                'success' => false,
                'message' => 'Pesanan belum dikonfirmasi admin.',
            ], 422);
        }

        $existing = $transaction->payment;
        if ($existing && in_array($existing->status, ['pending', 'verified'])) {
            return response()->json([
                'success' => false,
                'message' => 'Pembayaran sudah pernah diajukan.',
            ], 422);
        }

        $data = [
            'transaction_id' => $transaction->id,
            'amount' => $validator->validated()['amount'],
            'payment_method' => $validator->validated()['payment_method'],
            'status' => 'pending',
        ];

        if ($request->payment_method === 'transfer') {
            $data['bank_account_id'] = $validator->validated()['bank_account_id'];
        }

        if ($request->hasFile('proof')) {
            $data['proof'] = $request->file('proof')->store('payments', 'public');
        }

        $payment = Payment::create($data);
        $payment->load(['transaction', 'order', 'bankAccount']);

        return response()->json([
            'success' => true,
            'message' => 'Bukti pembayaran berhasil dikirim, menunggu verifikasi admin.',
            'data' => $payment,
        ], 201);
    }
}
