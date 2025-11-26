<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::withCount('products')
            ->orderBy('products_count', 'desc')
            ->get();
        
        return view('categories.index', compact('categories'));
    }

    /**
     * Display the specified resource with advanced filtering and sorting
     */
    public function show(Category $category, Request $request)
    {
        $query = $category->products()->with(['category', 'orderItems']);
        
        // Apply filters
        $query = $this->applyFilters($query, $request);
        
        // Apply sorting
        $query = $this->applySorting($query, $request);
        
        // Get products with pagination
        $products = $query->paginate(15);
        
        // Get filter statistics for the category
        $filterStats = $this->getFilterStatistics($category);
        
        // Get related categories
        $relatedCategories = $this->getRelatedCategories($category);
        
        return view('categories.show', compact('category', 'products', 'filterStats', 'relatedCategories'));
    }

    /**
     * Apply various filters to the product query
     */
    private function applyFilters($query, Request $request)
    {
        // Search functionality with relevance scoring
        if ($request->has('search') && $request->search) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('name', 'like', '%' . $searchTerm . '%')
                  ->orWhere('description', 'like', '%' . $searchTerm . '%')
                  ->orWhere('sku', 'like', '%' . $searchTerm . '%');
            });
        }
        
        // Price range filter
        if ($request->has('min_price') && $request->min_price) {
            $query->where('price', '>=', $request->min_price);
        }
        
        if ($request->has('max_price') && $request->max_price) {
            $query->where('price', '<=', $request->max_price);
        }
        
        // Stock availability filter
        if ($request->has('in_stock') && $request->in_stock) {
            $query->where('stock', '>', 0);
        }
        
        // Size filter (if applicable)
        if ($request->has('sizes') && !empty($request->sizes)) {
            $sizes = is_array($request->sizes) ? $request->sizes : [$request->sizes];
            $query->whereHas('variants', function($q) use ($sizes) {
                $q->whereIn('size', $sizes);
            });
        }
        
        // Color filter (if applicable)
        if ($request->has('colors') && !empty($request->colors)) {
            $colors = is_array($request->colors) ? $request->colors : [$request->colors];
            $query->whereHas('variants', function($q) use ($colors) {
                $q->whereIn('color', $colors);
            });
        }
        
        return $query;
    }

    /**
     * Apply sorting algorithms to the product query
     */
    private function applySorting($query, Request $request)
    {
        $sortBy = $request->get('sort', 'default');
        
        switch ($sortBy) {
            case 'price_low':
                $query->orderBy('price', 'asc');
                break;
                
            case 'price_high':
                $query->orderBy('price', 'desc');
                break;
                
            case 'name_asc':
                $query->orderBy('name', 'asc');
                break;
                
            case 'name_desc':
                $query->orderBy('name', 'desc');
                break;
                
            case 'newest':
                $query->latest('created_at');
                break;
                
            case 'oldest':
                $query->oldest('created_at');
                break;
                
            case 'best_selling':
                $query->select('products.*', DB::raw('COUNT(order_items.id) as total_sold'))
                    ->leftJoin('order_items', 'products.id', '=', 'order_items.product_id')
                    ->groupBy('products.id', 'products.name', 'products.description', 'products.price', 'products.stock', 'products.sku', 'products.image', 'products.category_id', 'products.created_at', 'products.updated_at')
                    ->orderBy('total_sold', 'desc');
                break;
                
            case 'popularity':
                // Sort by recent sales activity and stock level
                $query->select('products.*')
                    ->leftJoin('order_items', 'products.id', '=', 'order_items.product_id')
                    ->leftJoin('orders', 'order_items.order_id', '=', 'orders.id')
                    ->groupBy('products.id', 'products.name', 'products.description', 'products.price', 'products.stock', 'products.sku', 'products.image', 'products.category_id', 'products.created_at', 'products.updated_at')
                    ->orderByRaw('
                        (COUNT(CASE WHEN orders.created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY) THEN 1 END) * 0.6) + 
                        (products.stock * 0.2) + 
                        (products.price / 1000 * 0.2) DESC
                    ');
                break;
                
            case 'rating':
                // Sort by average rating (if rating system exists)
                $query->orderBy('rating', 'desc');
                break;
                
            default:
                // Default sorting: featured algorithm
                $query->select('products.*')
                    ->leftJoin('order_items', 'products.id', '=', 'order_items.product_id')
                    ->leftJoin('orders', 'order_items.order_id', '=', 'orders.id')
                    ->groupBy('products.id', 'products.name', 'products.description', 'products.price', 'products.stock', 'products.sku', 'products.image', 'products.category_id', 'products.created_at', 'products.updated_at')
                    ->orderByRaw('
                        (COUNT(DISTINCT order_items.id) * 0.3) + 
                        (products.stock * 0.3) + 
                        (CASE WHEN orders.created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY) THEN 0.4 ELSE 0 END) DESC,
                        products.created_at DESC
                    ');
                break;
        }
        
        return $query;
    }

    /**
     * Get filter statistics for the category
     */
    private function getFilterStatistics($category)
    {
        $products = $category->products();
        
        return [
            'total_products' => $products->count(),
            'in_stock_products' => $products->where('stock', '>', 0)->count(),
            'price_range' => [
                'min' => $products->min('price'),
                'max' => $products->max('price'),
                'avg' => $products->avg('price')
            ],
            'available_sizes' => $this->getAvailableSizes($category),
            'available_colors' => $this->getAvailableColors($category)
        ];
    }

    /**
     * Get available sizes for products in this category
     */
    private function getAvailableSizes($category)
    {
        return DB::table('product_variants')
            ->join('products', 'product_variants.product_id', '=', 'products.id')
            ->where('products.category_id', $category->id)
            ->whereNotNull('product_variants.size')
            ->distinct()
            ->pluck('product_variants.size')
            ->filter()
            ->sort()
            ->values();
    }

    /**
     * Get available colors for products in this category
     */
    private function getAvailableColors($category)
    {
        return DB::table('product_variants')
            ->join('products', 'product_variants.product_id', '=', 'products.id')
            ->where('products.category_id', $category->id)
            ->whereNotNull('product_variants.color')
            ->distinct()
            ->pluck('product_variants.color')
            ->filter()
            ->sort()
            ->values();
    }

    /**
     * Get related categories based on user behavior and product similarity
     */
    private function getRelatedCategories($category)
    {
        // Get categories that users often browse together
        $relatedByBehavior = DB::table('categories')
            ->select('categories.*', DB::raw('COUNT(*) as co_occurrence'))
            ->join('products as p1', 'categories.id', '=', 'p1.category_id')
            ->join('order_items as oi1', 'p1.id', '=', 'oi1.product_id')
            ->join('orders as o', 'oi1.order_id', '=', 'o.id')
            ->join('order_items as oi2', 'o.id', '=', 'oi2.order_id')
            ->join('products as p2', 'oi2.product_id', '=', 'p2.id')
            ->where('p2.category_id', $category->id)
            ->where('categories.id', '!=', $category->id)
            ->groupBy('categories.id', 'categories.name', 'categories.description', 'categories.image', 'categories.created_at', 'categories.updated_at')
            ->orderBy('co_occurrence', 'desc')
            ->limit(4)
            ->get();

        return $relatedByBehavior;
    }

    /**
     * Get category insights and analytics
     */
    public function getCategoryInsights(Category $category)
    {
        $insights = [
            'total_products' => $category->products()->count(),
            'total_sales' => $this->getCategorySales($category),
            'avg_price' => $category->products()->avg('price'),
            'top_selling_products' => $this->getTopSellingProducts($category),
            'recent_activity' => $this->getRecentActivity($category),
            'seasonal_trends' => $this->getSeasonalTrends($category)
        ];

        return response()->json($insights);
    }

    /**
     * Get total sales for the category
     */
    private function getCategorySales($category)
    {
        return DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->where('products.category_id', $category->id)
            ->sum(DB::raw('order_items.quantity * order_items.price'));
    }

    /**
     * Get top selling products in the category
     */
    private function getTopSellingProducts($category)
    {
        return $category->products()
            ->select('products.*', DB::raw('COUNT(order_items.id) as total_sold'))
            ->leftJoin('order_items', 'products.id', '=', 'order_items.product_id')
            ->groupBy('products.id', 'products.name', 'products.description', 'products.price', 'products.stock', 'products.sku', 'products.image', 'products.category_id', 'products.created_at', 'products.updated_at')
            ->orderBy('total_sold', 'desc')
            ->limit(5)
            ->get();
    }

    /**
     * Get recent activity for the category
     */
    private function getRecentActivity($category)
    {
        return DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('products.category_id', $category->id)
            ->where('orders.created_at', '>=', now()->subDays(30))
            ->count();
    }

    /**
     * Get seasonal trends for the category
     */
    private function getSeasonalTrends($category)
    {
        return DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('products.category_id', $category->id)
            ->where('orders.created_at', '>=', now()->subYear())
            ->select(
                DB::raw('MONTH(orders.created_at) as month'),
                DB::raw('COUNT(*) as sales_count'),
                DB::raw('SUM(order_items.quantity * order_items.price) as revenue')
            )
            ->groupBy('month')
            ->orderBy('month')
            ->get();
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
