<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    protected $fillable = [
        'user_id',
        'action',
        'model',
        'model_id',
        'label',
        'old_data',
        'new_data',
    ];

    protected function casts(): array
    {
        return [
            'old_data' => 'array',
            'new_data' => 'array',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeByAction($query, $action)
    {
        return $query->where('action', $action);
    }

    public function scopeByModel($query, $model)
    {
        return $query->where('model', $model);
    }

    public function actionBadge(): string
    {
        return match ($this->action) {
            'create' => 'bg-success',
            'update' => 'bg-warning text-dark',
            'delete' => 'bg-danger',
            default => 'bg-secondary',
        };
    }

    public function actionLabel(): string
    {
        return match ($this->action) {
            'create' => 'Tambah',
            'update' => 'Ubah',
            'delete' => 'Hapus',
            default => $this->action,
        };
    }

    public function modelLabel(): string
    {
        return match ($this->model) {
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
            default => class_basename($this->model),
        };
    }
}
