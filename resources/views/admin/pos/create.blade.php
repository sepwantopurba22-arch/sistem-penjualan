@extends('layout.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>POS - Kasir</h2>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-primary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

@if (session('error'))
    <div class="alert alert-danger d-flex align-items-center" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <div>{{ session('error') }}</div>
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <strong>Terjadi kesalahan validasi:</strong>
        <ul class="mb-0 mt-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- PDT Barcode Scanner --}}
<div class="card border-primary mb-4">
    <div class="card-header bg-primary text-white d-flex align-items-center">
        <i class="bi bi-upc-scan fs-4 me-2"></i>
        <h5 class="mb-0">Scan Barcode PDT</h5>
        <span class="ms-auto badge bg-light text-primary" id="scanStatus">Arahkan scanner ke barcode</span>
    </div>
    <div class="card-body py-3">
        <div class="row g-2 align-items-center">
            <div class="col-md-6">
                <div class="input-group input-group-lg">
                    <span class="input-group-text"><i class="bi bi-qr-code-scan"></i></span>
                    <input type="text" id="barcodeInput" class="form-control"
                        placeholder="Scan barcode di sini..." autofocus>
                    <button class="btn btn-outline-primary" type="button" onclick="scanBarcode()">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </div>
            <div class="col-md-3">
                <div class="d-flex gap-2">
                    <button class="btn btn-outline-secondary" type="button" onclick="document.getElementById('barcodeInput').value='';document.getElementById('barcodeInput').focus();">
                        <i class="bi bi-eraser"></i> Clear
                    </button>
                    <button class="btn btn-outline-info" type="button" onclick="document.getElementById('barcodeInput').value='8991002100128';scanBarcode()">
                        <i class="bi bi-upc-scan"></i> Test Scan
                    </button>
                </div>
            </div>
            <div class="col-md-3">
                <div id="scanResult" class="text-muted small">Menunggu scan...</div>
            </div>
        </div>
    </div>
</div>

<form id="posForm" action="{{ route('admin.pos.store') }}" method="POST">
    @csrf

    <div class="row">
        {{-- KIRI: Daftar Produk --}}
        <div class="col-md-7 mb-3">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Pilih Produk</h5>
                    <input type="text" id="searchProduk" class="form-control form-control-sm w-auto" placeholder="Cari produk..." style="min-width: 200px;">
                </div>
                <div class="card-body" style="max-height: 450px; overflow-y: auto;">
                    <div class="row g-2" id="productList">
                        @foreach($products as $product)
                        <div class="col-md-4 col-6 product-card"
                            data-id="{{ $product->id }}"
                            data-nama="{{ $product->name }}"
                            data-harga="{{ $product->selling_price }}"
                            data-stok="{{ $product->stock }}"
                            data-barcode="{{ $product->barcode ?? '' }}">
                            <div class="card border cursor-pointer h-100" style="cursor: pointer;">
                                <div class="card-body p-2 text-center">
                                    @if($product->barcode)
                                        <small class="text-muted d-block" style="font-size:10px;">{{ $product->barcode }}</small>
                                    @endif
                                    <div class="fw-bold small">{{ $product->name }}</div>
                                    <div class="text-primary fw-bold">Rp {{ number_format($product->selling_price, 0, ',', '.') }}</div>
                                    <small class="text-muted">Stok: {{ $product->stock }} {{ $product->unit }}</small>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- KANAN: Keranjang + Pembayaran --}}
        <div class="col-md-5 mb-3">
            <div class="card mb-3">
                <div class="card-header d-flex justify-content-between">
                    <h5 class="mb-0">Keranjang</h5>
                    <div>
                        <span class="badge bg-primary me-1" id="itemCount">0</span>
                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="clearCart()">
                            <i class="bi bi-cart-x"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body p-2" style="max-height: 250px; overflow-y: auto;" id="cartItems">
                    <p class="text-muted text-center mb-0" id="emptyCart">Belum ada item</p>
                </div>
            </div>

            <div class="card bg-light mb-3">
                <div class="card-body py-2">
                    <div class="d-flex justify-content-between fs-4 fw-bold">
                        <span>Total:</span>
                        <span id="totalDisplay">Rp 0</span>
                    </div>
                </div>
            </div>

            {{-- Metode Pembayaran --}}
            <div class="card mb-3">
                <div class="card-body">
                    <label class="fw-bold mb-2">Metode Pembayaran</label>
                    <div class="d-flex gap-2 flex-wrap">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="metode_pembayaran" id="metodeTunai" value="tunai" checked onchange="toggleMetode()">
                            <label class="form-check-label fw-medium" for="metodeTunai">Tunai</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="metode_pembayaran" id="metodeEdc" value="edc" onchange="toggleMetode()">
                            <label class="form-check-label fw-medium" for="metodeEdc">EDC</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="metode_pembayaran" id="metodeQris" value="qris" onchange="toggleMetode()">
                            <label class="form-check-label fw-medium" for="metodeQris">QRIS</label>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Form Tunai --}}
            <div id="formTunai" class="card mb-3">
                <div class="card-body">
                    <label class="form-label fw-bold">Jumlah Tunai</label>
                    <input type="number" name="total_bayar" id="totalBayarTunai" class="form-control form-control-lg" min="0" oninput="hitungKembalian()">
                    <div class="mt-2">
                        <small class="text-muted">Kembalian: </small>
                        <span id="kembalianDisplay" class="fw-bold fs-5">Rp 0</span>
                    </div>
                </div>
            </div>

            {{-- Form EDC --}}
            <div id="formEdc" class="card mb-3" style="display: none;">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-credit-card"></i> Pembayaran EDC</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Jenis Kartu <span class="text-danger">*</span></label>
                        <select name="jenis_kartu" class="form-select">
                            <option value="">-- Pilih Kartu --</option>
                            <option value="VISA">VISA</option>
                            <option value="MASTERCARD">Mastercard</option>
                            <option value="BCA">BCA Card</option>
                            <option value="MANDIRI">Mandiri Card</option>
                            <option value="BNI">BNI Card</option>
                            <option value="BRI">BRI Card</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nomor Kartu <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="text" name="nomor_kartu" id="nomorKartuInput" class="form-control" placeholder="1234 5678 9012 3456" maxlength="19" oninput="formatCardNumber(this)">
                            <span class="input-group-text" id="cardTypeBadge" style="display:none"></span>
                        </div>
                        <small class="text-muted" id="cardTypeHint"></small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Pemilik Kartu <span class="text-danger">*</span></label>
                        <input type="text" name="nama_pemilik_kartu" class="form-control" placeholder="NAMA PEMILIK KARTU">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Bank <span class="text-danger">*</span></label>
                        <select name="bank_edc" class="form-select">
                            <option value="">-- Pilih Bank --</option>
                            <option value="BCA">BCA</option>
                            <option value="MANDIRI">Mandiri</option>
                            <option value="BNI">BNI</option>
                            <option value="BRI">BRI</option>
                            <option value="CIMB">CIMB Niaga</option>
                            <option value="DANAMON">Danamon</option>
                            <option value="PERMATA">Permata</option>
                        </select>
                    </div>
                    <div class="mb-0">
                        <label class="form-label">Jumlah Bayar</label>
                        <input type="hidden" name="total_bayar" id="totalBayarEdc">
                        <div class="form-control form-control-lg bg-light fw-bold fs-4" id="edcNominalDisplay">Rp 0</div>
                    </div>
                </div>
            </div>

            {{-- Form QRIS --}}
            <div id="formQris" class="card mb-3" style="display: none;">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="bi bi-qr-code"></i> Pembayaran QRIS</h5>
                </div>
                <div class="card-body text-center">
                    <div class="bg-light rounded p-3 mb-2">
                        <i class="bi bi-qr-code text-success" style="font-size: 3rem;"></i>
                    </div>
                    <p class="text-muted small mb-0">
                        QRIS akan dibuat secara otomatis setelah transaksi diproses.<br>
                        Pelanggan cukup scan kode QR untuk membayar.
                    </p>
                </div>
            </div>

            <button type="submit" id="btnSubmit" class="btn btn-success btn-lg w-100">
                <i class="bi bi-check-lg"></i> Proses Pembayaran
            </button>
        </div>
    </div>
</form>

@endsection

@push('scripts')
<script>
    let cart = [];
    let totalHarga = 0;

    // ===== SCAN BARCODE PDT =====
    const barcodeInput = document.getElementById('barcodeInput');

    barcodeInput.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            scanBarcode();
        }
    });

    // Auto-focus barcode input when clicking anywhere on the scan card
    document.querySelector('.card.border-primary .card-body').addEventListener('click', function() {
        barcodeInput.focus();
    });

    function scanBarcode() {
        const barcode = barcodeInput.value.trim();
        if (!barcode) {
            setScanStatus('warning', 'Masukkan atau scan barcode terlebih dahulu');
            barcodeInput.focus();
            return;
        }

        setScanStatus('secondary', 'Mencari produk...');

        fetch('{{ route('admin.pos.scanBarcode') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
            },
            body: JSON.stringify({ barcode: barcode }),
        })
        .then(function(res) { return res.json(); })
        .then(function(data) {
            if (data.found) {
                const p = data.product;
                const existing = cart.find(function(item) { return item.product_id === p.id; });
                if (existing) {
                    if (existing.qty >= p.stock) {
                        setScanStatus('danger', 'Stok ' + p.name + ' tidak mencukupi!');
                        flashBarcodeInput('danger');
                        return;
                    }
                    existing.qty++;
                } else {
                    cart.push({ product_id: p.id, nama: p.name, harga: p.price, qty: 1, stok: p.stock, barcode: p.barcode });
                }
                renderCart();
                setScanStatus('success', '<i class="bi bi-check-circle-fill"></i> ' + p.name + ' — Rp ' + formatRupiah(p.price));
                flashBarcodeInput('success');
                barcodeInput.value = '';
                barcodeInput.focus();
            } else {
                setScanStatus('danger', '<i class="bi bi-exclamation-triangle-fill"></i> ' + data.message);
                flashBarcodeInput('danger');
                barcodeInput.focus();
            }
        })
        .catch(function(err) {
            setScanStatus('danger', 'Gagal menghubungi server');
            flashBarcodeInput('danger');
        });
    }

    function setScanStatus(type, message) {
        const el = document.getElementById('scanResult');
        const badge = document.getElementById('scanStatus');
        el.innerHTML = message;
        badge.className = 'ms-auto badge bg-light text-' + type;
    }

    function flashBarcodeInput(type) {
        barcodeInput.classList.add('is-' + type);
        setTimeout(function() { barcodeInput.classList.remove('is-valid', 'is-invalid', 'is-warning'); }, 1500);
    }

    // ===== KLIK PRODUK =====
    document.querySelectorAll('.product-card').forEach(function(card) {
        card.addEventListener('click', function() {
            const id = parseInt(this.dataset.id);
            const nama = this.dataset.nama;
            const harga = parseInt(this.dataset.harga);
            const stok = parseInt(this.dataset.stok);
            const barcode = this.dataset.barcode;

            const existing = cart.find(function(item) { return item.product_id === id; });
            if (existing) {
                if (existing.qty >= stok) {
                    alert('Stok tidak mencukupi! Stok tersedia: ' + stok);
                    return;
                }
                existing.qty++;
            } else {
                cart.push({ product_id: id, nama: nama, harga: harga, qty: 1, stok: stok, barcode: barcode });
            }
            renderCart();
        });
    });

    // ===== RENDER CART =====
    function renderCart() {
        const container = document.getElementById('cartItems');
        let html = '';
        totalHarga = 0;

        cart.forEach(function(item, index) {
            const subtotal = item.harga * item.qty;
            totalHarga += subtotal;
            html += '<div class="d-flex justify-content-between align-items-center border-bottom py-2">' +
                '<div class="flex-grow-1 me-2">' +
                (item.barcode ? '<small class="text-muted" style="font-size:10px;">' + item.barcode + '</small><br>' : '') +
                '<div class="fw-medium small">' + item.nama + '</div>' +
                '<small class="text-muted">Rp ' + formatRupiah(item.harga) + ' x ' + item.qty + '</small>' +
                '</div>' +
                '<div class="text-end" style="min-width: 130px;">' +
                '<div class="fw-bold small">Rp ' + formatRupiah(subtotal) + '</div>' +
                '<div class="d-flex gap-1 justify-content-end mt-1">' +
                '<button type="button" onclick="ubahQty(' + index + ', -1)" class="btn btn-sm btn-outline-danger py-0 px-1">&minus;</button>' +
                '<span class="fw-bold px-1">' + item.qty + '</span>' +
                '<button type="button" onclick="ubahQty(' + index + ', 1)" class="btn btn-sm btn-outline-success py-0 px-1"' + (item.qty >= item.stok ? ' disabled' : '') + '>+</button>' +
                '<button type="button" onclick="hapusItem(' + index + ')" class="btn btn-sm btn-outline-secondary py-0 px-1">&times;</button>' +
                '</div>' +
                '</div>' +
                '</div>';
        });

        container.innerHTML = cart.length === 0
            ? '<p class="text-muted text-center mb-0">Belum ada item</p>'
            : html;

        document.getElementById('itemCount').textContent = cart.length;
        document.getElementById('totalDisplay').textContent = 'Rp ' + formatRupiah(totalHarga);
        document.getElementById('totalBayarEdc').value = totalHarga;
        document.getElementById('edcNominalDisplay').textContent = 'Rp ' + formatRupiah(totalHarga);
        hitungKembalian();
    }

    function ubahQty(index, delta) {
        const item = cart[index];
        const baru = item.qty + delta;
        if (baru < 1) return;
        if (baru > item.stok) {
            alert('Stok tidak mencupuki! Maksimal: ' + item.stok);
            return;
        }
        item.qty = baru;
        renderCart();
    }

    function hapusItem(index) {
        cart.splice(index, 1);
        renderCart();
    }

    function clearCart() {
        if (cart.length === 0) return;
        if (!confirm('Kosongkan keranjang?')) return;
        cart = [];
        renderCart();
        document.getElementById('barcodeInput').focus();
    }

    function formatRupiah(angka) {
        return angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function toggleMetode() {
        const metode = document.querySelector('input[name="metode_pembayaran"]:checked').value;
        document.getElementById('formTunai').style.display = metode === 'tunai' ? 'block' : 'none';
        document.getElementById('formEdc').style.display = metode === 'edc' ? 'block' : 'none';
        document.getElementById('formQris').style.display = metode === 'qris' ? 'block' : 'none';
    }

    function hitungKembalian() {
        const bayar = parseInt(document.getElementById('totalBayarTunai').value) || 0;
        const kembali = bayar - totalHarga;
        if (kembali >= 0) {
            document.getElementById('kembalianDisplay').textContent = 'Rp ' + formatRupiah(kembali);
            document.getElementById('kembalianDisplay').className = 'fw-bold fs-5 text-success';
        } else {
            document.getElementById('kembalianDisplay').textContent = 'Kurang Rp ' + formatRupiah(Math.abs(kembali));
            document.getElementById('kembalianDisplay').className = 'fw-bold fs-5 text-danger';
        }
    }

    function formatCardNumber(input) {
        let value = input.value.replace(/\D/g, '');
        let formatted = '';
        for (let i = 0; i < value.length; i++) {
            if (i > 0 && i % 4 === 0) formatted += ' ';
            formatted += value[i];
        }
        input.value = formatted;
        detectCardType(value);
    }

    function detectCardType(number) {
        var badge = document.getElementById('cardTypeBadge');
        var hint = document.getElementById('cardTypeHint');
        var select = document.querySelector('select[name="jenis_kartu"]');

        if (number.length < 6) {
            badge.style.display = 'none';
            hint.textContent = '';
            return;
        }

        var bin = number.substring(0, 6);
        var firstDigit = number.charAt(0);
        var firstTwo = parseInt(number.substring(0, 2));
        var firstFour = parseInt(number.substring(0, 4));
        var firstSix = parseInt(bin);

        var cardInfo = { type: '', network: '', color: '' };

        if (firstDigit === '4') {
            cardInfo = { type: 'KREDIT', network: 'VISA', color: 'bg-primary' };
        } else if (firstTwo >= 51 && firstTwo <= 55) {
            cardInfo = { type: 'KREDIT', network: 'MASTERCARD', color: 'bg-warning text-dark' };
        } else if (firstTwo >= 22 && firstTwo <= 27) {
            cardInfo = { type: 'KREDIT', network: 'MASTERCARD', color: 'bg-warning text-dark' };
        } else if (firstFour >= 5314 && firstFour <= 5316) {
            cardInfo = { type: 'DEBIT', network: 'MASTERCARD DEBIT', color: 'bg-info' };
        } else if (bin.startsWith('5399') || bin.startsWith('5431')) {
            cardInfo = { type: 'KREDIT', network: 'BCA CARD', color: 'bg-danger' };
        } else if (bin.startsWith('5132') || bin.startsWith('5265')) {
            cardInfo = { type: 'DEBIT', network: 'BCA DEBIT', color: 'bg-danger bg-opacity-75' };
        } else if (bin.startsWith('4075') || bin.startsWith('4374') || bin.startsWith('4697')) {
            cardInfo = { type: 'KREDIT', network: 'BNI CARD', color: 'bg-success' };
        } else if (bin.startsWith('4477') || bin.startsWith('4155')) {
            cardInfo = { type: 'DEBIT', network: 'BNI DEBIT', color: 'bg-success bg-opacity-75' };
        } else if (bin.startsWith('5294') || bin.startsWith('5311')) {
            cardInfo = { type: 'KREDIT', network: 'BRI CARD', color: 'bg-primary bg-opacity-75' };
        } else if (bin.startsWith('5219') || bin.startsWith('5268')) {
            cardInfo = { type: 'DEBIT', network: 'BRI DEBIT', color: 'bg-secondary' };
        } else if (bin.startsWith('4153') || bin.startsWith('4215')) {
            cardInfo = { type: 'KREDIT', network: 'MANDIRI CARD', color: 'bg-info bg-opacity-75' };
        } else if (bin.startsWith('5425') || bin.startsWith('5331')) {
            cardInfo = { type: 'KREDIT', network: 'MANDIRI CARD', color: 'bg-info bg-opacity-75' };
        } else if (bin.startsWith('4633') || bin.startsWith('4213')) {
            cardInfo = { type: 'DEBIT', network: 'MANDIRI DEBIT', color: 'bg-dark' };
        } else if (bin.startsWith('4242') || bin.startsWith('5123')) {
            cardInfo = { type: 'KREDIT', network: 'CIMB NIAGA', color: 'bg-danger bg-opacity-50' };
        } else if (bin.startsWith('4156') || bin.startsWith('4437')) {
            cardInfo = { type: 'KREDIT', network: 'DANAMON', color: 'bg-secondary bg-opacity-75' };
        } else if (bin.startsWith('4060') || bin.startsWith('5199')) {
            cardInfo = { type: 'KREDIT', network: 'PERMATA', color: 'bg-dark bg-opacity-75' };
        }

        if (cardInfo.network) {
            badge.textContent = cardInfo.network + ' (' + cardInfo.type + ')';
            badge.className = 'input-group-text ' + cardInfo.color + ' text-white';
            badge.style.display = '';
            hint.textContent = 'Terdeteksi: Kartu ' + cardInfo.type + ' - ' + cardInfo.network;

            var jenisOptions = {
                'VISA': 'VISA',
                'MASTERCARD': 'MASTERCARD',
                'MASTERCARD DEBIT': 'MASTERCARD',
                'BCA CARD': 'BCA',
                'BCA DEBIT': 'BCA',
                'BNI CARD': 'BNI',
                'BNI DEBIT': 'BNI',
                'BRI CARD': 'BRI',
                'BRI DEBIT': 'BRI',
                'MANDIRI CARD': 'MANDIRI',
                'MANDIRI DEBIT': 'MANDIRI',
                'CIMB NIAGA': 'CIMB',
                'DANAMON': 'DANAMON',
                'PERMATA': 'PERMATA',
            };

            var jenisValue = jenisOptions[cardInfo.network] || '';
            if (jenisValue) {
                select.value = jenisValue;
            }
        } else if (firstDigit === '3') {
            badge.textContent = 'AMEX';
            badge.className = 'input-group-text bg-success text-white';
            badge.style.display = '';
            hint.textContent = 'Terdeteksi: American Express';
        } else if (firstDigit === '6') {
            badge.textContent = 'UNIONPAY';
            badge.className = 'input-group-text bg-danger text-white';
            badge.style.display = '';
            hint.textContent = 'Terdeteksi: UnionPay';
        } else {
            badge.style.display = 'none';
            hint.textContent = '';
        }
    }

    // ===== SUBMIT FORM =====
    document.getElementById('posForm').addEventListener('submit', function(e) {
        const metode = document.querySelector('input[name="metode_pembayaran"]:checked').value;
        const form = this;

        if (cart.length === 0) {
            e.preventDefault();
            alert('Silakan scan atau pilih minimal satu produk!');
            barcodeInput.focus();
            return;
        }

        if (metode === 'tunai') {
            const bayar = parseInt(document.getElementById('totalBayarTunai').value) || 0;
            if (bayar < totalHarga) {
                e.preventDefault();
                alert('Jumlah tunai kurang dari total belanja (Rp ' + formatRupiah(totalHarga) + ')');
                return;
            }
        } else if (metode === 'edc') {
            document.getElementById('totalBayarEdc').value = totalHarga;
        }

        cart.forEach(function(item, i) {
            var input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'items[' + i + '][product_id]';
            input.value = item.product_id;
            form.appendChild(input);

            input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'items[' + i + '][qty]';
            input.value = item.qty;
            form.appendChild(input);
        });
    });

    // ===== SEARCH PRODUK =====
    document.getElementById('searchProduk').addEventListener('input', function() {
        const keyword = this.value.toLowerCase();
        document.querySelectorAll('.product-card').forEach(function(card) {
            const nama = card.dataset.nama.toLowerCase();
            card.style.display = nama.includes(keyword) ? '' : 'none';
        });
    });
</script>
@endpush

<style>
    .product-card .card:hover {
        border-color: #0d6efd !important;
        background-color: #f0f7ff;
        cursor: pointer;
    }
    #barcodeInput {
        font-size: 1.2rem;
        letter-spacing: 2px;
        font-weight: 500;
    }
    #barcodeInput:focus {
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.5);
    }
</style>
