<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Check if sku column exists and handle accordingly
        if (!Schema::hasColumn('products', 'sku')) {
            Schema::table('products', function (Blueprint $table) {
                $table->string('sku')->nullable()->after('stock');
            });
        }
        
        // Generate SKU for existing products that don't have one
        $products = \App\Models\Product::whereNull('sku')->orWhere('sku', '')->get();
        foreach ($products as $product) {
            $product->update(['sku' => 'PROD-' . str_pad($product->id, 6, '0', STR_PAD_LEFT)]);
        }
        
        // Add unique constraint if it doesn't exist
        $indexes = \DB::select("SHOW INDEX FROM products WHERE Key_name = 'products_sku_unique'");
        if (empty($indexes)) {
            Schema::table('products', function (Blueprint $table) {
                $table->unique('sku');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropUnique(['sku']);
            $table->dropColumn('sku');
        });
    }
};
