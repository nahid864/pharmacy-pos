<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Product;
use App\Models\ShopSale;
use App\Models\ShopSaleItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ShopSaleController extends Controller
{
    public function index(Request $request)
    {
        $query = ShopSale::with('creator')->withCount('items')->latest();

        if ($request->filled('invoice_no')) {
            $query->where('invoice_no', 'LIKE', '%' . $request->invoice_no . '%');
        }
        if ($request->filled('customer')) {
            $term = $request->customer;
            $query->where(function ($q) use ($term) {
                $q->where('customer_name', 'LIKE', "%{$term}%")
                  ->orWhere('customer_mobile', 'LIKE', "%{$term}%");
            });
        }
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $sales = $query->paginate(20)->withQueryString();

        return view('admin.sales.index', compact('sales'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get(['id', 'name']);
        return view('admin.sales.create', compact('categories'));
    }

    public function productsByCategory(Request $request)
    {
        $categoryId = $request->category_id;

        $products = Product::where('stock_quantity', '>', 0)
            ->where('category_id', $categoryId)
            ->orderBy('name')
            ->limit(60)
            ->get(['id', 'name', 'sku', 'sale_price', 'stock_quantity']);

        return response()->json($products->map(fn ($p) => [
            'id'             => $p->id,
            'name'           => $p->name,
            'sku'            => $p->sku,
            'sale_price'     => (float) $p->sale_price,
            'stock_quantity' => (int) $p->stock_quantity,
        ]));
    }

    public function searchProducts(Request $request)
    {
        $term = $request->q ?? '';

        $products = Product::where('stock_quantity', '>', 0)
            ->where(function ($q) use ($term) {
                $q->where('name', 'LIKE', "%{$term}%")
                  ->orWhere('sku', 'LIKE', "%{$term}%")
                  ->orWhere('barcode', 'LIKE', "%{$term}%");
            })
            ->limit(10)
            ->get(['id', 'name', 'sku', 'barcode', 'sale_price', 'stock_quantity']);

        return response()->json($products->map(fn ($p) => [
            'id'             => $p->id,
            'name'           => $p->name,
            'sku'            => $p->sku,
            'sale_price'     => (float) $p->sale_price,
            'stock_quantity' => (int) $p->stock_quantity,
        ]));
    }

    public function store(Request $request)
    {
        $request->validate([
            'items'              => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:tbl_products,id',
            'items.*.quantity'   => 'required|integer|min:1',
            'discount_type'      => 'nullable|in:flat,percent',
            'discount_value'     => 'nullable|numeric|min:0',
            'commission_type'    => 'nullable|in:flat,percent',
            'commission_value'   => 'nullable|numeric|min:0',
            'customer_name'      => 'nullable|string|max:100',
            'customer_mobile'    => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s]{6,20}$/'],
            'payment_method'     => 'nullable|string|max:30',
            'paid'               => 'nullable|numeric|min:0',
            'note'               => 'nullable|string|max:500',
        ]);

        $saleId = null;

        DB::transaction(function () use ($request, &$saleId) {
            $subtotal  = 0;
            $lineItems = [];

            foreach ($request->items as $item) {
                $product = Product::lockForUpdate()->findOrFail($item['product_id']);
                $qty     = (int) $item['quantity'];

                if ($qty > $product->stock_quantity) {
                    abort(422, "Insufficient stock for: {$product->name} (available: {$product->stock_quantity})");
                }

                $lineTotal  = round((float) $product->sale_price * $qty, 2);
                $subtotal  += $lineTotal;

                $lineItems[] = [
                    'product'    => $product,
                    'qty'        => $qty,
                    'unit_price' => (float) $product->sale_price,
                    'line_total' => $lineTotal,
                ];
            }

            // Discount (reduces customer total)
            $discountType   = $request->discount_type;
            $discountValue  = (float) ($request->discount_value ?? 0);
            $discountAmount = 0;
            if ($discountType === 'flat') {
                $discountAmount = min($discountValue, $subtotal);
            } elseif ($discountType === 'percent') {
                $discountAmount = round($subtotal * $discountValue / 100, 2);
                $discountAmount = min($discountAmount, $subtotal);
            }

            // Commission (deducted from customer total)
            $commissionType   = $request->commission_type;
            $commissionValue  = (float) ($request->commission_value ?? 0);
            $commissionAmount = 0;
            if ($commissionType === 'flat') {
                $commissionAmount = $commissionValue;
            } elseif ($commissionType === 'percent') {
                $commissionAmount = round($subtotal * $commissionValue / 100, 2);
            }

            $total = round($subtotal - $discountAmount - $commissionAmount, 2);

            // Invoice number: SS-YYYYMMDD-#### (sequential per day)
            $today      = now()->format('Ymd');
            $todayCount = ShopSale::whereDate('created_at', now()->toDateString())->count() + 1;
            $invoiceNo  = 'SS-' . $today . '-' . str_pad($todayCount, 4, '0', STR_PAD_LEFT);

            $sale = ShopSale::create([
                'invoice_no'        => $invoiceNo,
                'customer_name'     => $request->customer_name,
                'customer_mobile'   => $request->customer_mobile,
                'subtotal'          => $subtotal,
                'discount_type'     => $discountType,
                'discount_value'    => $discountValue,
                'discount_amount'   => $discountAmount,
                'commission_type'   => $commissionType,
                'commission_value'  => $commissionValue,
                'commission_amount' => $commissionAmount,
                'total'             => $total,
                'paid'              => $request->paid,
                'payment_method'    => $request->payment_method,
                'created_by'        => session('user_id'),
                'note'              => $request->note,
            ]);

            foreach ($lineItems as $li) {
                ShopSaleItem::create([
                    'shop_sale_id' => $sale->id,
                    'product_id'   => $li['product']->id,
                    'product_name' => $li['product']->name,
                    'sku'          => $li['product']->sku,
                    'unit_price'   => $li['unit_price'],
                    'quantity'     => $li['qty'],
                    'line_total'   => $li['line_total'],
                ]);

                $li['product']->decrement('stock_quantity', $li['qty']);
            }

            ActivityLog::create([
                'user_id' => session('user_id'),
                'module'  => 'Sales Management',
                'action'  => 'Shop sale created',
                'item'    => $invoiceNo,
                'details' => "Total: ৳{$total} | Items: " . count($lineItems) . " | Customer: " . ($request->customer_name ?: 'Walk-in'),
            ]);

            $saleId = $sale->id;
        });

        return redirect()
            ->route('admin.sales.invoice', $saleId)
            ->with('success', 'Sale recorded successfully.');
    }

    public function show($id)
    {
        $sale = ShopSale::with(['items', 'creator'])->findOrFail($id);
        $shop = config('shop');

        return view('admin.sales.show', compact('sale', 'shop'));
    }

    public function invoice($id)
    {
        $sale = ShopSale::with(['items', 'creator'])->findOrFail($id);
        $shop = config('shop');

        return view('admin.sales.invoice', compact('sale', 'shop'));
    }

    public function posInvoice($id)
    {
        $sale = ShopSale::with(['items', 'creator'])->findOrFail($id);
        $shop = config('shop');

        return view('admin.sales.pos-invoice', compact('sale', 'shop'));
    }
}
