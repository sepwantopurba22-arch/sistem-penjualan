@extends('layout.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-qr-code text-primary"></i> Pembayaran QRIS</h2>
    <a href="{{ route('admin.pos.create') }}" class="btn btn-outline-primary">
        <i class="bi bi-cart-plus"></i> Transaksi Baru
    </a>
</div>

@if (session('success'))
    <div class="alert alert-success d-flex align-items-center" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>
        <div>{{ session('success') }}</div>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger d-flex align-items-center" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <div>{{ session('error') }}</div>
    </div>
@endif

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card border-primary shadow">
            <div class="card-header bg-primary text-white text-center py-3">
                <h4 class="mb-0"><i class="bi bi-qr-code"></i> Scan QRIS untuk Pembayaran</h4>
            </div>
            <div class="card-body text-center p-4">

                {{-- Status Badge --}}
                <div id="statusBadge" class="mb-3">
                    <span class="badge bg-warning text-dark fs-6" id="badgeStatus">
                        <i class="bi bi-clock"></i> Menunggu Pembayaran...
                    </span>
                </div>

                {{-- QR Code Container --}}
                <div class="mb-3 p-3 bg-white rounded d-inline-block border" id="qrContainer">
                   <img src="{{ asset('images/qris.jpg') }}" alt="QRIS" 
                   width= "250p"
                   height= "250px"
                   class="img-fluid"> 
                </div>

                {{-- Merchant Info --}}
                <div class="mb-3">
                    <h5 class="fw-bold text-primary mb-1">{{ config('qris.merchant_name', 'Toko Dasuha') }}</h5>
                    <p class="text-muted mb-1">{{ config('qris.merchant_city', 'Durbag') }}</p>
                </div>

                {{-- Amount --}}
                <div class="bg-light rounded p-3 mb-3">
                    <small class="text-muted">Total Pembayaran</small>
                    <div class="fs-3 fw-bold text-success">Rp {{ number_format($transaction->total, 0, ',', '.') }}</div>
                </div>

                {{-- Transaction Info --}}
                <table class="table table-sm table-borderless text-start mb-3">
                    <tr>
                        <th width="120" class="text-muted">Kode Transaksi</th>
                        <td><strong>{{ $transaction->code }}</strong></td>
                    </tr>
                    <tr>
                        <th class="text-muted">Kasir</th>
                        <td><span class="badge bg-dark">{{ $transaction->user->user_code ?? '' }}</span> {{ $transaction->user->name }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Tanggal</th>
                        <td>{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                </table>

                {{-- Countdown Timer --}}
                <div class="mb-3">
                    <small class="text-muted">QRIS berlaku selama</small>
                    <div id="countdown" class="fs-4 fw-bold text-primary">05:00</div>
                </div>

                {{-- Progress Bar --}}
                <div class="progress mb-3" style="height: 6px;">
                    <div id="progressBar" class="progress-bar bg-primary" role="progressbar" style="width: 100%"></div>
                </div>

                {{-- Instructions --}}
                <div class="bg-light rounded p-3 text-start small mb-3">
                    <p class="fw-bold mb-2"><i class="bi bi-list-ol"></i> Langkah Pembayaran:</p>
                    <ol class="mb-0 ps-3">
                        <li>Buka aplikasi perbankan / e-wallet Anda</li>
                        <li>Pilih menu Scan / QRIS</li>
                        <li>Scan kode QR di atas</li>
                        <li>Periksa nominal dan konfirmasi pembayaran</li>
                        <li>Halaman ini akan otomatis update</li>
                    </ol>
                </div>

                {{-- Simulate Payment Button (Demo) --}}
                <div class="border border-warning rounded p-3 mb-3 bg-warning bg-opacity-10">
                    <p class="fw-bold text-warning mb-2">
                        <i class="bi bi-lightning-charge-fill"></i> Simulasi Pembayaran (Demo)
                    </p>
                    <p class="small text-muted mb-2">Klik tombol di bawah untuk mensimulasikan pembayaran berhasil</p>
                    <button type="button" id="btnSimulate" class="btn btn-warning fw-bold" onclick="simulatePayment()">
                        <i class="bi bi-check-circle-fill"></i> Simulasi Bayar Berhasil
                    </button>
                </div>

                {{-- Status Message --}}
                <div id="statusMessage" class="alert d-none" role="alert"></div>

                {{-- Action Buttons (hidden, shown after payment) --}}
                <div id="actionButtons" class="d-none mt-3">
                    <a href="{{ route('admin.pos.receipt', $transaction->id) }}" target="_blank" class="btn btn-outline-info btn-lg">
                        <i class="bi bi-printer"></i> Cetak Struk
                    </a>
                    <a href="{{ route('admin.pos.create') }}" class="btn btn-primary btn-lg">
                        <i class="bi bi-cart-plus"></i> Transaksi Baru
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Right Side: Order Details --}}
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-receipt"></i> Detail Pesanan</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center" width="40">No</th>
                                <th>Produk</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Harga</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transaction->orders as $order)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td>{{ $order->product_name ?? '-' }}</td>
                                <td class="text-center">{{ $order->qty }}</td>
                                <td class="text-end">Rp {{ number_format($order->price, 0, ',', '.') }}</td>
                                <td class="text-end fw-bold">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="table-success">
                            <tr>
                                <th colspan="4" class="text-end">Total</th>
                                <th class="text-end fs-5">Rp {{ number_format($transaction->total, 0, ',', '.') }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
<script>
    const transactionId = {{ $transaction->id }};
    const statusUrl = '{{ route("admin.qris.status", $transaction->id) }}';
    const simulateUrl = '{{ route("admin.qris.simulatePaid", $transaction->id) }}';
    const showUrl = '{{ route("admin.pos.show", $transaction->id) }}';
    const csrfToken = '{{ csrf_token() }}';
    const expirySeconds = {{ config("qris.expiry_seconds", 300) }};
    const payload = @json($payload);

    let timeLeft = expirySeconds;
    let pollingInterval = null;
    let countdownInterval = null;

    // Generate QR Code
    document.addEventListener('DOMContentLoaded', function() {
        new QRCode(document.getElementById('qrcode'), {
            text: payload,
            width: 250,
            height: 250,
            colorDark: '#000000',
            colorLight: '#ffffff',
            correctLevel: QRCode.CorrectLevel.M,
        });

        startCountdown();
        startPolling();
    });

    // Countdown Timer
    function startCountdown() {
        countdownInterval = setInterval(function() {
            timeLeft--;

            if (timeLeft <= 0) {
                clearInterval(countdownInterval);
                clearInterval(pollingInterval);
                updateStatus('expired');
                return;
            }

            const minutes = Math.floor(timeLeft / 60);
            const seconds = timeLeft % 60;
            const display = String(minutes).padStart(2, '0') + ':' + String(seconds).padStart(2, '0');
            document.getElementById('countdown').textContent = display;

            const percentage = (timeLeft / expirySeconds) * 100;
            document.getElementById('progressBar').style.width = percentage + '%';

            if (percentage < 30) {
                document.getElementById('progressBar').className = 'progress-bar bg-danger';
                document.getElementById('countdown').className = 'fs-4 fw-bold text-danger';
            } else if (percentage < 60) {
                document.getElementById('progressBar').className = 'progress-bar bg-warning';
                document.getElementById('countdown').className = 'fs-4 fw-bold text-warning';
            }
        }, 1000);
    }

    // Polling for Payment Status
    function startPolling() {
        pollingInterval = setInterval(function() {
            fetch(statusUrl, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(function(res) { return res.json(); })
            .then(function(data) {
                if (data.status === 'paid') {
                    updateStatus('paid', data.paid_at);
                } else if (data.status === 'expired') {
                    updateStatus('expired');
                }
            })
            .catch(function(err) {
                console.log('Polling error:', err);
            });
        }, 3000);
    }

    // Update Status UI
    function updateStatus(status, paidAt) {
        clearInterval(countdownInterval);
        clearInterval(pollingInterval);

        const badge = document.getElementById('badgeStatus');
        const message = document.getElementById('statusMessage');
        const actionButtons = document.getElementById('actionButtons');
        const simulateBtn = document.getElementById('btnSimulate');

        if (status === 'paid') {
            badge.className = 'badge bg-success fs-6';
            badge.innerHTML = '<i class="bi bi-check-circle-fill"></i> Pembayaran Berhasil!';

            message.className = 'alert alert-success';
            message.innerHTML = '<i class="bi bi-check-circle-fill me-2"></i>Pembayaran berhasil diterima pada ' + (paidAt || '') + '. Anda akan dialihkan...';
            message.classList.remove('d-none');

            actionButtons.classList.remove('d-none');
            simulateBtn.disabled = true;
            simulateBtn.innerHTML = '<i class="bi bi-check-circle-fill"></i> Sudah Dibayar';

            document.getElementById('progressBar').style.width = '100%';
            document.getElementById('progressBar').className = 'progress-bar bg-success';

            setTimeout(function() {
                window.location.href = showUrl;
            }, 3000);

        } else if (status === 'expired') {
            badge.className = 'badge bg-danger fs-6';
            badge.innerHTML = '<i class="bi bi-x-circle-fill"></i> QRIS Expired';

            message.className = 'alert alert-danger';
            message.innerHTML = '<i class="bi bi-exclamation-triangle-fill me-2"></i>QRIS sudah expired. Silakan buat transaksi baru.';
            message.classList.remove('d-none');

            simulateBtn.disabled = true;
            simulateBtn.innerHTML = '<i class="bi bi-x-circle"></i> QRIS Expired';

            document.getElementById('progressBar').style.width = '0%';
            document.getElementById('progressBar').className = 'progress-bar bg-danger';

            document.getElementById('countdown').textContent = '00:00';
            document.getElementById('countdown').className = 'fs-4 fw-bold text-danger';
        }
    }

    // Simulate Payment (Demo)
    function simulatePayment() {
        const btn = document.getElementById('btnSimulate');
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Memproses...';

        fetch(simulateUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest',
            },
        })
        .then(function(res) { return res.json(); })
        .then(function(data) {
            if (data.status === 'paid') {
                updateStatus('paid', data.paid_at);
            } else {
                alert('Gagal: ' + (data.error || 'Terjadi kesalahan'));
                btn.disabled = false;
                btn.innerHTML = '<i class="bi bi-check-circle-fill"></i> Simulasi Bayar Berhasil';
            }
        })
        .catch(function(err) {
            alert('Gagal menghubungi server');
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-check-circle-fill"></i> Simulasi Bayar Berhasil';
        });
    }
</script>
@endpush

<style>
    #qrcode img {
        border-radius: 8px;
    }
    .table th {
        font-weight: 600;
        font-size: 0.85rem;
    }
</style>
