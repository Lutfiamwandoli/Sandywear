<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereHas('category', function ($categoryQuery) use ($search) {
                      $categoryQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('stock_status')) {
            if ($request->stock_status === 'in_stock') {
                $query->where('stock', '>', 0);
            } elseif ($request->stock_status === 'out_of_stock') {
                $query->where('stock', '<=', 0);
            } elseif ($request->stock_status === 'low_stock') {
                $query->where('stock', '>', 0)->where('stock', '<=', 10);
            }
        }

        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $products = $query->paginate(12);
        $categories = Category::orderBy('name')->get();

        $stats = [
            'total_products' => Product::count(),
            'in_stock_products' => Product::where('stock', '>', 0)->count(),
            'out_of_stock_products' => Product::where('stock', '<=', 0)->count(),
            'low_stock_products' => Product::where('stock', '>', 0)->where('stock', '<=', 10)->count(),
        ];

        return view('admin.products.index', compact('products', 'categories', 'stats'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'code' => 'nullable|string|max:50|unique:products,code',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'sizes.*' => 'nullable|string|max:50',
            'colors.*' => 'nullable|string|max:50',
            'sku' => 'nullable|string|unique:products,sku',
        ]);

        $data = $request->only(['name', 'description', 'price', 'stock', 'category_id', 'code', 'sku']);

        if (empty($data['sku'])) {
            $data['sku'] = strtoupper(uniqid('SKU'));
        }

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
            $data['image'] = $imagePath;
        }

        $product = Product::create($data);

        if ($request->filled('sizes') || $request->filled('colors')) {
            foreach ($request->sizes ?? [] as $size) {
                if (!empty($size)) {
                    $product->variants()->create(['type' => 'size', 'value' => $size]);
                }
            }
            foreach ($request->colors ?? [] as $color) {
                if (!empty($color)) {
                    $product->variants()->create(['type' => 'color', 'value' => $color]);
                }
            }
        }

        return redirect()->route('admin.products.show', $product)
            ->with('success', 'Product created successfully.');
    }

    public function show(Product $product)
    {
        $product->load(['category', 'variants', 'orderItems']);

        $salesStats = [
            'total_sold' => $product->orderItems()->sum('quantity'),
            'total_revenue' => $product->orderItems()->sum(\DB::raw('quantity * price')),
            'orders_count' => $product->orderItems()->distinct('order_id')->count(),
        ];

        return view('admin.products.show', compact('product', 'salesStats'));
    }

    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'sku' => ['nullable', Rule::unique('products')->ignore($product->id)],
        ]);

        $data = $request->only(['name', 'description', 'price', 'stock', 'category_id', 'sku']);

        if (empty($data['sku'])) {
            $data['sku'] = strtoupper(uniqid('SKU'));
        }

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $imagePath = $request->file('image')->store('products', 'public');
            $data['image'] = $imagePath;
        }

        $product->update($data);

        return redirect()->route('admin.products.show', $product)
            ->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        if ($product->orderItems()->exists()) {
            return redirect()->route('admin.products.index')
                ->with('error', 'Cannot delete product that has been ordered.');
        }

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->cartItems()->delete();
        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Product deleted successfully.');
    }

    public function updateStock(Request $request, Product $product)
    {
        $request->validate([
            'stock' => 'required|integer|min:0',
            'action' => 'required|in:set,add,subtract'
        ]);

        $currentStock = $product->stock;
        $newStock = $request->stock;

        switch ($request->action) {
            case 'set':
                $product->update(['stock' => $newStock]);
                break;
            case 'add':
                $product->increment('stock', $newStock);
                break;
            case 'subtract':
                if ($currentStock >= $newStock) {
                    $product->decrement('stock', $newStock);
                } else {
                    return redirect()->back()
                        ->with('error', 'Cannot subtract more stock than available.');
                }
                break;
        }

        return redirect()->route('admin.products.show', $product)
            ->with('success', 'Stock updated successfully.');
    }

    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:delete,update_category,update_stock',
            'product_ids' => 'required|array',
            'product_ids.*' => 'exists:products,id'
        ]);

        $products = Product::whereIn('id', $request->product_ids);

        switch ($request->action) {
            case 'delete':
                $productsWithOrders = $products->whereHas('orderItems')->count();
                if ($productsWithOrders > 0) {
                    return redirect()->back()
                        ->with('error', 'Cannot delete products that have been ordered.');
                }

                foreach ($products->get() as $product) {
                    if ($product->image) {
                        Storage::disk('public')->delete($product->image);
                    }
                    $product->cartItems()->delete();
                }
                
                $deletedCount = $products->delete();
                return redirect()->back()->with('success', "Successfully deleted {$deletedCount} products.");

            case 'update_category':
                $request->validate(['category_id' => 'required|exists:categories,id']);
                $updatedCount = $products->update(['category_id' => $request->category_id]);
                return redirect()->back()->with('success', "Successfully updated category for {$updatedCount} products.");

            case 'update_stock':
                $request->validate([
                    'stock_value' => 'required|integer|min:0',
                    'stock_action' => 'required|in:set,add,subtract'
                ]);

                $updatedCount = 0;
                foreach ($products->get() as $product) {
                    switch ($request->stock_action) {
                        case 'set':
                            $product->update(['stock' => $request->stock_value]);
                            $updatedCount++;
                            break;
                        case 'add':
                            $product->increment('stock', $request->stock_value);
                            $updatedCount++;
                            break;
                        case 'subtract':
                            if ($product->stock >= $request->stock_value) {
                                $product->decrement('stock', $request->stock_value);
                                $updatedCount++;
                            }
                            break;
                    }
                }
                return redirect()->back()->with('success', "Successfully updated stock for {$updatedCount} products.");
        }

        return redirect()->back()->with('error', 'Invalid action.');
    }

    public function export(Request $request)
    {
        $query = Product::with('category');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $products = $query->get();

        $filename = 'products_' . now()->format('Y-m-d_H-i-s') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function() use ($products) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['ID','Name','Category','Price','Stock','SKU','Description','Created At']);

            foreach ($products as $product) {
                fputcsv($file, [
                    $product->id,
                    $product->name,
                    $product->category->name,
                    $product->price,
                    $product->stock,
                    $product->sku,
                    strip_tags($product->description),
                    $product->created_at->format('Y-m-d H:i:s')
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
