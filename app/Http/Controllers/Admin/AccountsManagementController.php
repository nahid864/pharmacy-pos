<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ShopSale;
use App\Models\ShopSaleItem;
use Illuminate\Http\Request;

class AccountsManagementController extends Controller
{
    public function orderHistory(Request $request)
    {
        $filterType = $request->filter_type ?? 'all';
        $year       = $request->year       ?? now()->year;
        $month      = $request->month      ?? now()->month;
        $date       = $request->date       ?? now()->toDateString();
        $productId  = $request->product_id;

        // ── Base query (reusable closure) ──────────────────────────────────────
        $baseQuery = function () use ($filterType, $year, $month, $date, $productId) {
            $q = ShopSale::query();

            if ($filterType === 'day') {
                $q->whereDate('created_at', $date);
            } elseif ($filterType === 'month') {
                $q->whereYear('created_at', $year)
                  ->whereMonth('created_at', $month);
            } elseif ($filterType === 'year') {
                $q->whereYear('created_at', $year);
            }

            if ($productId) {
                $q->whereHas('items', fn ($qi) => $qi->where('product_id', $productId));
            }

            return $q;
        };

        // ── Paginated table rows ───────────────────────────────────────────────
        $sales = $baseQuery()
            ->with(['items.product', 'creator'])
            ->latest()
            ->paginate(20);

        // ── Summary figures ────────────────────────────────────────────────────
        $totalRevenue = (clone $baseQuery())->sum('total');
        $totalSales   = (clone $baseQuery())->count();

        // Total discount + commission given away
        $totalDeductions = (clone $baseQuery())->sum('discount_amount')
                         + (clone $baseQuery())->sum('commission_amount');

        // Purchase cost: join sale items with products
        $saleIds = (clone $baseQuery())->pluck('id');

        // purchase_price is per package; minimum_order = pieces per package
        // cost per piece = purchase_price / GREATEST(minimum_order, 1)
        $totalPurchaseCost = ShopSaleItem::whereIn('shop_sale_id', $saleIds)
            ->join('tbl_products', 'shop_sale_items.product_id', '=', 'tbl_products.id')
            ->selectRaw('SUM(shop_sale_items.quantity * (tbl_products.purchase_price / GREATEST(COALESCE(tbl_products.minimum_order, 1), 1))) as cost')
            ->value('cost') ?? 0;

        // Profit = revenue received - purchase cost
        $profit = $totalRevenue - $totalPurchaseCost;

        // ── Year dropdown ──────────────────────────────────────────────────────
        $years = ShopSale::selectRaw('YEAR(created_at) as year')
            ->groupBy('year')
            ->orderByDesc('year')
            ->pluck('year');

        if ($years->isEmpty()) {
            $years = collect([now()->year]);
        }

        // ── Products dropdown ──────────────────────────────────────────────────
        $products = Product::orderBy('name')->get(['id', 'name']);

        return view('admin.accounts.order_history', compact(
            'sales',
            'totalRevenue',
            'totalSales',
            'totalDeductions',
            'totalPurchaseCost',
            'profit',
            'products',
            'years',
            'filterType',
            'year',
            'month',
            'date',
            'productId'
        ));
    }
}
