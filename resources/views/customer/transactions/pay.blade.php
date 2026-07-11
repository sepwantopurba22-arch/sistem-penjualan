@extends('layout.customer')

@section('title', 'Bayar Pesanan - Toko Kita')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-6">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Bayar Pesanan</h2>
            <a href="{{ route('customer.transactions.index') }}" class="btn btn-outline-success">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>

        <div class="card mb-4">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">{{ $transaction->code }}</h5>
            </div>
            <div class="card-body">
                <table class="table table-bordered mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Produk</th>
                            <th class="text-center">Jumlah</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($transaction->orders as $order)
                            <tr>
                                <td>{{ $order->product->name ?? '-' }}</td>
                                <td class="text-center">{{ $order->qty }}</td>
                                <td class="text-end">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="table-success">
                        <tr>
                            <th colspan="2" class="text-end">Total</th>
                            <th class="text-end fs-5">Rp {{ number_format($transaction->total, 0, ',', '.') }}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger d-flex align-items-center" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <div>{{ $errors->first() }}</div>
            </div>
        @endif

        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="bi bi-credit-card"></i> Form Pembayaran</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('customer.transactions.storePayment') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <input type="hidden" name="transaction_id" value="{{ $transaction->id }}">

                    <div class="mb-3">
                        <label for="amount" class="form-label">Jumlah Dibayar <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" name="amount" id="amount"
                                class="form-control @error('amount') is-invalid @enderror"
                                value="{{ old('amount', $transaction->total) }}" min="0" step="500" required>
                            @error('amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-text">Total pesanan: <strong>Rp {{ number_format($transaction->total, 0, ',', '.') }}</strong></div>
                    </div>

                    <div class="mb-3">
                        <label for="payment_method" class="form-label">Metode Pembayaran <span class="text-danger">*</span></label>
                        <select name="payment_method" id="payment_method"
                            class="form-select @error('payment_method') is-invalid @enderror" required>
                            <option value="">-- Pilih --</option>
                            <option value="transfer" {{ old('payment_method') === 'transfer' ? 'selected' : '' }}>Transfer Bank</option>
                            <option value="cash" {{ old('payment_method') === 'cash' ? 'selected' : '' }}>Tunai</option>
                        </select>
                        @error('payment_method')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div id="bankInfo" class="mb-3 d-none">
                        <div class="card border-info">
                            <div class="card-header bg-info text-white">
                                <h6 class="mb-0"><i class="bi bi-bank"></i> Pilih Rekening Tujuan</h6>
                            </div>
                            <div class="card-body p-0">
                                <table class="table table-bordered mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th width="40">Pilih</th>
                                            <th>Bank</th>
                                            <th>Atas Nama</th>
                                            <th>No. Rekening</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($bankAccounts as $bank)
                                            <tr>
                                                <td class="text-center">
                                                    <input type="radio" name="bank_account_id" value="{{ $bank->id }}"
                                                        id="bank{{ $bank->id }}"
                                                        class="form-check-input"
                                                        {{ old('bank_account_id') == $bank->id ? 'checked' : '' }}>
                                                </td>
                                                <td><label for="bank{{ $bank->id }}" class="form-check-label">{{ $bank->bank_name }}</label></td>
                                                <td>{{ $bank->account_name }}</td>
                                                <td class="fw-bold">{{ $bank->account_number }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                @error('bank_account_id')
                                    <div class="text-danger small p-2">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3" id="proofSection">
                        <label for="proof" class="form-label">Upload Bukti Pembayaran</label>
                        <input type="file" name="proof" id="proof"
                            class="form-control @error('proof') is-invalid @enderror"
                            accept="image/jpg,image/jpeg,image/png">
                        @error('proof')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Format: JPG/PNG. Maksimal 2MB. (Kosongkan jika tunai)</div>
                        <div id="proofPreview" class="mt-2 d-none">
                            <img class="img-fluid rounded border" style="max-height: 200px">
                        </div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-success btn-lg">
                            <i class="bi bi-send-check"></i> Kirim Bukti Pembayaran
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>

@endsection

@push('scripts')
<script>
    document.getElementById('proof').addEventListener('change', function(e) {
        const preview = document.getElementById('proofPreview');
        const img = preview.querySelector('img');
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(ev) {
                img.src = ev.target.result;
                preview.classList.remove('d-none');
            }
            reader.readAsDataURL(file);
        } else {
            preview.classList.add('d-none');
            img.src = '';
        }
    });

    document.getElementById('payment_method').addEventListener('change', function() {
        const proofInput = document.getElementById('proof');
        const proofLabel = document.querySelector('label[for="proof"]');
        const formText = document.querySelector('#proofSection .form-text');
        const bankInfo = document.getElementById('bankInfo');
        const bankRadios = bankInfo.querySelectorAll('input[name="bank_account_id"]');
        if (this.value === 'cash') {
            proofInput.required = false;
            proofLabel.innerHTML = 'Upload Bukti Pembayaran <small class="text-muted">(opsional)</small>';
            formText.textContent = 'Bukti pembayaran tidak wajib untuk pembayaran tunai.';
            bankInfo.classList.add('d-none');
            bankRadios.forEach(r => r.required = false);
        } else if (this.value === 'transfer') {
            proofInput.required = true;
            proofLabel.innerHTML = 'Upload Bukti Pembayaran <span class="text-danger">*</span>';
            formText.textContent = 'Format: JPG/PNG. Maksimal 2MB.';
            bankInfo.classList.remove('d-none');
            bankRadios.forEach(r => r.required = true);
        } else {
            bankInfo.classList.add('d-none');
            bankRadios.forEach(r => r.required = false);
        }
    });
</script>
@endpush