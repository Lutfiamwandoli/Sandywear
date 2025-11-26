<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    /**
     * Display a listing of categories for admin
     */
    public function index(Request $request)
    {
        $query = Category::withCount('products');

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Sort by
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $categories = $query->paginate(12);

        // Get statistics
        $stats = [
            'total_categories' => Category::count(),
            'categories_with_products' => Category::has('products')->count(),
            'empty_categories' => Category::doesntHave('products')->count(),
            'total_products' => Category::withCount('products')->get()->sum('products_count'),
        ];

        return view('admin.categories.index', compact('categories', 'stats'));
    }

    /**
     * Show the form for creating a new category
     */
    public function create()
    {
        return view('admin.categories.create');
    }

    /**
     * Store a newly created category in storage
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->only(['name', 'description']);

        // Handle image upload
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('categories', 'public');
            $data['image'] = $imagePath;
        }

        $category = Category::create($data);

        return redirect()->route('admin.categories.index', $category)
            ->with('success', 'Category created successfully.');
    }

    /**
     * Display the specified category
     */
    public function show(Category $category)
    {
        $category->load(['products' => function ($query) {
            $query->latest()->take(10);
        }]);
        
        // Get statistics for this category
        $stats = [
            'total_products' => $category->products()->count(),
            'in_stock_products' => $category->products()->where('stock', '>', 0)->count(),
            'out_of_stock_products' => $category->products()->where('stock', '<=', 0)->count(),
            'total_value' => $category->products()->sum(\DB::raw('price * stock')),
        ];

        return view('admin.categories.show', compact('category', 'stats'));
    }

    /**
     * Show the form for editing the specified category
     */
    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    /**
     * Update the specified category in storage
     */
    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('categories', 'name')->ignore($category->id)
            ],
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->only(['name', 'description']);

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($category->image) {
                Storage::disk('public')->delete($category->image);
            }
            
            $imagePath = $request->file('image')->store('categories', 'public');
            $data['image'] = $imagePath;
        }

        $category->update($data);

        return redirect()->route('admin.categories.index', $category)
            ->with('success', 'Category updated successfully.');
    }

    /**
     * Remove the specified category from storage
     */
    public function destroy(Category $category)
    {
        // Check if category has products
        if ($category->products()->exists()) {
            return redirect()->route('admin.categories.index')
                ->with('error', 'Cannot delete category that has products. Please move or delete all products first.');
        }

        // Delete image if exists
        if ($category->image) {
            Storage::disk('public')->delete($category->image);
        }

        // Delete category
        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category deleted successfully.');
    }

    /**
     * Bulk actions for categories
     */
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:delete',
            'category_ids' => 'required|array',
            'category_ids.*' => 'exists:categories,id'
        ]);

        $categories = Category::whereIn('id', $request->category_ids);

        switch ($request->action) {
            case 'delete':
                // Check if any categories have products
                $categoriesWithProducts = $categories->has('products')->count();
                if ($categoriesWithProducts > 0) {
                    return redirect()->back()
                        ->with('error', 'Cannot delete categories that have products.');
                }

                // Delete images and categories
                foreach ($categories->get() as $category) {
                    if ($category->image) {
                        Storage::disk('public')->delete($category->image);
                    }
                }
                
                $deletedCount = $categories->delete();
                
                return redirect()->back()
                    ->with('success', "Successfully deleted {$deletedCount} categories.");
        }

        return redirect()->back()->with('error', 'Invalid action.');
    }

    /**
     * Export categories to CSV
     */
    public function export(Request $request)
    {
        $query = Category::withCount('products');

        // Apply same filters as index
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $categories = $query->get();

        $filename = 'categories_' . now()->format('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function() use ($categories) {
            $file = fopen('php://output', 'w');
            
            // CSV headers
            fputcsv($file, [
                'ID',
                'Name',
                'Description',
                'Products Count',
                'Created At'
            ]);

            // CSV data
            foreach ($categories as $category) {
                fputcsv($file, [
                    $category->id,
                    $category->name,
                    strip_tags($category->description ?? ''),
                    $category->products_count,
                    $category->created_at->format('Y-m-d H:i:s')
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Move products from one category to another
     */
    public function moveProducts(Request $request, Category $category)
    {
        $request->validate([
            'target_category_id' => 'required|exists:categories,id|different:' . $category->id,
            'product_ids' => 'nullable|array',
            'product_ids.*' => 'exists:products,id'
        ]);

        $targetCategory = Category::findOrFail($request->target_category_id);

        // If specific products are selected, move only those
        if ($request->filled('product_ids')) {
            $products = $category->products()->whereIn('id', $request->product_ids);
            $movedCount = $products->count();
            $products->update(['category_id' => $targetCategory->id]);
        } else {
            // Move all products from this category
            $movedCount = $category->products()->count();
            $category->products()->update(['category_id' => $targetCategory->id]);
        }

        return redirect()->route('admin.categories.index', $category)
            ->with('success', "Successfully moved {$movedCount} products to {$targetCategory->name}.");
    }
}
