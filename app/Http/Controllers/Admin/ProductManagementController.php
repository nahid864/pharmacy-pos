<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductManagementController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'LIKE', '%' . $request->search . '%')
                  ->orWhere('id', $request->search);
            });
        }

        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        $products   = $query->latest()->paginate(100);
        $categories = Category::with('children')->where('parent_id', 0)->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::with('children')->where('parent_id', 0)->get();
        return view('admin.products.create', compact('categories'));
    }

    public function edit($id)
    {
        $product    = Product::with('category')->findOrFail($id);
        $categories = Category::with('children')->where('parent_id', 0)->get();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function show($id)
    {
        $product = Product::with(['category', 'brand'])->findOrFail($id);
        return view('admin.products.show', compact('product'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'           => 'required|string|max:255',
            'sku'            => 'required|string|unique:tbl_products,sku',
            'status'         => 'required',
            'regular_price'  => 'nullable|numeric|min:0',
            'sale_price'     => 'nullable|numeric|min:0',
            'purchase_price' => 'nullable|numeric|min:0',
            'stock_quantity' => 'nullable|integer|min:0',
            'minimum_order'  => 'nullable|integer|min:1',
            'package_price'  => 'nullable|numeric|min:0',
            'tax_percentage' => 'nullable|numeric|min:0|max:100',
        ], [
            'name.required' => 'Medicine name is required.',
            'sku.required'  => 'SKU is required.',
            'sku.unique'    => 'This SKU already exists.',
        ]);

        $product = new Product();
        $product->uploader_id   = session('user_id');
        $product->name          = $request->name;
        $product->slug          = Str::slug($request->name);
        $product->category_id   = $request->category_id ?: null;
        $product->sku           = $request->sku;
        $product->barcode       = $request->barcode;
        $product->purchase_price = $request->purchase_price ?? 0;
        $product->regular_price = $request->regular_price ?? 0;
        $product->sale_price    = $request->sale_price ?? 0;
        $product->stock_quantity = $request->stock_quantity ?? 0;
        $product->minimum_order = $request->minimum_order ?? 1;
        $product->tax_percentage = $request->tax_percentage ?? 0;
        $product->sell_mode     = $request->sell_mode ?? 'piece';
        $product->package_price = in_array($request->sell_mode, ['package', 'both'])
            ? ($request->package_price ?? 0)
            : 0;
        $product->status        = $request->status;
        $product->save();

        ActivityLog::create([
            'user_id' => session('user_id'),
            'module'  => 'Product Management',
            'action'  => 'CREATE',
            'item'    => $product->name,
            'details' => 'New medicine added',
        ]);

        return redirect()->back()->with('success', 'Medicine saved successfully.');
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'name'           => 'required|string|max:255',
            'sku'            => 'required|unique:tbl_products,sku,' . $product->id,
            'status'         => 'required',
            'regular_price'  => 'nullable|numeric|min:0',
            'sale_price'     => 'nullable|numeric|min:0',
            'purchase_price' => 'nullable|numeric|min:0',
            'stock_quantity' => 'nullable|integer|min:0',
            'minimum_order'  => 'nullable|integer|min:1',
            'package_price'  => 'nullable|numeric|min:0',
            'tax_percentage' => 'nullable|numeric|min:0|max:100',
        ]);

        $product->name          = $request->name;
        $product->slug          = Str::slug($request->name);
        $product->category_id   = $request->category_id ?: null;
        $product->sku           = $request->sku;
        $product->barcode       = $request->barcode;
        $product->purchase_price = $request->purchase_price;
        $product->regular_price = $request->regular_price;
        $product->sale_price    = $request->sale_price;
        $product->stock_quantity = $request->stock_quantity;
        $product->minimum_order = $request->minimum_order;
        $product->tax_percentage = $request->tax_percentage ?? 0;
        $product->sell_mode     = $request->sell_mode ?? 'piece';
        $product->package_price = in_array($request->sell_mode, ['package', 'both'])
            ? ($request->package_price ?? 0)
            : 0;
        $product->status        = $request->status;
        $product->save();

        ActivityLog::create([
            'user_id' => session('user_id'),
            'module'  => 'Product Management',
            'action'  => 'UPDATE',
            'item'    => $product->name,
            'details' => 'Medicine information updated',
        ]);

        return redirect()->back()->with('success', 'Medicine updated successfully.');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        ActivityLog::create([
            'user_id' => session('user_id'),
            'module'  => 'Product Management',
            'action'  => 'DELETE',
            'item'    => $product->name,
            'details' => 'Medicine permanently deleted',
        ]);

        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Medicine deleted successfully.');
    }

    public function toggleStatus($id)
    {
        $product = Product::findOrFail($id);
        $product->status = $product->status === 'PUBLISHED' ? 'INACTIVE' : 'PUBLISHED';
        $product->save();

        ActivityLog::create([
            'user_id' => session('user_id'),
            'module'  => 'Product Management',
            'action'  => 'STATUS UPDATE',
            'item'    => $product->name,
            'details' => 'Status changed to ' . $product->status,
        ]);

        return redirect()->back()->with('success', 'Status updated.');
    }

    public function quickAddCategory(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255']);

        $name = trim($request->name);

        $existing = Category::where('name', $name)->first();
        if ($existing) {
            return response()->json([
                'success'  => false,
                'message'  => 'Category "' . $name . '" already exists.',
            ]);
        }

        $category = Category::create([
            'name'      => $name,
            'slug'      => Str::slug($name),
            'parent_id' => 0,
            'is_active' => true,
        ]);

        return response()->json([
            'success'  => true,
            'category' => ['id' => $category->id, 'name' => $category->name],
        ]);
    }
}
