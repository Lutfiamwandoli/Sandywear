<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    /**
     * Display the homepage
     */
    public function index()
    {
        // Get all categories for the categories section
        $categories = Category::withCount('products')->get();
        
        // Get featured products using advanced algorithm
        $featuredProducts = $this->getFeaturedProducts();
        
        // Get latest products
        $latestProducts = $this->getLatestProducts();
        
        // Get best selling products
        $bestSellingProducts = $this->getBestSellingProducts();
        
        return view('home', compact('categories', 'featuredProducts', 'latestProducts', 'bestSellingProducts'));
    }

    /**
     * Get featured products using weighted algorithm
     * Considers: sales count, stock availability, recent orders, and rating
     */
    private function getFeaturedProducts()
    {
        return Product::with(['category', 'orderItems'])
            ->select('products.*')
            ->leftJoin('order_items', 'products.id', '=', 'order_items.product_id')
            ->leftJoin('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('products.stock', '>', 0) // Only in-stock products
            ->groupBy('products.id', 'products.name', 'products.description', 'products.price', 'products.stock', 'products.sku', 'products.image', 'products.category_id', 'products.created_at', 'products.updated_at')
            ->orderByRaw('
                (COUNT(DISTINCT order_items.id) * 0.4) + 
                (products.stock * 0.2) + 
                (CASE WHEN orders.created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY) THEN 0.3 ELSE 0 END) +
                (products.price / 1000 * 0.1) DESC
            ')
            ->take(8)
            ->get();
    }

    /**
     * Get latest products with stock availability
     */
    private function getLatestProducts()
    {
        return Product::with('category')
            ->where('stock', '>', 0)
            ->latest('created_at')
            ->take(8)
            ->get();
    }

    /**
     * Get best selling products based on order frequency
     */
    private function getBestSellingProducts()
    {
        return Product::with(['category', 'orderItems'])
            ->select('products.*', DB::raw('COUNT(order_items.id) as total_sold'))
            ->leftJoin('order_items', 'products.id', '=', 'order_items.product_id')
            ->leftJoin('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.created_at', '>=', now()->subDays(30)) // Last 30 days
            ->groupBy('products.id', 'products.name', 'products.description', 'products.price', 'products.stock', 'products.sku', 'products.image', 'products.category_id', 'products.created_at', 'products.updated_at')
            ->orderBy('total_sold', 'desc')
            ->take(8)
            ->get();
    }

    /**
     * Get product recommendations for authenticated users
     */
    public function getRecommendations(Request $request)
    {
        if (!auth()->check()) {
            return response()->json(['recommendations' => []]);
        }

        $user = auth()->user();
        
        // Get user's purchase history
        $userCategories = $this->getUserPreferredCategories($user->id);
        
        // Get collaborative filtering recommendations
        $collaborativeRecommendations = $this->getCollaborativeRecommendations($user->id);
        
        // Get content-based recommendations
        $contentRecommendations = $this->getContentBasedRecommendations($userCategories);
        
        // Merge and rank recommendations
        $recommendations = $this->mergeRecommendations($collaborativeRecommendations, $contentRecommendations);
        
        return response()->json(['recommendations' => $recommendations]);
    }

    /**
     * Get user's preferred categories based on purchase history
     */
    private function getUserPreferredCategories($userId)
    {
        return DB::table('orders')
            ->join('order_items', 'orders.id', '=', 'order_items.order_id')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->where('orders.user_id', $userId)
            ->select('products.category_id', DB::raw('COUNT(*) as purchase_count'))
            ->groupBy('products.category_id')
            ->orderBy('purchase_count', 'desc')
            ->pluck('products.category_id')
            ->toArray();
    }

    /**
     * Collaborative filtering: Users who bought similar items
     */
    private function getCollaborativeRecommendations($userId)
    {
        // Find users with similar purchase patterns
        $similarUsers = DB::table('orders as o1')
            ->join('order_items as oi1', 'o1.id', '=', 'oi1.order_id')
            ->join('orders as o2', 'oi1.product_id', '=', DB::raw('(
                SELECT oi2.product_id 
                FROM order_items oi2 
                JOIN orders o3 ON oi2.order_id = o3.id 
                WHERE o3.user_id != ? AND oi2.product_id = oi1.product_id
            )', [$userId]))
            ->join('order_items as oi2', 'o2.id', '=', 'oi2.order_id')
            ->where('o1.user_id', $userId)
            ->where('o2.user_id', '!=', $userId)
            ->select('o2.user_id', DB::raw('COUNT(DISTINCT oi1.product_id) as common_products'))
            ->groupBy('o2.user_id')
            ->orderBy('common_products', 'desc')
            ->limit(10)
            ->pluck('o2.user_id');

        if ($similarUsers->isEmpty()) {
            return collect();
        }

        // Get products bought by similar users but not by current user
        return Product::with('category')
            ->whereIn('id', function($query) use ($similarUsers, $userId) {
                $query->select('oi.product_id')
                    ->from('order_items as oi')
                    ->join('orders as o', 'oi.order_id', '=', 'o.id')
                    ->whereIn('o.user_id', $similarUsers)
                    ->whereNotIn('oi.product_id', function($subQuery) use ($userId) {
                        $subQuery->select('oi2.product_id')
                            ->from('order_items as oi2')
                            ->join('orders as o2', 'oi2.order_id', '=', 'o2.id')
                            ->where('o2.user_id', $userId);
                    });
            })
            ->where('stock', '>', 0)
            ->take(4)
            ->get();
    }

    /**
     * Content-based filtering: Similar products in preferred categories
     */
    private function getContentBasedRecommendations($preferredCategories)
    {
        if (empty($preferredCategories)) {
            return collect();
        }

        return Product::with('category')
            ->whereIn('category_id', $preferredCategories)
            ->where('stock', '>', 0)
            ->orderBy('created_at', 'desc')
            ->take(4)
            ->get();
    }

    /**
     * Merge and rank different recommendation types
     */
    private function mergeRecommendations($collaborative, $contentBased)
    {
        $recommendations = collect();
        
        // Add collaborative recommendations with higher weight
        $collaborative->each(function($product) use ($recommendations) {
            $product->recommendation_score = 0.7;
            $recommendations->push($product);
        });
        
        // Add content-based recommendations with lower weight
        $contentBased->each(function($product) use ($recommendations) {
            if (!$recommendations->contains('id', $product->id)) {
                $product->recommendation_score = 0.3;
                $recommendations->push($product);
            }
        });
        
        return $recommendations->sortByDesc('recommendation_score')->take(8);
    }

    /**
     * Get trending products based on recent activity
     */
    public function getTrendingProducts()
    {
        $trendingProducts = Product::with('category')
            ->select('products.*', DB::raw('COUNT(order_items.id) as recent_orders'))
            ->leftJoin('order_items', 'products.id', '=', 'order_items.product_id')
            ->leftJoin('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.created_at', '>=', now()->subDays(7)) // Last 7 days
            ->where('products.stock', '>', 0)
            ->groupBy('products.id', 'products.name', 'products.description', 'products.price', 'products.stock', 'products.sku', 'products.image', 'products.category_id', 'products.created_at', 'products.updated_at')
            ->orderBy('recent_orders', 'desc')
            ->take(8)
            ->get();

        return response()->json(['trending' => $trendingProducts]);
    }
}
