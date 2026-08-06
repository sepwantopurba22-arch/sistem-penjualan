@extends('layout.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Pembayaran Pesanan</h2>
    <a href="{{ route('admin.orders.history') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

@if (session('success'))
    <div class="alert alert-success d-flex align-items-center" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>
        <div>{{ session('success') }}</div>
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger d-flex align-items-center" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <div>{{ $errors->first('error') }}</div>
    </div>
@endif

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body p-4">
                <div class="row">
                    {{-- LEFT: Order Details --}}
                    <div class="col-md-6">
                        <h5 class="mb-3">Detail Pesanan</h5>
                        <table class="table table-bordered">
                            <tr>
                                <th width="120">Produk</th>
                                <td>{{ $order->product_name ?? 'Produk dihapus' }}</td>
                            </tr>
                            <tr>
                                <th>Jumlah</th>
                                <td>{{ $order->qty }} {{ $order->product->unit ?? '' }}</td>
                            </tr>
                            <tr>
                                <th>Harga</th>
                                <td>Rp {{ number_format($order->price, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>
                                    @if ($order->status === 'confirmed')
                                        <span class="badge bg-success">Dikonfirmasi</span>
                                    @else
                                        <span class="badge bg-warning text-dark">{{ $order->status }}</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Tanggal</th>
                                <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        </table>

                        <div class="bg-light rounded p-3 mb-3">
                            <small class="text-muted d-block">Total Pembayaran</small>
                            <span class="fw-bold text-primary" style="font-size: 1.75rem;">
                                Rp {{ number_format($order->total, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>

                    {{-- RIGHT: Payment Method --}}
                    <div class="col-md-6 border-start">
                        <h5 class="mb-3">Metode Pembayaran</h5>

                        <form action="{{ route('admin.orders.processPayment', $order) }}" method="POST"
                            onsubmit="return confirm('Pastikan pembayaran sudah diterima. Lanjutkan?')">
                            @csrf

                            {{-- Payment Method Selection --}}
                            <div class="mb-4">
                                <div class="form-check mb-3 p-0">
                                    <input class="form-check-input" type="radio" name="payment_method"
                                        id="methodQris" value="qris" checked
                                        onchange="togglePaymentMethod()">
                                    <label class="form-check-label w-100 p-3 border rounded cursor-pointer d-flex align-items-center"
                                        for="methodQris">
                                        <i class="bi bi-qr-code fs-4 me-3 text-primary"></i>
                                        <div>
                                            <strong>QRIS</strong>
                                            <br><small class="text-muted">Scan kode QR untuk pembayaran</small>
                                        </div>
                                    </label>
                                </div>

                                <div class="form-check mb-3 p-0">
                                    <input class="form-check-input" type="radio" name="payment_method"
                                        id="methodTunai" value="cash"
                                        onchange="togglePaymentMethod()">
                                    <label class="form-check-label w-100 p-3 border rounded cursor-pointer d-flex align-items-center"
                                        for="methodTunai">
                                        <i class="bi bi-cash-stack fs-4 me-3 text-success"></i>
                                        <div>
                                            <strong>Tunai</strong>
                                            <br><small class="text-muted">Bayar langsung dengan uang tunai</small>
                                        </div>
                                    </label>
                                </div>
                            </div>

                            {{-- QRIS Section --}}
                            <div id="qrisSection" class="text-center mb-4">
                                <div class="mb-3">
                                    <img src="{{ asset('qris.svg') }}"
                                        alt="QRIS"
                                        class="img-fluid"
                                        style="max-width: 220px; max-height: 220px; object-fit: contain;">
                                </div>
                                <p class="fw-bold mb-1">{{ config('app.qris_merchant_name', 'Koperasi') }}</p>
                                <p class="text-muted small mb-3">
                                    <i class="bi bi-info-circle"></i>
                                    Scan kode QR di atas menggunakan aplikasi perbankan Anda
                                </p>
                                <div class="bg-light rounded p-3 text-start small">
                                    <p class="fw-bold mb-2"><i class="bi bi-list-ol"></i> Langkah Pembayaran:</p>
                                    <ol class="mb-0 ps-3">
                                        <li>Buka aplikasi perbankan / e-wallet Anda</li>
                                        <li>Pilih menu Scan / QRIS</li>
                                        <li>Scan kode QR di atas</li>
                                        <li>Periksa nominal dan konfirmasi pembayaran</li>
                                        <li>Klik tombol <strong>"Proses Pembayaran"</strong></li>
                                    </ol>
                                </div>
                            </div>

                            {{-- Tunai Section --}}
                            <div id="tunaiSection" class="mb-4 d-none">
                                <div class="bg-light rounded p-4 text-center">
                                    <i class="bi bi-cash-stack fs-1 text-success mb-3 d-block"></i>
                                    <h5 class="mb-2">Pembayaran Tunai</h5>
                                    <p class="text-muted mb-3">Pastikan jumlah uang yang diterima sesuai dengan total pembayaran</p>
                                    <div class="bg-white rounded p-3">
                                        <small class="text-muted">Total yang harus dibayar</small>
                                        <p class="fs-4 fw-bold text-success mb-0">
                                            Rp {{ number_format($order->total, 0, ',', '.') }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            {{-- Confirm Button --}}
                            <hr>
                            <div class="d-flex justify-content-between align-items-center">
                                <p class="mb-0 text-muted small">
                                    <i class="bi bi-shield-check"></i>
                                    Pastikan pembayaran sudah diterima sebelum mengkonfirmasi
                                </p>
                                <div>
                                    <a href="{{ route('admin.orders.history') }}" class="btn btn-secondary me-2">
                                        <i class="bi bi-x-circle"></i> Batal
                                    </a>
                                    <button type="submit" class="btn btn-success btn-lg">
                                        <i class="bi bi-check-circle"></i> Proses Pembayaran
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function togglePaymentMethod() {
    const qrisSection = document.getElementById('qrisSection');
    const tunaiSection = document.getElementById('tunaiSection');
    const methodQris = document.getElementById('methodQris').checked;

    if (methodQris) {
        qrisSection.classList.remove('d-none');
        tunaiSection.classList.add('d-none');
    } else {
        qrisSection.classList.add('d-none');
        tunaiSection.classList.remove('d-none');
    }
}
</script>

<style>
.cursor-pointer { cursor: pointer; }
.form-check-input:checked + .form-check-label {
    border-color: #0d6efd !important;
    background-color: #e7f1ff;
}
</style>

@endsection
