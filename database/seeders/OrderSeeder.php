<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use App\Models\Product;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customers = User::where('role', 'customer')->get();
        $products = Product::all();

        // Create sample orders
        $orders = [
            [
                'user_id' => $customers->first()->id,
                'order_number' => Order::generateOrderNumber(),
                'status' => Order::STATUS_DELIVERED,
                'shipping_address' => 'Jl. Merdeka No. 10, Bandung, Jawa Barat 40111',
                'created_at' => now()->subDays(15),
                'updated_at' => now()->subDays(10),
                'items' => [
                    ['product_id' => $products->where('name', 'Kaos Polos Premium')->first()->id, 'quantity' => 2, 'price' => 75000],
                    ['product_id' => $products->where('name', 'Topi Baseball Cap')->first()->id, 'quantity' => 1, 'price' => 65000],
                ]
            ],
            [
                'user_id' => $customers->skip(1)->first()->id,
                'order_number' => Order::generateOrderNumber(),
                'status' => Order::STATUS_SHIPPED,
                'shipping_address' => 'Jl. Sudirman No. 25, Surabaya, Jawa Timur 60271',
                'created_at' => now()->subDays(5),
                'updated_at' => now()->subDays(2),
                'items' => [
                    ['product_id' => $products->where('name', 'Kemeja Formal Putih')->first()->id, 'quantity' => 1, 'price' => 150000],
                    ['product_id' => $products->where('name', 'Celana Chino Khaki')->first()->id, 'quantity' => 1, 'price' => 175000],
                ]
            ],
            [
                'user_id' => $customers->skip(2)->first()->id,
                'order_number' => Order::generateOrderNumber(),
                'status' => Order::STATUS_PAID,
                'shipping_address' => 'Jl. Gatot Subroto No. 15, Yogyakarta, DIY 55224',
                'created_at' => now()->subDays(3),
                'updated_at' => now()->subDays(1),
                'items' => [
                    ['product_id' => $products->where('name', 'Jaket Bomber Classic')->first()->id, 'quantity' => 1, 'price' => 250000],
                ]
            ],
            [
                'user_id' => $customers->skip(3)->first()->id,
                'order_number' => Order::generateOrderNumber(),
                'status' => Order::STATUS_PENDING,
                'shipping_address' => 'Jl. Ahmad Yani No. 88, Medan, Sumatera Utara 20111',
                'created_at' => now()->subDays(1),
                'updated_at' => now()->subDays(1),
                'items' => [
                    ['product_id' => $products->where('name', 'Kaos Distro Sandywear')->first()->id, 'quantity' => 2, 'price' => 95000],
                    ['product_id' => $products->where('name', 'Tas Ransel Canvas')->first()->id, 'quantity' => 1, 'price' => 120000],
                ]
            ],
            [
                'user_id' => $customers->skip(4)->first()->id,
                'order_number' => Order::generateOrderNumber(),
                'status' => Order::STATUS_DELIVERED,
                'shipping_address' => 'Jl. Diponegoro No. 45, Semarang, Jawa Tengah 50241',
                'created_at' => now()->subDays(20),
                'updated_at' => now()->subDays(15),
                'items' => [
                    ['product_id' => $products->where('name', 'Celana Jeans Slim Fit')->first()->id, 'quantity' => 1, 'price' => 200000],
                    ['product_id' => $products->where('name', 'Kaos Vintage Classic')->first()->id, 'quantity' => 1, 'price' => 85000],
                ]
            ],
            [
                'user_id' => $customers->skip(5)->first()->id,
                'order_number' => Order::generateOrderNumber(),
                'status' => Order::STATUS_CANCELLED,
                'shipping_address' => 'Jl. Veteran No. 12, Malang, Jawa Timur 65145',
                'created_at' => now()->subDays(8),
                'updated_at' => now()->subDays(6),
                'items' => [
                    ['product_id' => $products->where('name', 'Kemeja Casual Kotak')->first()->id, 'quantity' => 1, 'price' => 120000],
                ]
            ],
            [
                'user_id' => $customers->first()->id,
                'order_number' => Order::generateOrderNumber(),
                'status' => Order::STATUS_DELIVERED,
                'shipping_address' => 'Jl. Merdeka No. 10, Bandung, Jawa Barat 40111',
                'created_at' => now()->subDays(30),
                'updated_at' => now()->subDays(25),
                'items' => [
                    ['product_id' => $products->where('name', 'Jaket Hoodie Sandywear')->first()->id, 'quantity' => 1, 'price' => 180000],
                    ['product_id' => $products->where('name', 'Topi Baseball Cap')->first()->id, 'quantity' => 2, 'price' => 65000],
                ]
            ],
        ];

        foreach ($orders as $orderData) {
            // Calculate total amount
            $totalAmount = 0;
            foreach ($orderData['items'] as $item) {
                $totalAmount += $item['price'] * $item['quantity'];
            }

            // Create order
            $order = Order::create([
                'user_id' => $orderData['user_id'],
                'order_number' => $orderData['order_number'],
                'total_amount' => $totalAmount,
                'status' => $orderData['status'],
                'shipping_address' => $orderData['shipping_address'],
                'created_at' => $orderData['created_at'],
                'updated_at' => $orderData['updated_at'],
            ]);

            // Create order items
            foreach ($orderData['items'] as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                ]);
            }
        }

        // Create some additional random orders
        for ($i = 0; $i < 10; $i++) {
            $customer = $customers->random();
            $orderProducts = $products->random(rand(1, 3));
            
            $totalAmount = 0;
            $order = Order::create([
                'user_id' => $customer->id,
                'order_number' => Order::generateOrderNumber(),
                'total_amount' => 0, // Will be updated below
                'status' => collect([
                    Order::STATUS_PENDING,
                    Order::STATUS_PAID,
                    Order::STATUS_SHIPPED,
                    Order::STATUS_DELIVERED,
                    Order::STATUS_CANCELLED
                ])->random(),
                'shipping_address' => $customer->address,
                'created_at' => now()->subDays(rand(1, 60)),
            ]);

            foreach ($orderProducts as $product) {
                $quantity = rand(1, 3);
                $price = $product->price;
                $totalAmount += $price * $quantity;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'price' => $price,
                ]);
            }

            // Update total amount
            $order->update(['total_amount' => $totalAmount]);
        }
    }
}
