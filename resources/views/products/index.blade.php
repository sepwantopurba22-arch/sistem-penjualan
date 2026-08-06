@extends('layout.app')

@section('title', 'Data Produk')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">Data Produk</h2>
    <div>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary me-2">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Tambah Produk
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success d-flex align-items-center" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>
        <div>{{ session('success') }}</div>
    </div>
    
@endif

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered table-hover mb-0">
                <thead class="table-primary">
                    <tr>
                        <th class="text-center" width="50">No</th>
                        <th>Barcode</th>
                        <th>Nama Produk</th>
                        <th>Satuan</th>
                        <th class="text-end">Harga Beli</th>
                        <th class="text-end">Harga Jual</th>
                        <th class="text-center">Stok</th>
                        <th>Dibuat Oleh</th>
                        <th>Distributor</th>
                        <th class="text-center" width="160">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td><code style="font-size:11px;">{{ $product->barcode ?? '-' }}</code></td>
                            <td class="fw-semibold">{{ $product->name }}</td>
                            <td>{{ $product->unit }}</td>
                            <td class="text-end">{{ number_format($product->purchase_price, 0, ',', '.') }}</td>
                            <td class="text-end">{{ number_format($product->selling_price, 0, ',', '.') }}</td>
                            <td class="text-center">
                                @if ($product->stock <= 0)
                                    <span class="badge bg-danger">{{ $product->stock }}</span>
                                @elseif ($product->stock <= 10)
                                    <span class="badge bg-warning text-dark">{{ $product->stock }}</span>
                                @else
                                    <span class="badge bg-success">{{ $product->stock }}</span>
                                @endif
                            </td>
                            <td>{{ $product->creator->name ?? '-' }}</td>
                            <td>{{ $product->distributor->name ?? '-' }}</td>
                            <td class="text-center">
                                <a href="{{ route('admin.products.edit', $product->id) }}"
                                    class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <form action="{{ route('admin.products.destroy', $product->id) }}"
                                    method="POST" class="d-inline"
                                    onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-5">
                                <i class="bi bi-box fs-1 d-block mb-2"></i>
                                Belum ada data produk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
