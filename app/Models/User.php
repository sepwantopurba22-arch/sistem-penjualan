<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Traits\ActivityLogger;
use App\Traits\CreatedByTrait;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable, CreatedByTrait, ActivityLogger;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'username',
        'user_code',
        'email',
        'password',
        'role',
        'photo',
        'store_name',
        'created_by',
        'updated_by',
    ];

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isAdminPenjualan(): bool
    {
        return $this->role === 'admin_penjualan';
    }

    public function isAdminProduk(): bool
    {
        return $this->role === 'admin_produk';
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isCustomer(): bool
    {
        return $this->role === 'customer';
    }

    public function isAnyAdmin(): bool
    {
        return in_array($this->role, ['admin', 'admin_penjualan', 'admin_produk']);
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
