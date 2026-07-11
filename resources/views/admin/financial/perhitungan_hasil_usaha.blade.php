@php
    use Illuminate\Support\Facades\DB;
    use App\Models\SupplierSale;
    use App\Models\MemberSale;
    use App\Models\Order;
    use App\Models\StockIn;
    use App\Models\Product;
    use App\Models\Payment;

    // === PENDAPATAN ===
    $supplierSales = SupplierSale::whereYear('created_at', $year)
        ->whereMonth('created_at', $month)->sum('total');
    $memberSales = MemberSale::whereYear('created_at', $year)
        ->whereMonth('created_at', $month)->sum('total');
    $orderSales = Order::where('status', 'confirmed')
        ->whereYear('created_at', $year)->whereMonth('created_at', $month)->sum('total');

    $totalPendapatan = $supplierSales + $memberSales + $orderSales;

    // === BEBAN POKOK PENJUALAN ===
    $totalQty = SupplierSale::whereYear('created_at', $year)
        ->whereMonth('created_at', $month)->sum('qty')
        + MemberSale::whereYear('created_at', $year)
        ->whereMonth('created_at', $month)->sum('qty')
        + Order::where('status', 'confirmed')
        ->whereYear('created_at', $year)->whereMonth('created_at', $month)->sum('qty');

    $avgPurchasePrice = Product::avg('purchase_price') ?? 0;
    $bebanPokok = $totalQty * $avgPurchasePrice;

    // === BEBAN USAHA (belum ada data, placeholder) ===
    $bebanUsaha = 0;

    // === SHU ===
    $shuKotor = $totalPendapatan - $bebanPokok;
    $shuBersih = $shuKotor - $bebanUsaha;

    // Detail per produk
    $semuaProduk = Product::all();
    $detailProduk = collect();

    foreach ($semuaProduk as $p) {
        $qtyWarung = SupplierSale::where('product_id', $p->id)
            ->whereYear('created_at', $year)->whereMonth('created_at', $month)->sum('qty');
        $totalWarung = SupplierSale::where('product_id', $p->id)
            ->whereYear('created_at', $year)->whereMonth('created_at', $month)->sum('total');

        $qtyAnggota = MemberSale::where('product_id', $p->id)
            ->whereYear('created_at', $year)->whereMonth('created_at', $month)->sum('qty');
        $totalAnggota = MemberSale::where('product_id', $p->id)
            ->whereYear('created_at', $year)->whereMonth('created_at', $month)->sum('total');

        $qtyOnline = Order::where('product_id', $p->id)->where('status', 'confirmed')
            ->whereYear('created_at', $year)->whereMonth('created_at', $month)->sum('qty');
        $totalOnline = Order::where('product_id', $p->id)->where('status', 'confirmed')
            ->whereYear('created_at', $year)->whereMonth('created_at', $month)->sum('total');

        $totalQtyP = $qtyWarung + $qtyAnggota + $qtyOnline;
        $totalRevenueP = $totalWarung + $totalAnggota + $totalOnline;
        $hppP = $totalQtyP * $p->purchase_price;
        $labaP = $totalRevenueP - $hppP;

        if ($totalQtyP > 0) {
            $detailProduk->push((object)[
                'name' => $p->name,
                'total_qty' => $totalQtyP,
                'total_revenue' => $totalRevenueP,
                'hpp' => $hppP,
                'laba' => $labaP,
            ]);
        }
    }

    $kop = 'KOPERASI "SISTEM PENJUALAN"';
@endphp

<div class="card shadow-sm">
    <div class="card-body">
        <div class="text-center mb-4">
            <h4 class="mb-1">{{ $kop }}</h4>
            <h5 class="fw-bold">PERHITUNGAN HASIL USAHA</h5>
            <p class="text-muted mb-0">Untuk Periode {{ $namaBulan }} {{ $year }}</p>
            <p class="text-muted small">(Dalam Rupiah)</p>
        </div>

        <table class="table table-financial table-borderless">
            <thead class="table-light">
                <tr>
                    <th width="60%">Uraian</th>
                    <th width="20%" class="text-end">Jumlah</th>
                    <th width="20%" class="text-end">Total</th>
                </tr>
            </thead>
            <tbody>
                <tr class="table-secondary">
                    <td colspan="3" class="fw-bold">PENDAPATAN USAHA</td>
                </tr>
                <tr>
                    <td class="text-indent">Penjualan ke Warung</td>
                    <td class="text-end">{{ number_format($supplierSales, 0, ',', '.') }}</td>
                    <td class="text-end"></td>
                </tr>
                <tr>
                    <td class="text-indent">Penjualan ke Anggota</td>
                    <td class="text-end">{{ number_format($memberSales, 0, ',', '.') }}</td>
                    <td class="text-end"></td>
                </tr>
                <tr>
                    <td class="text-indent">Penjualan Online</td>
                    <td class="text-end">{{ number_format($orderSales, 0, ',', '.') }}</td>
                    <td class="text-end"></td>
                </tr>
                <tr class="fw-bold">
                    <td>Jumlah Pendapatan Usaha</td>
                    <td class="text-end"></td>
                    <td class="text-end border-bottom-double">{{ number_format($totalPendapatan, 0, ',', '.') }}</td>
                </tr>

                <tr><td colspan="3" style="height: 10px;"></td></tr>

                <tr class="table-secondary">
                    <td colspan="3" class="fw-bold">BEBAN POKOK PENJUALAN</td>
                </tr>
                <tr>
                    <td class="text-indent">Persediaan Awal</td>
                    <td class="text-end">0</td>
                    <td class="text-end"></td>
                </tr>
                <tr>
                    <td class="text-indent">Pembelian Stok</td>
                    <td class="text-end">{{ number_format($bebanPokok, 0, ',', '.') }}</td>
                    <td class="text-end"></td>
                </tr>
                <tr>
                    <td class="text-indent">Persediaan Akhir</td>
                    <td class="text-end">0</td>
                    <td class="text-end"></td>
                </tr>
                <tr class="fw-bold">
                    <td>Jumlah Beban Pokok Penjualan</td>
                    <td class="text-end"></td>
                    <td class="text-end border-bottom-double">({{ number_format($bebanPokok, 0, ',', '.') }})</td>
                </tr>

                <tr><td colspan="3" style="height: 10px;"></td></tr>

                <tr class="fw-bold">
                    <td>SISA HASIL USAHA KOTOR</td>
                    <td class="text-end"></td>
                    <td class="text-end" style="font-size: 1.1em;">{{ number_format($shuKotor, 0, ',', '.') }}</td>
                </tr>

                <tr><td colspan="3" style="height: 10px;"></td></tr>

                <tr class="table-secondary">
                    <td colspan="3" class="fw-bold">BEBAN USAHA</td>
                </tr>
                <tr>
                    <td class="text-indent">Beban Operasional</td>
                    <td class="text-end">{{ number_format($bebanUsaha, 0, ',', '.') }}</td>
                    <td class="text-end"></td>
                </tr>
                <tr class="fw-bold">
                    <td>Jumlah Beban Usaha</td>
                    <td class="text-end"></td>
                    <td class="text-end border-bottom-double">({{ number_format($bebanUsaha, 0, ',', '.') }})</td>
                </tr>

                <tr><td colspan="3" style="height: 10px;"></td></tr>

                <tr class="fw-bold" style="font-size: 1.1em;">
                    <td>SISA HASIL USAHA BERSIH</td>
                    <td class="text-end"></td>
                    <td class="text-end border-bottom-double">{{ number_format($shuBersih, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>

        @if($detailProduk->count() > 0)
        <div class="mt-5">
            <h6 class="fw-bold mb-3">Rincian Perhitungan Hasil Usaha per Produk</h6>
            <table class="table table-bordered table-sm">
                <thead class="table-primary">
                    <tr>
                        <th>Produk</th>
                        <th class="text-center">Qty Terjual</th>
                        <th class="text-end">Pendapatan</th>
                        <th class="text-end">HPP</th>
                        <th class="text-end">Laba/(Rugi)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($detailProduk as $p)
                    <tr>
                        <td>{{ $p->name }}</td>
                        <td class="text-center">{{ $p->total_qty }}</td>
                        <td class="text-end">{{ number_format($p->total_revenue, 0, ',', '.') }}</td>
                        <td class="text-end">{{ number_format($p->hpp, 0, ',', '.') }}</td>
                        <td class="text-end fw-semibold {{ $p->laba < 0 ? 'text-danger' : '' }}">
                            {{ number_format($p->laba, 0, ',', '.') }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="fw-bold">
                    <tr>
                        <td>Total</td>
                        <td class="text-center">{{ $detailProduk->sum('total_qty') }}</td>
                        <td class="text-end">{{ number_format($detailProduk->sum('total_revenue'), 0, ',', '.') }}</td>
                        <td class="text-end">{{ number_format($detailProduk->sum('hpp'), 0, ',', '.') }}</td>
                        <td class="text-end">{{ number_format($detailProduk->sum('laba'), 0, ',', '.') }}</td>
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
