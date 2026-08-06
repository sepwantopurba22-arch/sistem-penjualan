<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Penjualan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        .navbar .nav-link {
            padding: 0.5rem 0.75rem;
            border-radius: 0.375rem;
            transition: background-color 0.15s ease;
        }
        .navbar .nav-link:hover {
            background-color: rgba(255,255,255,0.1);
        }
        .navbar .nav-link.active {
            background-color: rgba(255,255,255,0.15);
        }
        .navbar .dropdown-menu {
            border: none;
            box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.15);
            border-radius: 0.5rem;
            margin-top: 0.5rem;
        }
        .navbar .dropdown-item {
            border-radius: 0.375rem;
            padding: 0.5rem 1rem;
        }
        .navbar .dropdown-item:hover {
            background-color: #f0f4ff;
        }
        .navbar .dropdown-item i {
            width: 1.25rem;
            color: #6c757d;
        }
        .navbar .dropdown-header {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #adb5bd;
            padding: 0.5rem 1rem 0.25rem;
        }
        .nav-separator {
            width: 1px;
            height: 1.5rem;
            background-color: rgba(255,255,255,0.25);
            margin: auto 0.25rem;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">

        <a class="navbar-brand fw-semibold" href="{{ route('admin.dashboard') }}">
            <i class="bi bi-shop"></i> Sistem Penjualan
        </a>

        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav me-auto gap-1">

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                </li>

                @if (auth()->user() && (auth()->user()->isSuperAdmin() || auth()->user()->isAdminPenjualan()))
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.pos.*') ? 'active' : '' }}" href="{{ route('admin.pos.create') }}">
                        <i class="bi bi-cart"></i> POS Kasir
                    </a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{ request()->routeIs('admin.transactions.*') || request()->routeIs('admin.payments.*') || request()->routeIs('admin.orders.*') || request()->routeIs('admin.financial.*') ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-receipt"></i> Transaksi
                    </a>
                    <ul class="dropdown-menu">
                        <li><h6 class="dropdown-header">Pemesanan</h6></li>
                        <li><a class="dropdown-item {{ request()->routeIs('admin.transactions.*') ? 'active' : '' }}" href="{{ route('admin.transactions.index') }}">
                            <i class="bi bi-receipt-cutoff"></i> Laporan Transaksi
                        </a></li>
                        <li><a class="dropdown-item {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}" href="{{ route('admin.orders.index') }}">
                            <i class="bi bi-bag"></i> Pesanan Manual
                        </a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><h6 class="dropdown-header">Keuangan</h6></li>
                        <li><a class="dropdown-item {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}" href="{{ route('admin.payments.index') }}">
                            <i class="bi bi-credit-card"></i> Verifikasi Pembayaran
                        </a></li>
                        <li><a class="dropdown-item {{ request()->routeIs('admin.financial.*') ? 'active' : '' }}" href="{{ route('admin.financial.index') }}">
                            <i class="bi bi-file-earmark-bar-graph"></i> Laporan Keuangan
                        </a></li>
                    </ul>
                </li>
                @endif

                @if (auth()->user() && (auth()->user()->isSuperAdmin() || auth()->user()->isAdminProduk()))
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{ request()->routeIs('admin.products.*') || request()->routeIs('admin.distributors.*') || request()->routeIs('admin.suppliers.*') || request()->routeIs('admin.members.*') ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-box-seam"></i> Produk
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item {{ request()->routeIs('admin.products.index') ? 'active' : '' }}" href="{{ route('admin.products.index') }}">
                            <i class="bi bi-box"></i> Data Produk
                        </a></li>
                        <li><a class="dropdown-item {{ request()->routeIs('admin.products.report') ? 'active' : '' }}" href="{{ route('admin.products.report') }}">
                            <i class="bi bi-file-text"></i> Laporan Produk
                        </a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><h6 class="dropdown-header">Relasi</h6></li>
                        <li><a class="dropdown-item {{ request()->routeIs('admin.distributors.*') ? 'active' : '' }}" href="{{ route('admin.distributors.index') }}">
                            <i class="bi bi-truck"></i> Distributor
                        </a></li>
                        <li><a class="dropdown-item {{ request()->routeIs('admin.suppliers.*') ? 'active' : '' }}" href="{{ route('admin.suppliers.index') }}">
                            <i class="bi bi-shop"></i> Warung
                        </a></li>
                        <li><a class="dropdown-item {{ request()->routeIs('admin.members.*') ? 'active' : '' }}" href="{{ route('admin.members.index') }}">
                            <i class="bi bi-people"></i> Anggota
                        </a></li>
                    </ul>
                </li>
                @endif

                @if (auth()->user() && auth()->user()->isSuperAdmin())
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{ request()->routeIs('admin.users.*') || request()->routeIs('admin.activities.*') ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-gear"></i> Pengaturan
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
                            <i class="bi bi-people"></i> Pengguna
                        </a></li>
                        <li><a class="dropdown-item {{ request()->routeIs('admin.activities.*') ? 'active' : '' }}" href="{{ route('admin.activities.index') }}">
                            <i class="bi bi-clock-history"></i> Riwayat Aktivitas
                        </a></li>
                    </ul>
                </li>

                @endif

            </ul>

            <ul class="navbar-nav ms-auto">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" role="button" data-bs-toggle="dropdown">
                        @if (auth()->user()->photo)
                            <img src="{{ asset('storage/' . auth()->user()->photo) }}"
                                alt="Foto Profil"
                                class="rounded-circle"
                                width="32" height="32" style="object-fit: cover;">
                        @else
                            <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=0d6efd&color=fff&size=32"
                                alt="Foto Profil"
                                class="rounded-circle"
                                width="32" height="32">
                        @endif
                        <span>{{ auth()->user()->name ?? '' }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <span class="dropdown-item-text text-muted small d-flex align-items-center gap-2">
                                <i class="bi bi-shield-check"></i>
                                @if (auth()->user()->isSuperAdmin())
                                    Super Admin
                                @elseif (auth()->user()->isAdminPenjualan())
                                    Admin Penjualan
                                @elseif (auth()->user()->isAdminProduk())
                                    Admin Produk
                                @endif
                            </span>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item" href="{{ route('admin.profile.edit') }}">
                                <i class="bi bi-person-gear"></i> Edit Profil
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('admin.logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="bi bi-box-arrow-right"></i> Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>

        </div>

    </div>
</nav>

<div class="container mt-4">

    @yield('content')

</div>

@include('layout.footer')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')

</body>
</html>
