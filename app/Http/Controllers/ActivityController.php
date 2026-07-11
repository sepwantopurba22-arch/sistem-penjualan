<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    public function index(Request $request)
    {
        $query = Activity::with('user')->latest();

        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        if ($request->filled('model')) {
            $query->where('model', $request->model);
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        $activities = $query->paginate(50);

        $models = [
            'App\Models\Product' => 'Produk',
            'App\Models\Distributor' => 'Distributor',
            'App\Models\Supplier' => 'Warung',
            'App\Models\Member' => 'Anggota',
            'App\Models\User' => 'Pengguna',
            'App\Models\Order' => 'Pesanan',
            'App\Models\Payment' => 'Pembayaran',
            'App\Models\Transaction' => 'Transaksi',
            'App\Models\StockIn' => 'Stok Masuk',
            'App\Models\SupplierSale' => 'Penjualan Warung',
            'App\Models\MemberSale' => 'Penjualan Anggota',
            'App\Models\BankAccount' => 'Rekening Bank',
        ];

        $users = \App\Models\User::whereIn('role', ['admin', 'admin_penjualan', 'admin_produk'])->get();

        return view('admin.activities.index', compact('activities', 'models', 'users'));
    }
}
