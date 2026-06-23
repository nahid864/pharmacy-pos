<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use App\Models\ActivityLog;

class InventoryController extends Controller
{
    public function inventoryList(Request $request)
    {
        $search = $request->search;

        $products = Product::with('category')
            ->when($search, function ($query) use ($search) {

                $query->where('id', $search)
                    ->orWhere('name', 'LIKE', "%{$search}%")
                    ->orWhereHas('category', function ($q) use ($search) {
                        $q->where('name', 'LIKE', "%{$search}%");
                    });
            })
            ->get()->all();

        // Dashboard Statistics
        $totalProducts = Product::count();

        $inStockProducts = Product::where('stock_quantity', '>=', 100)
            ->count();

        $lowStockProducts = Product::whereBetween('stock_quantity', [1, 99])
            ->count();

        $outOfStockProducts = Product::where('stock_quantity', 0)
            ->count();

        $totalProducts = DB::table('tbl_products')->count();

        /*
        |--------------------------------------------------------------------------
        | QUANTITY BASED COUNTS
        |--------------------------------------------------------------------------
        */

        $totalStockQuantity = DB::table('tbl_products')
            ->sum('stock_quantity');

        $inStockQuantity = DB::table('tbl_products')
            ->where('stock_quantity', '>=', 100)
            ->sum('stock_quantity');

        $lowStockQuantity = DB::table('tbl_products')
            ->whereBetween('stock_quantity', [1, 99])
            ->sum('stock_quantity');

        $outOfStockQuantity = DB::table('tbl_products')
            ->where('stock_quantity', 0)
            ->sum('stock_quantity');

        return view(
            'admin.inventory.inventory-list',
            compact(
                'products',
                'totalProducts',
                'inStockProducts',
                'lowStockProducts',
                'outOfStockProducts',

                'totalStockQuantity',
                'inStockQuantity',
                'lowStockQuantity',
                'outOfStockQuantity'
            )
        );
    }

    public function inventoryUpdate(Request $request)
    {
        $request->validate([
            'product_id'     => 'required|exists:tbl_products,id',
            'stock_quantity' => 'nullable|numeric|min:0',
            'purchase_price' => 'nullable|numeric|min:0',
            'regular_price'  => 'nullable|numeric|min:0',
            'per_piece_price'=> 'required|numeric|min:0',
            'sell_mode'      => 'nullable|in:piece,package,both',
            'minimum_order'  => 'nullable|integer|min:1',
            'tax_percentage' => 'nullable|numeric|min:0|max:100',
            'discount_value' => 'nullable|numeric|min:0',
            'discount_type'  => 'nullable|in:NONE,FLAT,PERCENTAGE',
        ]);

        $product = Product::findOrFail($request->product_id);

        // ── Stock ──
      
        $addStock = (int) ($request->stock_quantity ?? 0);
        $product->stock_quantity = (int) $product->stock_quantity + $addStock;

        // ── Purchase Price ──

        if ($request->filled('purchase_price')) {
            $product->purchase_price = $request->purchase_price;
        }

        // ── Sell Mode ──
        $sellMode = $request->sell_mode ?? 'piece';
        $product->sell_mode = $sellMode;

        // ── Per Piece Price → sale_price ──
        $product->sale_price = $request->per_piece_price;

        // ── Package-specific fields (only for package/both) ──
        if (in_array($sellMode, ['package', 'both'])) {
            $minOrder = (int) ($request->minimum_order ?? 1) ?: 1;
            $product->minimum_order = $minOrder;
            $product->package_price = round($request->per_piece_price * $minOrder, 2);
        }

        // ── Regular Price ──
        if ($request->filled('regular_price')) {
            $product->regular_price = $request->regular_price;
        } elseif (in_array($sellMode, ['package', 'both'])) {
            $product->regular_price = $product->package_price;
        } else {
            $product->regular_price = $product->sale_price;
        }

        // ── Tax / VAT ──
        $product->tax_percentage = $request->tax_percentage ?? 0;

        // ── Discount ──
        $product->discount_value = $request->discount_value ?? 0;
        $product->discount_type  = $request->discount_type  ?? 'NONE';

        $product->save();

        ActivityLog::create([
            'user_id' => session('user_id'),
            'module'  => 'Inventory Management',
            'action'  => 'STOCK UPDATE',
            'item'    => $product->name,
            'details' => "Stock: {$product->stock_quantity} | Mode: {$product->sell_mode} | Per Piece: ৳{$product->sale_price} | Tax: {$product->tax_percentage}%",
        ]);

        return redirect()
            ->route('inventory.list')
            ->with('success', 'Inventory updated successfully.');
    }
    public function accountsTracking()
    {
        $products = Product::latest()->get();

        return view('admin.inventory.accounts-tracking', compact('products'));
    }
    public function inventoryAccounts()
    {
        $products = \App\Models\Product::latest()->get();

        return view(
            'admin.inventory.accounts-tracking',
            compact('products')
        );
    }
}
