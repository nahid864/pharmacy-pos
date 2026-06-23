<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Normalize old-format cart keys (plain product_id) to new {id}-{unit} format.
     * Needed for sessions created before the flexible-ordering upgrade.
     */
    private function normalizeCart(array $cart): array
    {
        $normalized = [];
        foreach ($cart as $key => $item) {
            if (!str_contains((string) $key, '-')) {
                $unit   = 'piece';
                $newKey = $key . '-' . $unit;
                $item['unit']            = $unit;
                $item['pieces_per_unit'] = 1;
                $normalized[$newKey]     = $item;
            } else {
                $item['unit']            = $item['unit'] ?? explode('-', (string) $key, 2)[1];
                $item['pieces_per_unit'] = $item['pieces_per_unit'] ?? 1;
                $normalized[$key]        = $item;
            }
        }
        return $normalized;
    }

    public function Product_Cart(Request $request)
    {
        $cart = $this->normalizeCart(session()->get('cart', []));
        session()->put('cart', $cart);

        $subtotal = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);

        $newProducts = Product::published([
            'id', 'name', 'category_id', 'sale_price', 'regular_price',
            'discount_type', 'discount_value', 'product_type', 'is_discounted',
        ])
            ->with(['category:id,name,slug', 'media:id,title,file_path,image_type,position,model_id,image_name'])
            ->productType('NEW')
            ->inStock()
            ->inRandomOrder()
            ->get()
            ->toArray();

        return view('cart.Cart', [
            'cart_info'   => $cart,
            'subTotal'    => $subtotal,
            'newProducts' => $newProducts,
        ]);
    }

    public function Product_Cart_ADD(Request $request)
    {
        $product  = Product::findOrFail($request->product_id);
        $unit     = in_array($request->input('unit'), ['piece', 'package', 'both'])
                        ? $request->input('unit')
                        : 'piece';
        // 'both' is a sell_mode value, not a cart unit — default to piece
        if ($unit === 'both') {
            $unit = 'piece';
        }
        $quantity = max(1, (int) $request->input('quantity', 1));
        $cartKey  = $request->product_id . '-' . $unit;

        $price         = $product->unitPrice($unit);
        $piecesPerUnit = $product->piecesPerUnit($unit);

        $cart = $this->normalizeCart(session()->get('cart', []));

        if (isset($cart[$cartKey])) {
            $newQty = $cart[$cartKey]['quantity'] + $quantity;
            // Stock check in pieces
            if ($newQty * $piecesPerUnit > $product->stock_quantity) {
                return redirect()->route('Product_Cart')
                    ->with('error', 'Not enough stock for this quantity.');
            }
            $cart[$cartKey]['quantity'] = $newQty;
        } else {
            if ($quantity * $piecesPerUnit > $product->stock_quantity) {
                return redirect()->route('Product_Cart')
                    ->with('error', 'Not enough stock for this quantity.');
            }
            $cart[$cartKey] = [
                'product'         => $product,
                'name'            => $product->name,
                'quantity'        => $quantity,
                'unit'            => $unit,
                'price'           => $price,
                'pieces_per_unit' => $piecesPerUnit,
                'minimum_order'   => $product->minimum_order,
            ];
        }

        session()->put('cart', $cart);
        return redirect()->route('Product_Cart');
    }

    public function Product_Cart_Remove(Request $request)
    {
        session()->forget('cart');
        return response()->json([
            'status'    => 'success',
            'message'   => 'Cart cleared successfully',
            'cartCount' => 0,
        ]);
    }

    public function Product_Cart_Remove_Single(Request $request, $id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return response()->json([
            'status'    => 'success',
            'message'   => 'Item removed successfully',
            'cartCount' => count($cart),
        ]);
    }

    public function Product_Cart_update_Single($id, $quantity)
    {
        // $id is the cart key, e.g. "5-piece" or "5-package"
        $parts     = explode('-', (string) $id, 2);
        $productId = $parts[0];
        $unit      = $parts[1] ?? 'piece';

        $product = Product::find($productId);
        if (!$product) {
            return response()->json(['status' => 'error', 'message' => 'Product not found.'], 404);
        }

        $piecesPerUnit = $product->piecesPerUnit($unit);
        $quantity      = (int) $quantity;

        if ($quantity * $piecesPerUnit > $product->stock_quantity) {
            $maxQty = (int) floor($product->stock_quantity / $piecesPerUnit);
            return response()->json([
                'status'  => 'error',
                'message' => 'Only ' . $maxQty . ' ' . $unit . '(s) left in stock.',
            ], 400);
        }

        $cart = session()->get('cart', []);
        if (isset($cart[$id])) {
            $cart[$id]['quantity'] = $quantity;
            session()->put('cart', $cart);
            return response()->json(['status' => 'success', 'message' => 'Cart updated successfully!']);
        }

        return response()->json(['status' => 'error', 'message' => 'Item not found in cart.'], 404);
    }
}
