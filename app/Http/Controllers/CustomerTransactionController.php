<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Payment;
use App\Models\BankAccount;
use Illuminate\Http\Request;

class CustomerTransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with('orders.product', 'payment')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('customer.transactions.index', compact('transactions'));
    }

    public function show(Transaction $transaction)
    {
        if ($transaction->user_id !== auth()->id()) {
            abort(403);
        }

        $transaction->load('orders.product', 'payment');

        return view('customer.transactions.show', compact('transaction'));
    }

    public function pay(Transaction $transaction)
    {
        if ($transaction->user_id !== auth()->id()) {
            abort(403);
        }

        if ($transaction->status !== 'confirmed') {
            return back()->withErrors(['error' => 'Pesanan belum dikonfirmasi admin.']);
        }

        if ($transaction->payment && in_array($transaction->payment->status, ['pending', 'verified'])) {
            return back()->withErrors(['error' => 'Pembayaran sudah pernah diajukan.']);
        }

        $bankAccounts = BankAccount::active()->get();
        return view('customer.transactions.pay', compact('transaction', 'bankAccounts'));
    }

    public function storePayment(Request $request)
    {
        $validated = $request->validate([
            'transaction_id' => 'required|exists:transactions,id',
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'required|in:transfer,cash',
        ]);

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

        $validated = $request->validate($rules);

        $transaction = Transaction::findOrFail($validated['transaction_id']);

        if ($transaction->user_id !== auth()->id()) {
            abort(403);
        }

        if ($transaction->status !== 'confirmed') {
            return back()->withErrors(['error' => 'Pesanan belum dikonfirmasi.']);
        }

        if ($transaction->payment && in_array($transaction->payment->status, ['pending', 'verified'])) {
            return back()->withErrors(['error' => 'Pembayaran sudah pernah diajukan.']);
        }

        $data = [
            'transaction_id' => $transaction->id,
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

        return redirect()->route('customer.transactions.index')
            ->with('success', 'Bukti pembayaran berhasil dikirim, menunggu verifikasi admin.');
    }

    public function receipt(Transaction $transaction)
    {
        if ($transaction->user_id !== auth()->id()) {
            abort(403);
        }

        $payment = $transaction->payment;

        if (!$payment || $payment->status !== 'verified') {
            return back()->withErrors(['error' => 'Kwitansi hanya tersedia untuk pembayaran yang sudah diverifikasi.']);
        }

        $payment->load(['transaction.orders.product', 'transaction.user', 'verifier']);

        return view('payments.receipt', compact('payment'));
    }
}