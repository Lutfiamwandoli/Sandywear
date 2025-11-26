<?php

namespace Database\Seeders;

use App\Models\Cart;
use App\Models\User;
use App\Models\Product;
use Illuminate\Database\Seeder;

class CartSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customers = User::where('role', 'customer')->get();
        $products = Product::all();

        // Create sample cart items for some customers
        $cartData = [
            [
                'user_id' => $customers->first()->id,
                'items' => [
                    ['product_id' => $products->where('name', 'Kaos Polos Premium')->first()->id, 'quantity' => 2],
                    ['product_id' => $products->where('name', 'Kemeja Casual Kotak')->first()->id, 'quantity' => 1],
                ]
            ],
            [
                'user_id' => $customers->skip(1)->first()->id,
                'items' => [
                    ['product_id' => $products->where('name', 'Celana Jeans Slim Fit')->first()->id, 'quantity' => 1],
                    ['product_id' => $products->where('name', 'Topi Baseball Cap')->first()->id, 'quantity' => 1],
                    ['product_id' => $products->where('name', 'Jaket Hoodie Sandywear')->first()->id, 'quantity' => 1],
                ]
            ],
            [
                'user_id' => $customers->skip(2)->first()->id,
                'items' => [
                    ['product_id' => $products->where('name', 'Tas Ransel Canvas')->first()->id, 'quantity' => 1],
                ]
            ],
            [
                'user_id' => $customers->skip(3)->first()->id,
                'items' => [
                    ['product_id' => $products->where('name', 'Kaos Distro Sandywear')->first()->id, 'quantity' => 3],
                    ['product_id' => $products->where('name', 'Celana Chino Khaki')->first()->id, 'quantity' => 1],
                ]
            ],
            [
                'user_id' => $customers->skip(4)->first()->id,
                'items' => [
                    ['product_id' => $products->where('name', 'Jaket Bomber Classic')->first()->id, 'quantity' => 1],
                    ['product_id' => $products->where('name', 'Kaos Vintage Classic')->first()->id, 'quantity' => 2],
                ]
            ],
        ];

        foreach ($cartData as $cart) {
            foreach ($cart['items'] as $item) {
                Cart::create([
                    'user_id' => $cart['user_id'],
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'created_at' => now()->subDays(rand(0, 7)),
                    'updated_at' => now()->subDays(rand(0, 3)),
                ]);
            }
        }

        // Create some additional random cart items
        $remainingCustomers = $customers->skip(5);
        foreach ($remainingCustomers as $customer) {
            // 50% chance this customer has items in cart
            if (rand(0, 1)) {
                $numItems = rand(1, 4);
                $selectedProducts = $products->random($numItems);
                
                foreach ($selectedProducts as $product) {
                    Cart::create([
                        'user_id' => $customer->id,
                        'product_id' => $product->id,
                        'quantity' => rand(1, 3),
                        'created_at' => now()->subDays(rand(0, 14)),
                        'updated_at' => now()->subDays(rand(0, 7)),
                    ]);
                }
            }
        }
    }
}
