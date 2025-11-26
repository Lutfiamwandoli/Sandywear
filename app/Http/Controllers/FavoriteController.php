<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class FavoriteController extends Controller
{
    /**
     * Display the user's favorites page.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        
        // Get user's favorite products with product details
        $favoriteProducts = $user->favoriteProducts()
            ->with(['category'])
            ->orderBy('favorites.created_at', 'desc')
            ->get();
        
        return view('profile.favorites', [
            'user' => $user,
            'favoriteProducts' => $favoriteProducts,
        ]);
    }

    /**
     * Add a product to favorites.
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        $user = $request->user();
        $productId = $request->product_id;

        // Check if already favorited
        $existingFavorite = Favorite::where('user_id', $user->id)
            ->where('product_id', $productId)
            ->first();

        if ($existingFavorite) {
            return response()->json([
                'success' => false,
                'message' => 'Product is already in favorites',
            ], 409);
        }

        // Add to favorites
        Favorite::create([
            'user_id' => $user->id,
            'product_id' => $productId,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Product added to favorites',
        ]);
    }

    /**
     * Remove a product from favorites.
     */
    public function destroy(Request $request, Product $product): JsonResponse
    {
        $user = $request->user();

        $favorite = Favorite::where('user_id', $user->id)
            ->where('product_id', $product->id)
            ->first();

        if (!$favorite) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found in favorites',
            ], 404);
        }

        $favorite->delete();

        return response()->json([
            'success' => true,
            'message' => 'Product removed from favorites',
        ]);
    }

    /**
     * Toggle favorite status for a product.
     */
    public function toggle(Request $request): JsonResponse
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        $user = $request->user();
        $productId = $request->product_id;

        $favorite = Favorite::where('user_id', $user->id)
            ->where('product_id', $productId)
            ->first();

        if ($favorite) {
            // Remove from favorites
            $favorite->delete();
            $isFavorited = false;
            $message = 'Product removed from favorites';
        } else {
            // Add to favorites
            Favorite::create([
                'user_id' => $user->id,
                'product_id' => $productId,
            ]);
            $isFavorited = true;
            $message = 'Product added to favorites';
        }

        return response()->json([
            'success' => true,
            'is_favorited' => $isFavorited,
            'message' => $message,
        ]);
    }
}
