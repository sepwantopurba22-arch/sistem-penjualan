@php
    use Illuminate\Support\Facades\DB;
    use App\Models\Product;
    use App\Models\Payment;
    use App\Models\Transaction;
    use App\Models\SupplierSale;
    use App\Models\MemberSale;
    use App\Models\Order;

    // === ASET ===
    $kas = Payment::where('status', 'verified')
        ->whereYear('created_at', $year)->whereMonth('created_at', $month)->sum('amount');

    $piutang = Transaction::where('status', 'confirmed')
        ->whereDoesntHave('payment', fn($q) => $q->where('status', 'verified'))
        ->sum('total');

    $persediaan = Product::select(DB::raw('COALESCE(SUM(stock * purchase_price), 0) as total'))->first()->total ?? 0;

    $totalAset = $kas + $piutang + $persediaan;

    // === KEWAJIBAN ===
    $kewajiban = 0;

    // === EKUITAS ===
    $pendapatan = SupplierSale::whereYear('created_at', $year)->whereMonth('created_at', $month)->sum('total')
        + MemberSale::whereYear('created_at', $year)->whereMonth('created_at', $month)->sum('total')
        + Order::where('status', 'confirmed')->whereYear('created_at', $year)->whereMonth('created_at', $month)->sum('total');

    $totalQty = SupplierSale::whereYear('created_at', $year)->whereMonth('created_at', $month)->sum('qty')
        + MemberSale::whereYear('created_at', $year)->whereMonth('created_at', $month)->sum('qty')
        + Order::where('status', 'confirmed')->whereYear('created_at', $year)->whereMonth('created_at', $month)->sum('qty');

    $avgPrice = Product::avg('purchase_price') ?? 0;
    $shu = $pendapatan - ($totalQty * $avgPrice);

    $ekuitas = max($shu, 0);

    $kop = 'KOPERASI "SISTEM PENJUALAN"';
@endphp

<div class="card shadow-sm">
    <div class="card-body">
        <div class="text-center mb-4">
            <h4 class="mb-1">{{ $kop }}</h4>
            <h5 class="fw-bold">NERACA</h5>
            <p class="text-muted mb-0">Per {{ $namaBulan }} {{ $year }}</p>
            <p class="text-muted small">(Dalam Rupiah)</p>
        </div>

        <div class="row">
            <div class="col-md-6">
                <h6 class="fw-bold bg-light p-2 rounded">ASET</h6>
                <table class="table table-financial table-borderless">
                    <tbody>
                        <tr class="table-secondary">
                            <td colspan="2" class="fw-bold">ASET LANCAR</td>
                        </tr>
                        <tr>
                            <td class="text-indent">Kas</td>
                            <td class="text-end">{{ number_format($kas, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td class="text-indent">Piutang</td>
                            <td class="text-end">{{ number_format($piutang, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td class="text-indent">Persediaan</td>
                            <td class="text-end">{{ number_format($persediaan, 0, ',', '.') }}</td>
                        </tr>
                        <tr class="fw-bold">
                            <td>Jumlah Aset Lancar</td>
                            <td class="text-end border-bottom-double">{{ number_format($totalAset, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td colspan="2" style="height: 10px;"></td>
                        </tr>
                        <tr>
                            <td colspan="2" class="table-secondary fw-bold">ASET TETAP</td>
                        </tr>
                        <tr>
                            <td class="text-indent text-muted fst-italic" colspan="2">Belum Tersedia</td>
                        </tr>
                        <tr>
                            <td style="height: 10px;" colspan="2"></td>
                        </tr>
                        <tr class="fw-bold" style="font-size: 1.05em;">
                            <td>TOTAL ASET</td>
                            <td class="text-end border-bottom-double">{{ number_format($totalAset, 0, ',', '.') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="col-md-6">
                <h6 class="fw-bold bg-light p-2 rounded">KEWAJIBAN DAN EKUITAS</h6>
                <table class="table table-financial table-borderless">
                    <tbody>
                        <tr class="table-secondary">
                            <td colspan="2" class="fw-bold">KEWAJIBAN</td>
                        </tr>
                        <tr>
                            <td class="text-indent text-muted fst-italic" colspan="2">Belum Tersedia</td>
                        </tr>
                        <tr class="fw-bold">
                            <td>Jumlah Kewajiban</td>
                            <td class="text-end border-bottom-double">{{ number_format($kewajiban, 0, ',', '.') }}</td>
                        </tr>

                        <tr>
                            <td colspan="2" style="height: 10px;"></td>
                        </tr>

                        <tr class="table-secondary">
                            <td colspan="2" class="fw-bold">EKUITAS</td>
                        </tr>
                        <tr>
                            <td class="text-indent">Modal</td>
                            <td class="text-end">0</td>
                        </tr>
                        <tr>
                            <td class="text-indent">Sisa Hasil Usaha</td>
                            <td class="text-end">{{ number_format($ekuitas, 0, ',', '.') }}</td>
                        </tr>
                        <tr class="fw-bold">
                            <td>Jumlah Ekuitas</td>
                            <td class="text-end border-bottom-double">{{ number_format($ekuitas, 0, ',', '.') }}</td>
                        </tr>

                        <tr>
                            <td style="height: 10px;"></td>
                        </tr>
                        <tr class="fw-bold" style="font-size: 1.05em;">
                            <td>TOTAL KEWAJIBAN & EKUITAS</td>
                            <td class="text-end border-bottom-double">{{ number_format($kewajiban + $ekuitas, 0, ',', '.') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        @if($persediaan > 0)
        <div class="mt-4">
            <h6 class="fw-bold mb-3">Rincian Persediaan</h6>
            <table class="table table-bordered table-sm">
                <thead class="table-primary">
                    <tr>
                        <th>Produk</th>
                        <th class="text-center">Stok</th>
                        <th class="text-end">Harga Beli</th>
                        <th class="text-end">Nilai</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach(Product::where('stock', '>', 0)->get() as $p)
                    <tr>
                        <td>{{ $p->name }}</td>
                        <td class="text-center">{{ $p->stock }}</td>
                        <td class="text-end">{{ number_format($p->purchase_price, 0, ',', '.') }}</td>
                        <td class="text-end">{{ number_format($p->stock * $p->purchase_price, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="fw-bold">
                    <tr>
                        <td colspan="3" class="text-end">Total</td>
                        <td class="text-end">{{ number_format($persediaan, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
        @endif

        <div class="mt-4 row">
            <div class="col-md-4 text-center">
                <p class="mb-5">Dibuat oleh,</p>
                <p class="fw-bold">{{ auth()->user()->name }}</p>
                <p class="small text-muted">Admin</p>
            </div>
        </div>
    </div>
</div>
