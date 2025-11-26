<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class ReviewController extends Controller
{
    /**
     * Display a listing of the user's reviews.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        
        // Get user's reviews with product information
        $userReviews = $user->reviews()
            ->with('product')
            ->latest()
            ->get();
        
        return view('profile.reviews', [
            'user' => $user,
            'userReviews' => $userReviews,
        ]);
    }

    /**
     * Show the form for creating a new review.
     */
    public function create(Product $product): View
    {
        $user = auth()->user();

        $hasPurchased = $user->orders()
            ->where('status', 'completed')
            ->whereHas('orderItems', function ($query) use ($product) {
                $query->where('product_id', $product->id);
            })
            ->exists();

        if (!$hasPurchased) {
            abort(403, 'Anda hanya dapat memberikan ulasan untuk produk yang telah Anda beli.');
        }

        $hasReviewed = $user->reviews()->where('product_id', $product->id)->exists();
        if ($hasReviewed) {
            return redirect()->route('products.show', $product)->with('error', 'Anda sudah memberikan ulasan untuk produk ini.');
        }

        return view('reviews.create', ['product' => $product]);
    }

    /**
     * Store a newly created review in storage.
     */

public function store(Request $request): RedirectResponse
{
    $request->validate([
        'product_id' => 'required|exists:products,id',
        'order_id'   => 'required|exists:orders,id',
        'rating'     => 'required|integer|min:1|max:5',
        'comment'    => 'nullable|string|max:1000',
    ]);

    // Cek apakah user sudah review produk ini
    $existingReview = Review::where('user_id', $request->user()->id)
        ->where('product_id', $request->product_id)
        ->first();

    if ($existingReview) {
        return redirect()
            ->route('orders.show', $request->order_id)
            ->with('error', 'Anda sudah memberikan review untuk produk ini.');
    }

    Review::create([
        'user_id'    => $request->user()->id,
        'product_id' => $request->product_id,
        'rating'     => $request->rating,
        'comment'    => $request->comment,
    ]);

    return redirect()
        ->route('orders.show', $request->order_id)
        ->with('success', 'Review berhasil dikirim!');
}

    /**
     * Update the specified review in storage.
     */
    public function update(Request $request, Review $review): JsonResponse
    {
        // Check if the review belongs to the authenticated user
        if ($review->user_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses untuk mengubah review ini.'
            ], 403);
        }

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        try {
            $review->update([
                'rating' => $request->rating,
                'comment' => $request->comment,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Review berhasil diperbarui.',
                'review' => $review->load('user', 'product')
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memperbarui review.'
            ], 500);
        }
    }

    /**
     * Remove the specified review from storage.
     */
    public function destroy(Request $request, Review $review): JsonResponse
    {
        // Check if the review belongs to the authenticated user
        if ($review->user_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses untuk menghapus review ini.'
            ], 403);
        }

        try {
            $review->delete();

            return response()->json([
                'success' => true,
                'message' => 'Review berhasil dihapus.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menghapus review.'
            ], 500);
        }
    }

    /**
     * Get reviews for a specific product.
     */
    public function getProductReviews(Product $product): JsonResponse
    {
        $reviews = $product->reviews()
            ->with('user:id,name')
            ->latest()
            ->get();

        $averageRating = $reviews->avg('rating');
        $totalReviews = $reviews->count();

        return response()->json([
            'success' => true,
            'reviews' => $reviews,
            'average_rating' => round($averageRating, 1),
            'total_reviews' => $totalReviews
        ]);
        
    }
}
