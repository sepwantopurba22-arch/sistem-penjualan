<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockIn;
use App\Models\SupplierSale;
use App\Models\MemberSale;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FinancialReportController extends Controller
{
    public function index(Request $request)
    {
        $month = $request->input('month', date('m'));
        $year = $request->input('year', date('Y'));

        $period = $year . '-' . str_pad($month, 2, '0', STR_PAD_LEFT);

        $data = [
            'period' => $period,
            'month' => $month,
            'year' => $year,
            'report' => $request->input('report', 'perhitungan_hasil_usaha'),
        ];

        return view('admin.financial.index', $data);
    }

    public function perhitunganHasilUsaha(Request $request)
    {
        $month = $request->input('month', date('m'));
        $year = $request->input('year', date('Y'));

        // === PENDAPATAN USAHA ===

        // 1. Penjualan ke Warung (SupplierSales)
        $supplierSales = SupplierSale::whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->select(
                DB::raw('SUM(total) as total_pendapatan'),
                DB::raw('SUM(qty) as total_qty')
            )
            ->first();

        // 2. Penjualan ke Anggota (MemberSales)
        $memberSales = MemberSale::whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->select(
                DB::raw('SUM(total) as total_pendapatan'),
                DB::raw('SUM(qty) as total_qty')
            )
            ->first();

        // 3. Penjualan Online via Order (confirmed)
        $orderSales = Order::where('status', 'confirmed')
            ->whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->select(
                DB::raw('SUM(total) as total_pendapatan'),
                DB::raw('SUM(qty) as total_qty')
            )
            ->first();

        $totalPendapatan = ($supplierSales->total_pendapatan ?? 0)
            + ($memberSales->total_pendapatan ?? 0)
            + ($orderSales->total_pendapatan ?? 0);

        // === BEBAN POKOK PENJUALAN ===

        // HPP = qty terjual * harga beli rata-rata per produk
        $totalQty = ($supplierSales->total_qty ?? 0)
            + ($memberSales->total_qty ?? 0)
            + ($orderSales->total_qty ?? 0);

        // Ambil rata-rata harga beli dari stock_ins + produk
        $avgPurchasePrice = Product::avg('purchase_price') ?? 0;
        $bebanPokok = $totalQty * $avgPurchasePrice;

        // Alternatif: HPP dari stock_ins periode ini
        $stockInPeriod = StockIn::whereYear('date', $year)
            ->whereMonth('date', $month)
            ->select(DB::raw('SUM(qty * price) as total_pembelian'))
            ->first();
        $totalPembelian = $stockInPeriod->total_pembelian ?? 0;

        // === BEBAN USAHA (estimasi dari aktivitas) ===
        // Tidak ada data beban operasional di sistem, gunakan 0
        // Bisa ditambahkan tabel baru untuk beban usaha nantinya
        $bebanUsaha = 0;

        // === SHU / LABA BERSIH ===
        $shuKotor = $totalPendapatan - $bebanPokok;
        $shuBersih = $shuKotor - $bebanUsaha;

        // === DETAIL PER PRODUK ===
        $detailProduk = Product::withCount([
            'supplierSales as qty_warung' => function ($q) use ($year, $month) {
                $q->whereYear('created_at', $year)->whereMonth('created_at', $month);
            },
            'supplierSales as total_warung' => function ($q) use ($year, $month) {
                $q->whereYear('created_at', $year)->whereMonth('created_at', $month)
                  ->select(DB::raw('COALESCE(SUM(total), 0)'));
            },
            'memberSales as qty_anggota' => function ($q) use ($year, $month) {
                $q->whereYear('created_at', $year)->whereMonth('created_at', $month);
            },
            'memberSales as total_anggota' => function ($q) use ($year, $month) {
                $q->whereYear('created_at', $year)->whereMonth('created_at', $month)
                  ->select(DB::raw('COALESCE(SUM(total), 0)'));
            },
            'orders as qty_online' => function ($q) use ($year, $month) {
                $q->where('status', 'confirmed')
                  ->whereYear('created_at', $year)->whereMonth('created_at', $month);
            },
            'orders as total_online' => function ($q) use ($year, $month) {
                $q->where('status', 'confirmed')
                  ->whereYear('created_at', $year)->whereMonth('created_at', $month)
                  ->select(DB::raw('COALESCE(SUM(total), 0)'));
            },
        ])->get();

        $detailProduk->each(function ($p) {
            $totalQtyProduk = ($p->qty_warung ?? 0) + ($p->qty_anggota ?? 0) + ($p->qty_online ?? 0);
            $totalRevenueProduk = ($p->total_warung ?? 0) + ($p->total_anggota ?? 0) + ($p->total_online ?? 0);
            $p->total_qty = $totalQtyProduk;
            $p->total_revenue = $totalRevenueProduk;
            $p->hpp = $totalQtyProduk * $p->purchase_price;
            $p->laba = $totalRevenueProduk - $p->hpp;
        });

        return response()->json([
            'totalPendapatan' => $totalPendapatan,
            'totalPembelian' => $totalPembelian,
            'supplierSales' => $supplierSales->total_pendapatan ?? 0,
            'memberSales' => $memberSales->total_pendapatan ?? 0,
            'orderSales' => $orderSales->total_pendapatan ?? 0,
            'bebanPokok' => $bebanPokok,
            'shuKotor' => $shuKotor,
            'bebanUsaha' => $bebanUsaha,
            'shuBersih' => $shuBersih,
            'detailProduk' => $detailProduk,
        ]);
    }

    public function neraca(Request $request)
    {
        $month = $request->input('month', date('m'));
        $year = $request->input('year', date('Y'));

        // === ASET ===

        // Kas: pembayaran yang sudah terverifikasi
        $kas = Payment::where('status', 'verified')
            ->whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->sum('amount');

        // Piutang: transaksi confirmed tapi belum dibayar
        $piutang = Transaction::where('status', 'confirmed')
            ->whereDoesntHave('payment', function ($q) {
                $q->where('status', 'verified');
            })
            ->sum('total');

        // Persediaan: stock * harga beli
        $persediaan = Product::select(DB::raw('SUM(stock * purchase_price) as total'))->first()->total ?? 0;

        $totalAset = $kas + $piutang + $persediaan;

        // === KEWAJIBAN ===
        // (Tidak ada data utang di sistem saat ini)
        $kewajiban = 0;

        // === EKUITAS ===
        // Modal awal = total aset (sederhana)
        // SHU berjalan dari laporan laba-rugi
        $pendapatan = SupplierSale::whereYear('created_at', $year)
            ->whereMonth('created_at', $month)->sum('total')
            + MemberSale::whereYear('created_at', $year)
            ->whereMonth('created_at', $month)->sum('total')
            + Order::where('status', 'confirmed')
            ->whereYear('created_at', $year)
            ->whereMonth('created_at', $month)->sum('total');

        $totalQty = SupplierSale::whereYear('created_at', $year)
            ->whereMonth('created_at', $month)->sum('qty')
            + MemberSale::whereYear('created_at', $year)
            ->whereMonth('created_at', $month)->sum('qty')
            + Order::where('status', 'confirmed')
            ->whereYear('created_at', $year)
            ->whereMonth('created_at', $month)->sum('qty');

        $avgPrice = Product::avg('purchase_price') ?? 0;
        $hpp = $totalQty * $avgPrice;
        $shu = $pendapatan - $hpp;

        $ekuitas = $shu > 0 ? $shu : 0;

        $totalKewajibanEkuitas = $kewajiban + $ekuitas;

        return response()->json([
            'kas' => $kas,
            'piutang' => $piutang,
            'persediaan' => $persediaan,
            'totalAset' => $totalAset,
            'kewajiban' => $kewajiban,
            'ekuitas' => $ekuitas,
            'totalKewajibanEkuitas' => $totalKewajibanEkuitas,
            'detailProduk' => Product::withSum('stockIns as total_stock_in_value', DB::raw('stock * purchase_price'))
                ->get()
                ->map(function ($p) {
                    return [
                        'nama' => $p->name,
                        'stock' => $p->stock,
                        'harga_beli' => $p->purchase_price,
                        'total_nilai' => $p->stock * $p->purchase_price,
                    ];
                }),
        ]);
    }

    public function arusKas(Request $request)
    {
        $month = $request->input('month', date('m'));
        $year = $request->input('year', date('Y'));

        // Arus Kas Masuk: pembayaran terverifikasi
        $kasMasuk = Payment::where('status', 'verified')
            ->whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->sum('amount');

        // Arus Kas Keluar: pembelian stok
        $kasKeluar = StockIn::whereYear('date', $year)
            ->whereMonth('date', $month)
            ->select(DB::raw('SUM(qty * price) as total'))
            ->first()->total ?? 0;

        $arusKasBersih = $kasMasuk - $kasKeluar;

        // Detail penerimaan per metode
        $penerimaan = Payment::where('status', 'verified')
            ->whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->select('payment_method', DB::raw('SUM(amount) as total'))
            ->groupBy('payment_method')
            ->get();

        // Detail pengeluaran
        $pengeluaranStok = StockIn::whereYear('date', $year)
            ->whereMonth('date', $month)
            ->with('product')
            ->get()
            ->groupBy(function ($item) {
                return $item->product->name ?? 'Produk Lain';
            })
            ->map(function ($items) {
                return [
                    'produk' => $items->first()->product->name ?? 'Produk Lain',
                    'qty' => $items->sum('qty'),
                    'total' => $items->sum(function ($i) { return $i->qty * $i->price; }),
                ];
            })->values();

        return response()->json([
            'kasMasuk' => $kasMasuk,
            'kasKeluar' => $kasKeluar,
            'arusKasBersih' => $arusKasBersih,
            'penerimaan' => $penerimaan,
            'pengeluaranStok' => $pengeluaranStok,
        ]);
    }
}
