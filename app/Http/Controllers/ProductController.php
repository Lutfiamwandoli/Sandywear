<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource with advanced search and filtering
     */
    public function index(Request $request)
    {
        $query = Product::with(['category', 'orderItems']);
        
        // Apply advanced search
        $query = $this->applyAdvancedSearch($query, $request);
        
        // Apply filters
        $query = $this->applyFilters($query, $request);
        
        // Apply sorting
        $query = $this->applySorting($query, $request);
        
        $products = $query->paginate(12);
        $categories = Category::withCount('products')->get();
        
        // Get search suggestions if search term provided
        $suggestions = [];
        if ($request->has('search') && $request->search) {
            $suggestions = $this->getSearchSuggestions($request->search);
        }
        
        return view('products.index', compact('products', 'categories', 'suggestions'));
    }

    /**
     * Apply advanced search with relevance scoring
     */
    private function applyAdvancedSearch($query, Request $request)
    {
        if ($request->has('search') && $request->search) {
            $searchTerm = $request->search;
            $words = explode(' ', $searchTerm);
            
            $query->where(function($q) use ($searchTerm, $words) {
                // Exact match gets highest priority
                $q->where('name', 'like', '%' . $searchTerm . '%')
                  ->orWhere('description', 'like', '%' . $searchTerm . '%')
                  ->orWhere('sku', 'like', '%' . $searchTerm . '%');
                
                // Individual word matches
                foreach ($words as $word) {
                    if (strlen($word) > 2) {
                        $q->orWhere('name', 'like', '%' . $word . '%')
                          ->orWhere('description', 'like', '%' . $word . '%');
                    }
                }
                
                // Category name match
                $q->orWhereHas('category', function($categoryQuery) use ($searchTerm) {
                    $categoryQuery->where('name', 'like', '%' . $searchTerm . '%');
                });
            });
            
            // Add relevance scoring
            $query->selectRaw('products.*, 
                (CASE 
                    WHEN name LIKE ? THEN 100
                    WHEN name LIKE ? THEN 80
                    WHEN description LIKE ? THEN 60
                    WHEN sku LIKE ? THEN 40
                    ELSE 20
                END) as relevance_score', 
                [$searchTerm, '%' . $searchTerm . '%', '%' . $searchTerm . '%', '%' . $searchTerm . '%']
            );
        }
        
        return $query;
    }

    /**
     * Apply various filters to the product query
     */
    private function applyFilters($query, Request $request)
    {
        // Category filter
        if ($request->has('category') && $request->category) {
            $query->where('category_id', $request->category);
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
        
        // Size filter
        if ($request->has('sizes') && !empty($request->sizes)) {
            $sizes = is_array($request->sizes) ? $request->sizes : [$request->sizes];
            $query->whereHas('variants', function($q) use ($sizes) {
                $q->whereIn('size', $sizes);
            });
        }
        
        // Color filter
        if ($request->has('colors') && !empty($request->colors)) {
            $colors = is_array($request->colors) ? $request->colors : [$request->colors];
            $query->whereHas('variants', function($q) use ($colors) {
                $q->whereIn('color', $colors);
            });
        }
        
        return $query;
    }

    /**
     * Apply sorting algorithms
     */
    private function applySorting($query, Request $request)
    {
        $sortBy = $request->get('sort', 'relevance');
        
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
    $query->select(
        'products.id', 'products.name', 'products.description', 'products.price',
        'products.stock', 'products.sku', 'products.image', 'products.category_id',
        'products.created_at', 'products.updated_at', 'products.code',
        DB::raw('COUNT(order_items.id) as total_sold')
    )
    ->leftJoin('order_items', 'products.id', '=', 'order_items.product_id')
    ->groupBy(
        'products.id', 'products.name', 'products.description', 'products.price',
        'products.stock', 'products.sku', 'products.image', 'products.category_id',
        'products.created_at', 'products.updated_at', 'products.code'
    )
    ->orderBy('total_sold', 'desc');
    break;

                
           case 'popularity':
    $query->select(
        'products.id', 'products.name', 'products.description', 'products.price',
        'products.stock', 'products.sku', 'products.image', 'products.category_id',
        'products.created_at', 'products.updated_at', 'products.code'
    )
    ->leftJoin('order_items', 'products.id', '=', 'order_items.product_id')
    ->leftJoin('orders', 'order_items.order_id', '=', 'orders.id')
    ->groupBy(
        'products.id', 'products.name', 'products.description', 'products.price',
        'products.stock', 'products.sku', 'products.image', 'products.category_id',
        'products.created_at', 'products.updated_at', 'products.code'
    )
    ->orderByRaw('
        (COUNT(CASE WHEN orders.created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY) THEN 1 END) * 0.5) + 
        (products.stock * 0.3) + 
        (products.price / 1000 * 0.2) DESC
    ');
    break;

                
            case 'relevance':
                if ($request->has('search') && $request->search) {
                    $query->orderBy('relevance_score', 'desc');
                } else {
                    $query->latest('created_at');
                }
                break;
                
            default:
                $query->latest('created_at');
                break;
        }
        
        return $query;
    }

    /**
     * Get search suggestions based on partial input
     */
    private function getSearchSuggestions($searchTerm)
    {
        $suggestions = [];
        
        // Product name suggestions
        $productSuggestions = Product::where('name', 'like', '%' . $searchTerm . '%')
            ->select('name')
            ->distinct()
            ->limit(5)
            ->pluck('name');
        
        // Category suggestions
        $categorySuggestions = Category::where('name', 'like', '%' . $searchTerm . '%')
            ->select('name')
            ->limit(3)
            ->pluck('name');
        
        return [
            'products' => $productSuggestions,
            'categories' => $categorySuggestions
        ];
    }

    /**
     * Display the specified resource with enhanced recommendations
     */
    public function show(Product $product)
    {
        $product->load(['category', 'variants']);
        
        // Get multiple types of related products
        $relatedProducts = $this->getRelatedProducts($product);
        $similarProducts = $this->getSimilarProducts($product);
        $frequentlyBoughtTogether = $this->getFrequentlyBoughtTogether($product);
        
        // Track product view for analytics
        $this->trackProductView($product);
        
        return view('products.show', compact(
            'product', 
            'relatedProducts', 
            'similarProducts', 
            'frequentlyBoughtTogether'
        ));
    }

    /**
     * Show the product review page.
     */
    public function showReview(Product $product)
    {
        $product->load(['category', 'variants', 'reviews.user']);
        return view('products.show_review', compact('product'));
    }
public function toggleActive(Request $request)
{
    $product = Product::findOrFail($request->id);
    $product->is_active = !$product->is_active;
    $product->save();

    return response()->json(['success' => true, 'status' => $product->is_active]);
}

    /**
     * Get related products using multiple algorithms
     */
    private function getRelatedProducts($product)
    {
        // Products from same category with similar price range
        $priceRange = $product->price * 0.3; // 30% price variance
        
        return Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->whereBetween('price', [$product->price - $priceRange, $product->price + $priceRange])
            ->where('stock', '>', 0)
            ->orderByRaw('ABS(price - ?) ASC', [$product->price])
            ->take(4)
            ->get();
    }

    /**
     * Get similar products based on purchase patterns
     */
    private function getSimilarProducts($product)
    {
        // Find products often bought by users who bought this product
        return Product::select('products.*', DB::raw('COUNT(*) as similarity_score'))
            ->join('order_items as oi1', 'products.id', '=', 'oi1.product_id')
            ->join('orders as o1', 'oi1.order_id', '=', 'o1.id')
            ->join('orders as o2', 'o1.user_id', '=', 'o2.user_id')
            ->join('order_items as oi2', 'o2.id', '=', 'oi2.order_id')
            ->where('oi2.product_id', $product->id)
            ->where('products.id', '!=', $product->id)
            ->where('products.stock', '>', 0)
            ->groupBy(
                        'products.id', 'products.name', 'products.description', 'products.price',
                        'products.stock', 'products.sku', 'products.image', 'products.category_id',
                        'products.created_at', 'products.updated_at', 'products.code'
                    )
            ->orderBy('similarity_score', 'desc')
            ->take(4)
            ->get();
    }

    /**
     * Get frequently bought together products
     */
    private function getFrequentlyBoughtTogether($product)
    {
        return Product::select('products.*', DB::raw('COUNT(*) as frequency'))
            ->join('order_items as oi1', 'products.id', '=', 'oi1.product_id')
            ->join('order_items as oi2', 'oi1.order_id', '=', 'oi2.order_id')
            ->where('oi2.product_id', $product->id)
            ->where('products.id', '!=', $product->id)
            ->where('products.stock', '>', 0)
            ->groupBy(
                'products.id', 'products.name', 'products.description', 'products.price',
                'products.stock', 'products.sku', 'products.image', 'products.category_id',
                'products.created_at', 'products.updated_at', 'products.code'
)
            ->orderBy('frequency', 'desc')
            ->take(3)
            ->get();
    }

    /**
     * Track product view for analytics
     */
    private function trackProductView($product)
    {
        // This could be expanded to store in a separate analytics table
        // For now, we'll just increment a view counter if the column exists
        try {
            $product->increment('view_count');
        } catch (\Exception $e) {
            // Column doesn't exist, ignore
        }
    }

    /**
     * Get product recommendations based on user behavior
     */
    public function getRecommendations(Request $request)
    {
        $recommendations = [];
        
        if (auth()->check()) {
            $user = auth()->user();
            
            // Get user's purchase history
            $userProducts = DB::table('order_items')
                ->join('orders', 'order_items.order_id', '=', 'orders.id')
                ->where('orders.user_id', $user->id)
                ->pluck('order_items.product_id')
                ->unique();
            
            if ($userProducts->isNotEmpty()) {
                // Get categories user has purchased from
                $userCategories = Product::whereIn('id', $userProducts)
                    ->pluck('category_id')
                    ->unique();
                
                // Recommend products from those categories
                $recommendations = Product::whereIn('category_id', $userCategories)
                    ->whereNotIn('id', $userProducts)
                    ->where('stock', '>', 0)
                    ->with('category')
                    ->take(8)
                    ->get();
            }
        }
        
        // If no personalized recommendations, get trending products
        if ($recommendations->isEmpty()) {
            $recommendations = Product::select('products.*', DB::raw('COUNT(order_items.id) as order_count'))
                ->leftJoin('order_items', 'products.id', '=', 'order_items.product_id')
                ->leftJoin('orders', 'order_items.order_id', '=', 'orders.id')
                ->where('orders.created_at', '>=', now()->subDays(30))
                ->where('products.stock', '>', 0)
->groupBy(
    'products.id', 'products.name', 'products.description', 'products.price',
    'products.stock', 'products.sku', 'products.image', 'products.category_id',
    'products.created_at', 'products.updated_at', 'products.code'
)
                ->orderBy('order_count', 'desc')
                ->with('category')
                ->take(8)
                ->get();
        }
        
        return response()->json(['recommendations' => $recommendations]);
    }

    /**
     * Advanced search with autocomplete
     */
    public function search(Request $request)
    {
        $query = $request->get('q', '');
        
        if (strlen($query) < 2) {
            return response()->json(['results' => []]);
        }
        
        $products = Product::where('name', 'like', '%' . $query . '%')
            ->orWhere('description', 'like', '%' . $query . '%')
            ->with('category')
            ->take(10)
            ->get()
            ->map(function($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'price' => $product->formatted_price,
                    'category' => $product->category->name,
                    'image' => $product->image ? asset('storage/' . $product->image) : null,
                    'url' => route('products.show', $product)
                ];
            });
        
        return response()->json(['results' => $products]);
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
