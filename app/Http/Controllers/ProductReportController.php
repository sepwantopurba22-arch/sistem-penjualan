<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $products = Product::leftJoin('orders', function ($join) use ($startDate, $endDate) {
                $join->on('products.id', '=', 'orders.product_id');
                if ($startDate) {
                    $join->where('orders.created_at', '>=', $startDate . ' 00:00:00');
                }
                if ($endDate) {
                    $join->where('orders.created_at', '<=', $endDate . ' 23:59:59');
                }
            })
            ->select([
                'products.*',
                DB::raw('COALESCE(SUM(CASE WHEN orders.status = \'confirmed\' THEN orders.qty ELSE 0 END), 0) as total_sold'),
                DB::raw('COALESCE(SUM(CASE WHEN orders.status = \'confirmed\' THEN orders.total ELSE 0 END), 0) as total_revenue'),
            ])
            ->groupBy('products.id', 'products.name', 'products.unit', 'products.purchase_price', 'products.selling_price', 'products.stock', 'products.created_at', 'products.updated_at', 'products.created_by', 'products.updated_by')
            ->latest('products.created_at')
            ->get();

        $totalProducts = $products->count();
        $totalStock = $products->sum('stock');
        $totalSold = $products->sum('total_sold');
        $totalRevenue = $products->sum('total_revenue');

        return view('products.report', compact(
            'products',
            'totalProducts',
            'totalStock',
            'totalSold',
            'totalRevenue',
            'startDate',
            'endDate'
        ));
    }
}
