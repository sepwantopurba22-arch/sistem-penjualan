@php
    use Illuminate\Support\Facades\DB;
    use App\Models\Payment;
    use App\Models\StockIn;

    $kasMasuk = Payment::where('status', 'verified')
        ->whereYear('created_at', $year)->whereMonth('created_at', $month)->sum('amount');

    $kasKeluar = StockIn::whereYear('date', $year)->whereMonth('date', $month)
        ->select(DB::raw('SUM(qty * price) as total'))->first()->total ?? 0;

    $arusKasBersih = $kasMasuk - $kasKeluar;

    $penerimaan = Payment::where('status', 'verified')
        ->whereYear('created_at', $year)->whereMonth('created_at', $month)
        ->select('payment_method', DB::raw('SUM(amount) as total'))
        ->groupBy('payment_method')->get();

    $pengeluaranStok = StockIn::with('product')
        ->whereYear('date', $year)->whereMonth('date', $month)
        ->get()
        ->groupBy(fn($i) => $i->product->name ?? 'Produk Lain')
        ->map(fn($items) => [
            'produk' => $items->first()->product->name ?? 'Produk Lain',
            'qty' => $items->sum('qty'),
            'total' => $items->sum(fn($i) => $i->qty * $i->price),
        ])->values();

    $kop = 'KOPERASI "SISTEM PENJUALAN"';
@endphp

<div class="card shadow-sm">
    <div class="card-body">
        <div class="text-center mb-4">
            <h4 class="mb-1">{{ $kop }}</h4>
            <h5 class="fw-bold">LAPORAN ARUS KAS</h5>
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
                <tr class="table-success">
                    <td colspan="3" class="fw-bold">ARUS KAS DARI AKTIVITAS OPERASI</td>
                </tr>

                <tr class="table-secondary">
                    <td colspan="3" class="fw-bold text-indent">Penerimaan Kas</td>
                </tr>

                @forelse($penerimaan as $p)
                <tr>
                    <td class="text-indent-2">Pembayaran {{ ucfirst($p->payment_method) }}</td>
                    <td class="text-end">{{ number_format($p->total, 0, ',', '.') }}</td>
                    <td class="text-end"></td>
                </tr>
                @empty
                <tr>
                    <td class="text-indent-2 text-muted fst-italic" colspan="3">Belum ada penerimaan</td>
                </tr>
                @endforelse

                <tr class="fw-bold">
                    <td>Jumlah Penerimaan Kas</td>
                    <td class="text-end"></td>
                    <td class="text-end border-bottom-double">{{ number_format($kasMasuk, 0, ',', '.') }}</td>
                </tr>

                <tr><td colspan="3" style="height: 10px;"></td></tr>

                <tr class="table-secondary">
                    <td colspan="3" class="fw-bold text-indent">Pengeluaran Kas</td>
                </tr>

                @forelse($pengeluaranStok as $p)
                <tr>
                    <td class="text-indent-2">Pembelian Stok - {{ $p['produk'] }} ({{ $p['qty'] }} unit)</td>
                    <td class="text-end">{{ number_format($p['total'], 0, ',', '.') }}</td>
                    <td class="text-end"></td>
                </tr>
                @empty
                <tr>
                    <td class="text-indent-2 text-muted fst-italic" colspan="3">Belum ada pengeluaran</td>
                </tr>
                @endforelse

                <tr class="fw-bold">
                    <td>Jumlah Pengeluaran Kas</td>
                    <td class="text-end"></td>
                    <td class="text-end border-bottom-double">({{ number_format($kasKeluar, 0, ',', '.') }})</td>
                </tr>

                <tr><td colspan="3" style="height: 10px;"></td></tr>

                <tr class="fw-bold" style="font-size: 1.1em;">
                    <td>ARUS KAS BERSIH DARI AKTIVITAS OPERASI</td>
                    <td class="text-end"></td>
                    <td class="text-end border-bottom-double {{ $arusKasBersih < 0 ? 'text-danger' : '' }}">
                        {{ number_format($arusKasBersih, 0, ',', '.') }}</td>
                </tr>

                <tr><td colspan="3" style="height: 10px;"></td></tr>

                <tr class="table-secondary">
                    <td colspan="3" class="fw-bold">ARUS KAS DARI AKTIVITAS INVESTASI DAN PENDANAAN</td>
                </tr>
                <tr>
                    <td class="text-indent text-muted fst-italic" colspan="3">Belum Tersedia</td>
                </tr>

                <tr><td colspan="3" style="height: 10px;"></td></tr>

                <tr class="fw-bold" style="font-size: 1.1em;">
                    <td>KENAIKAN/(PENURUNAN) BERSIH KAS</td>
                    <td class="text-end"></td>
                    <td class="text-end border-bottom-double {{ $arusKasBersih < 0 ? 'text-danger' : '' }}">
                        {{ number_format($arusKasBersih, 0, ',', '.') }}</td>
                </tr>

                <tr class="fw-bold" style="font-size: 1.1em;">
                    <td>KAS AKHIR PERIODE</td>
                    <td class="text-end"></td>
                    <td class="text-end border-bottom-double">{{ number_format($kasMasuk, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>

        <div class="mt-4 row">
            <div class="col-md-4 text-center">
                <p class="mb-5">Dibuat oleh,</p>
                <p class="fw-bold">{{ auth()->user()->name }}</p>
                <p class="small text-muted">Admin</p>
            </div>
        </div>
    </div>
</div>
