<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use OpenSpout\Common\Entity\Cell;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Common\Entity\Style\Style;
use OpenSpout\Common\Entity\Style\Border;
use OpenSpout\Writer\XLSX\Options as XlsxOptions;
use OpenSpout\Writer\XLSX\Writer;

class ProductReportController extends Controller
{
    private function getDailyOrders($startDate, $endDate)
    {
        return Order::with('product', 'user', 'payment', 'transaction.payment')
            ->where('status', 'confirmed')
            ->where(function ($q) {
                $q->whereHas('payment', function ($p) {
                    $p->where('status', 'verified');
                })->orWhereHas('transaction.payment', function ($p) {
                    $p->where('status', 'verified');
                });
            })
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)
            ->latest('created_at')
            ->get();
    }

    private function getAllProducts()
    {
        $paidOrderIds = Order::where('status', 'confirmed')
            ->where(function ($q) {
                $q->whereHas('payment', function ($p) {
                    $p->where('status', 'verified');
                })->orWhereHas('transaction.payment', function ($p) {
                    $p->where('status', 'verified');
                });
            })
            ->pluck('id');

        return Product::leftJoin('orders', function ($join) use ($paidOrderIds) {
                $join->on('products.id', '=', 'orders.product_id')
                     ->whereIn('orders.id', $paidOrderIds);
            })
            ->leftJoin('payments', function ($join) {
                $join->on('orders.id', '=', 'payments.order_id')
                     ->where('payments.status', '=', 'verified');
            })
            ->select([
                'products.*',
                DB::raw('COALESCE(SUM(orders.qty), 0) as total_sold'),
                DB::raw('COALESCE(SUM(orders.total), 0) as total_revenue'),
                DB::raw('COALESCE(SUM(CASE WHEN payments.payment_method = \'cash\' THEN orders.total ELSE 0 END), 0) as cash_total'),
                DB::raw('COALESCE(SUM(CASE WHEN payments.payment_method = \'transfer\' THEN orders.total ELSE 0 END), 0) as transfer_total'),
                DB::raw('COALESCE(SUM(CASE WHEN payments.payment_method = \'qris\' THEN orders.total ELSE 0 END), 0) as qris_total'),
                DB::raw('COALESCE(SUM(CASE WHEN payments.payment_method = \'edc\' THEN orders.total ELSE 0 END), 0) as edc_total'),
            ])
            ->groupBy('products.id', 'products.name', 'products.unit', 'products.purchase_price', 'products.selling_price', 'products.stock', 'products.created_at', 'products.updated_at', 'products.created_by', 'products.updated_by')
            ->havingRaw('SUM(orders.qty) > 0')
            ->latest('products.created_at')
            ->get();
    }

    private function makeCell($value, ?Style $style = null): Cell
    {
        $defaultStyle = (new Style())
            ->setFontSize(10)
            ->setFontName('Arial');

        return Cell::fromValue($value, $style ?? $defaultStyle);
    }

    private function styleHeader(): Style
    {
        return (new Style())
            ->setFontBold()
            ->setFontSize(11)
            ->setFontName('Arial')
            ->setFontColor('#000000');
    }

    private function styleTitle(): Style
    {
        return (new Style())
            ->setFontBold()
            ->setFontSize(14)
            ->setFontName('Arial');
    }

    private function styleSubtitle(): Style
    {
        return (new Style())
            ->setFontSize(11)
            ->setFontName('Arial')
            ->setFontColor('#666666');
    }

    private function styleTotal(): Style
    {
        return (new Style())
            ->setFontBold()
            ->setFontSize(11)
            ->setFontName('Arial');
    }

    private function styleRow(int $index): Style
    {
        return (new Style())
            ->setFontSize(10)
            ->setFontName('Arial');
    }

    private function styleSummaryLabel(): Style
    {
        return (new Style())
            ->setFontBold()
            ->setFontSize(10)
            ->setFontName('Arial')
            ->setFontColor('#666666');
    }

    private function styleSummaryValue(): Style
    {
        return (new Style())
            ->setFontBold()
            ->setFontSize(11)
            ->setFontName('Arial');
    }

    public function index(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::today()->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::today()->format('Y-m-d'));

        $orders = $this->getDailyOrders($startDate, $endDate);
        $groupedOrders = $orders->groupBy(fn ($order) => $order->created_at->format('Y-m-d'));
        $totalSold = $orders->sum('qty');
        $totalRevenue = $orders->sum('total');

        return view('products.report-daily', compact(
            'orders', 'groupedOrders', 'startDate', 'endDate', 'totalSold', 'totalRevenue'
        ));
    }

    public function all(Request $request)
    {
        $products = $this->getAllProducts();
        $totalProducts = $products->count();
        $totalStock = $products->sum('stock');
        $totalSold = $products->sum('total_sold');
        $totalRevenue = $products->sum('total_revenue');
        $totalCash = $products->sum('cash_total');
        $totalTransfer = $products->sum('transfer_total');
        $totalQris = $products->sum('qris_total');
        $totalEdc = $products->sum('edc_total');

        return view('products.report', compact(
            'products', 'totalProducts', 'totalStock', 'totalSold', 'totalRevenue',
            'totalCash', 'totalTransfer', 'totalQris', 'totalEdc'
        ));
    }

    public function exportDailyPdf(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::today()->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::today()->format('Y-m-d'));

        $orders = $this->getDailyOrders($startDate, $endDate);
        $groupedOrders = $orders->groupBy(fn ($order) => $order->created_at->format('Y-m-d'));
        $totalSold = $orders->sum('qty');
        $totalRevenue = $orders->sum('total');

        $pdf = Pdf::loadView('products.pdf.daily', compact(
            'orders', 'groupedOrders', 'startDate', 'endDate', 'totalSold', 'totalRevenue'
        ))->setPaper('a4', 'landscape');

        return $pdf->download('Laporan_Produk_Harian_' . $startDate . '_' . $endDate . '.pdf');
    }

    public function exportDailyExcel(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::today()->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::today()->format('Y-m-d'));
        $orders = $this->getDailyOrders($startDate, $endDate);
        $groupedOrders = $orders->groupBy(fn ($order) => $order->created_at->format('Y-m-d'));
        $totalSold = $orders->sum('qty');
        $totalRevenue = $orders->sum('total');

        $filename = 'Laporan_Produk_Harian_' . $startDate . '_' . $endDate . '.xlsx';
        $tempPath = tempnam(sys_get_temp_dir(), 'xlsx_') . '.xlsx';

        $writer = new Writer(new XlsxOptions());
        $writer->openToFile($tempPath);

        $sheet = $writer->getCurrentSheet();
        $sheet->setName('Laporan Harian');

        $title = $this->styleTitle();
        $subtitle = $this->styleSubtitle();
        $header = $this->styleHeader();
        $total = $this->styleTotal();
        $dateHeader = (new Style())->setFontBold()->setFontSize(12)->setFontName('Arial');

        $writer->addRow(new Row([$this->makeCell('LAPORAN PRODUK HARIAN', $title)]));
        $writer->addRow(new Row([$this->makeCell('Periode: ' . Carbon::parse($startDate)->format('d/m/Y') . ' - ' . Carbon::parse($endDate)->format('d/m/Y'), $subtitle)]));
        $writer->addRow(new Row([$this->makeCell('')]));

        $writer->addRow(new Row([
            $this->makeCell('Total Terjual:', $subtitle),
            $this->makeCell($totalSold . ' unit', $subtitle),
            $this->makeCell(''),
            $this->makeCell('Total Pendapatan:', $subtitle),
            $this->makeCell('Rp ' . number_format($totalRevenue, 0, ',', '.'), $subtitle),
        ]));
        $writer->addRow(new Row([$this->makeCell('')]));

        $headers = ['No', 'Waktu', 'Produk', 'Pelanggan', 'Qty', 'Harga', 'Total', 'Metode Bayar'];

        if ($groupedOrders->count()) {
            foreach ($groupedOrders as $date => $dayOrders) {
                $dateLabel = Carbon::parse($date)->format('d F Y') . ' (' . $dayOrders->count() . ' transaksi)';
                $writer->addRow(new Row([
                    $this->makeCell($dateLabel, $dateHeader),
                    $this->makeCell('', $dateHeader),
                    $this->makeCell('', $dateHeader),
                    $this->makeCell('', $dateHeader),
                    $this->makeCell('', $dateHeader),
                    $this->makeCell('', $dateHeader),
                    $this->makeCell('Rp ' . number_format($dayOrders->sum('total'), 0, ',', '.'), $dateHeader),
                    $this->makeCell('', $dateHeader),
                ]));

                $writer->addRow(new Row(array_map(fn ($h) => $this->makeCell($h, $header), $headers)));

                $no = 1;
                foreach ($dayOrders as $order) {
                    $paymentMethod = '-';
                    if ($order->payment) {
                        $paymentMethod = strtoupper($order->payment->payment_method);
                    } elseif ($order->transaction && $order->transaction->payment) {
                        $paymentMethod = strtoupper($order->transaction->payment->payment_method);
                    }

                    $s = $this->styleRow($no);
                    $writer->addRow(new Row([
                        $this->makeCell($no++, $s),
                        $this->makeCell($order->created_at->format('H:i'), $s),
                        $this->makeCell($order->product_name ?? ($order->product->name ?? '-'), $s),
                        $this->makeCell($order->user->name ?? '-', $s),
                        $this->makeCell($order->qty, $s),
                        $this->makeCell('Rp ' . number_format($order->price, 0, ',', '.'), $s),
                        $this->makeCell('Rp ' . number_format($order->total, 0, ',', '.'), $s),
                        $this->makeCell($paymentMethod, $s),
                    ]));
                }

                $writer->addRow(new Row([
                    $this->makeCell('', $total),
                    $this->makeCell('', $total),
                    $this->makeCell('', $total),
                    $this->makeCell('Total', $total),
                    $this->makeCell($dayOrders->sum('qty'), $total),
                    $this->makeCell('', $total),
                    $this->makeCell('Rp ' . number_format($dayOrders->sum('total'), 0, ',', '.'), $total),
                    $this->makeCell('', $total),
                ]));
                $writer->addRow(new Row([$this->makeCell('')]));
            }
        }

        $writer->addRow(new Row([
            $this->makeCell('Dicetak pada: ' . now()->format('d/m/Y H:i:s') . ' | Sistem Penjualan', $subtitle),
        ]));

        $sheet->setColumnWidth(6, 0);
        $sheet->setColumnWidth(12, 1);
        $sheet->setColumnWidth(30, 2);
        $sheet->setColumnWidth(20, 3);
        $sheet->setColumnWidth(8, 4);
        $sheet->setColumnWidth(15, 5);
        $sheet->setColumnWidth(18, 6);
        $sheet->setColumnWidth(14, 7);

        $writer->close();

        return response()->download($tempPath, $filename)->deleteFileAfterSend(true);
    }

    public function exportAllPdf()
    {
        $products = $this->getAllProducts();
        $totalProducts = $products->count();
        $totalStock = $products->sum('stock');
        $totalSold = $products->sum('total_sold');
        $totalRevenue = $products->sum('total_revenue');
        $totalCash = $products->sum('cash_total');
        $totalTransfer = $products->sum('transfer_total');
        $totalQris = $products->sum('qris_total');
        $totalEdc = $products->sum('edc_total');

        $pdf = Pdf::loadView('products.pdf.all', compact(
            'products', 'totalProducts', 'totalStock', 'totalSold', 'totalRevenue',
            'totalCash', 'totalTransfer', 'totalQris', 'totalEdc'
        ))->setPaper('a4', 'landscape');

        return $pdf->download('Laporan_Keseluruhan_Produk_' . now()->format('Y-m-d') . '.pdf');
    }

    public function exportAllExcel()
    {
        $products = $this->getAllProducts();

        $totalProducts = $products->count();
        $totalStock = $products->sum('stock');
        $totalSold = $products->sum('total_sold');
        $totalRevenue = $products->sum('total_revenue');
        $totalCash = $products->sum('cash_total');
        $totalTransfer = $products->sum('transfer_total');
        $totalQris = $products->sum('qris_total');
        $totalEdc = $products->sum('edc_total');

        $filename = 'Laporan_Keseluruhan_Produk_' . now()->format('Y-m-d') . '.xlsx';
        $tempPath = tempnam(sys_get_temp_dir(), 'xlsx_') . '.xlsx';

        $writer = new Writer(new XlsxOptions());
        $writer->openToFile($tempPath);

        $sheet = $writer->getCurrentSheet();
        $sheet->setName('Laporan Keseluruhan');

        $title = $this->styleTitle();
        $subtitle = $this->styleSubtitle();
        $header = $this->styleHeader();
        $total = $this->styleTotal();
        $summaryLabel = $this->styleSummaryLabel();
        $summaryValue = $this->styleSummaryValue();

        $writer->addRow(new Row([$this->makeCell('LAPORAN KESELURUHAN PRODUK', $title)]));
        $writer->addRow(new Row([$this->makeCell('Semua Data Penjualan (Produk yang Sudah Dibayar)', $subtitle)]));
        $writer->addRow(new Row([$this->makeCell('')]));

        $writer->addRow(new Row([
            $this->makeCell('Total Produk', $summaryLabel),
            $this->makeCell('Total Stok', $summaryLabel),
            $this->makeCell('Total Terjual', $summaryLabel),
            $this->makeCell('Total Pendapatan', $summaryLabel),
            $this->makeCell('', $summaryLabel),
            $this->makeCell('', $summaryLabel),
        ]));
        $writer->addRow(new Row([
            $this->makeCell($totalProducts, $summaryValue),
            $this->makeCell($totalStock . ' unit', $summaryValue),
            $this->makeCell($totalSold . ' unit', $summaryValue),
            $this->makeCell('Rp ' . number_format($totalRevenue, 0, ',', '.'), $summaryValue),
            $this->makeCell('', $summaryValue),
            $this->makeCell('', $summaryValue),
        ]));
        $writer->addRow(new Row([$this->makeCell('')]));

        $writer->addRow(new Row([
            $this->makeCell('Tunai', $summaryLabel),
            $this->makeCell('Transfer', $summaryLabel),
            $this->makeCell('QRIS', $summaryLabel),
            $this->makeCell('EDC', $summaryLabel),
            $this->makeCell('', $summaryLabel),
            $this->makeCell('', $summaryLabel),
        ]));
        $writer->addRow(new Row([
            $this->makeCell('Rp ' . number_format($totalCash, 0, ',', '.'), $summaryValue),
            $this->makeCell('Rp ' . number_format($totalTransfer, 0, ',', '.'), $summaryValue),
            $this->makeCell('Rp ' . number_format($totalQris, 0, ',', '.'), $summaryValue),
            $this->makeCell('Rp ' . number_format($totalEdc, 0, ',', '.'), $summaryValue),
            $this->makeCell('', $summaryValue),
            $this->makeCell('', $summaryValue),
        ]));
        $writer->addRow(new Row([$this->makeCell('')]));

        $headers = ['No', 'Nama Produk', 'Satuan', 'H. Beli', 'H. Jual', 'Stok', 'Jual', 'Tunai', 'Transfer', 'QRIS', 'EDC', 'Total'];
        $writer->addRow(new Row(array_map(fn ($h) => $this->makeCell($h, $header), $headers)));

        $no = 1;
        foreach ($products as $product) {
            $s = $this->styleRow($no);
            $cashCell = $product->cash_total > 0 ? 'Rp ' . number_format($product->cash_total, 0, ',', '.') : '-';
            $transferCell = $product->transfer_total > 0 ? 'Rp ' . number_format($product->transfer_total, 0, ',', '.') : '-';
            $qrisCell = $product->qris_total > 0 ? 'Rp ' . number_format($product->qris_total, 0, ',', '.') : '-';
            $edcCell = $product->edc_total > 0 ? 'Rp ' . number_format($product->edc_total, 0, ',', '.') : '-';

            $writer->addRow(new Row([
                $this->makeCell($no++, $s),
                $this->makeCell($product->name, $s),
                $this->makeCell($product->unit, $s),
                $this->makeCell('Rp ' . number_format($product->purchase_price, 0, ',', '.'), $s),
                $this->makeCell('Rp ' . number_format($product->selling_price, 0, ',', '.'), $s),
                $this->makeCell($product->stock, $s),
                $this->makeCell($product->total_sold, $s),
                $this->makeCell($cashCell, $s),
                $this->makeCell($transferCell, $s),
                $this->makeCell($qrisCell, $s),
                $this->makeCell($edcCell, $s),
                $this->makeCell('Rp ' . number_format($product->total_revenue, 0, ',', '.'), $s),
            ]));
        }

        $writer->addRow(new Row([$this->makeCell('')]));
        $writer->addRow(new Row([
            $this->makeCell('', $total),
            $this->makeCell('', $total),
            $this->makeCell('', $total),
            $this->makeCell('', $total),
            $this->makeCell('', $total),
            $this->makeCell('', $total),
            $this->makeCell('TOTAL', $total),
            $this->makeCell('Rp ' . number_format($totalCash, 0, ',', '.'), $total),
            $this->makeCell('Rp ' . number_format($totalTransfer, 0, ',', '.'), $total),
            $this->makeCell('Rp ' . number_format($totalQris, 0, ',', '.'), $total),
            $this->makeCell('Rp ' . number_format($totalEdc, 0, ',', '.'), $total),
            $this->makeCell('Rp ' . number_format($totalRevenue, 0, ',', '.'), $total),
        ]));

        $writer->addRow(new Row([$this->makeCell('')]));
        $writer->addRow(new Row([
            $this->makeCell('Dicetak pada: ' . now()->format('d/m/Y H:i:s') . ' | Sistem Penjualan', $subtitle),
        ]));

        $sheet->setColumnWidth(6, 0);
        $sheet->setColumnWidth(28, 1);
        $sheet->setColumnWidth(10, 2);
        $sheet->setColumnWidth(14, 3);
        $sheet->setColumnWidth(14, 4);
        $sheet->setColumnWidth(8, 5);
        $sheet->setColumnWidth(10, 6);
        $sheet->setColumnWidth(16, 7);
        $sheet->setColumnWidth(16, 8);
        $sheet->setColumnWidth(14, 9);
        $sheet->setColumnWidth(14, 10);
        $sheet->setColumnWidth(18, 11);

        $writer->close();

        return response()->download($tempPath, $filename)->deleteFileAfterSend(true);
    }
}
