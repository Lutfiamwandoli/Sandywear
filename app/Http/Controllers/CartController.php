<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * Display the cart page
     */
    public function index()
    {
        $cartItems = Auth::user()->cartItems()->with(['product', 'variant'])->get();
        $total = $cartItems->sum('total_price');
        
        return view('cart.index', compact('cartItems', 'total'));
    }

    /**
     * Add item to cart
     */
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'variant_id' => 'nullable|exists:product_variants,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);
        
        // Check if product is in stock
        if (!$product->isInStock()) {
            return response()->json([
                'success' => false,
                'message' => 'Product is out of stock'
            ], 400);
        }

        // Check if requested quantity is available
        if ($request->quantity > $product->stock) {
            return response()->json([
                'success' => false,
                'message' => "Only {$product->stock} items available in stock"
            ], 400);
        }

        // Check if item already exists in cart
        $existingCartItem = Cart::where('user_id', Auth::id())
            ->where('product_id', $request->product_id)
            ->where('variant_id', $request->variant_id)
            ->first();

        if ($existingCartItem) {
            // Update quantity
            $newQuantity = $existingCartItem->quantity + $request->quantity;
            
            if ($newQuantity > $product->stock) {
                return response()->json([
                    'success' => false,
                    'message' => "Cannot add more items. Only {$product->stock} items available in stock"
                ], 400);
            }
            
            $existingCartItem->update(['quantity' => $newQuantity]);
            $cartItem = $existingCartItem;
        } else {
            // Create new cart item
            $cartItem = Cart::create([
                'user_id' => Auth::id(),
                'product_id' => $request->product_id,
                'variant_id' => $request->variant_id,
                'quantity' => $request->quantity,
            ]);
        }

        // Get updated cart count
        $cartCount = Auth::user()->cartItems()->count();

        return response()->json([
            'success' => true,
            'message' => 'Item added to cart successfully',
            'cart_count' => $cartCount,
            'cart_item' => $cartItem->load(['product', 'variant'])
        ]);
    }

    /**
     * Add item to cart (AJAX endpoint for home/category pages)
     */
    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'integer|min:1',
        ]);

        $quantity = $request->get('quantity', 1);
        $product = Product::findOrFail($request->product_id);
        
        // Check if product is in stock
        if (!$product->isInStock()) {
            return response()->json([
                'success' => false,
                'message' => 'Produk sedang tidak tersedia'
            ], 400);
        }

        // Check if requested quantity is available
        if ($quantity > $product->stock) {
            return response()->json([
                'success' => false,
                'message' => "Hanya tersedia {$product->stock} item"
            ], 400);
        }

        // Check if item already exists in cart
        $existingCartItem = Cart::where('user_id', Auth::id())
            ->where('product_id', $request->product_id)
            ->whereNull('variant_id')
            ->first();

        if ($existingCartItem) {
            // Update quantity
            $newQuantity = $existingCartItem->quantity + $quantity;
            
            if ($newQuantity > $product->stock) {
                return response()->json([
                    'success' => false,
                    'message' => "Tidak dapat menambah lebih banyak. Hanya tersedia {$product->stock} item"
                ], 400);
            }
            
            $existingCartItem->update(['quantity' => $newQuantity]);
        } else {
            // Create new cart item
            Cart::create([
                'user_id' => Auth::id(),
                'product_id' => $request->product_id,
                'variant_id' => null,
                'quantity' => $quantity,
            ]);
        }

        // Get updated cart count
        $cartCount = Auth::user()->cartItems()->count();

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil ditambahkan ke keranjang',
            'cart_count' => $cartCount
        ]);
    }

    /**
     * Update cart item quantity
     */
    public function update(Request $request, Cart $cart)
    {
        // Check if cart item belongs to authenticated user
        if ($cart->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        // Check stock availability
        if ($request->quantity > $cart->product->stock) {
            return response()->json([
                'success' => false,
                'message' => "Only {$cart->product->stock} items available in stock"
            ], 400);
        }

        $cart->update(['quantity' => $request->quantity]);

        // Calculate new totals
        $cartItems = Auth::user()->cartItems()->with(['product', 'variant'])->get();
        $total = $cartItems->sum('total_price');

        return response()->json([
            'success' => true,
            'message' => 'Cart updated successfully',
            'item_total' => $cart->formatted_total_price,
            'cart_total' => 'Rp ' . number_format($total, 0, ',', '.'),
            'cart_count' => $cartItems->count()
        ]);
    }

    /**
     * Remove item from cart
     */
    public function destroy(Cart $cart)
    {
        // Check if cart item belongs to authenticated user
        if ($cart->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $cart->delete();

        // Get updated cart count and total
        $cartItems = Auth::user()->cartItems()->with(['product', 'variant'])->get();
        $total = $cartItems->sum('total_price');
        $cartCount = $cartItems->count();

        return response()->json([
            'success' => true,
            'message' => 'Item removed from cart',
            'cart_total' => 'Rp ' . number_format($total, 0, ',', '.'),
            'cart_count' => $cartCount
        ]);
    }

    /**
     * Clear all items from cart
     */
    public function clear()
    {
        Auth::user()->cartItems()->delete();

        return redirect()->route('cart.index')->with('success', 'Cart cleared successfully');
    }

    /**
     * Get cart count for AJAX requests
     */
    public function count()
    {
        $count = Auth::user()->cartItems()->count();
        
        return response()->json(['count' => $count]);
    }
}
