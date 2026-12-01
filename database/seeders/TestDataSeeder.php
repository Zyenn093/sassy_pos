<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Category;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class TestDataSeeder extends Seeder
{
    public function run()
    {
        // Create test users
        $users = User::factory(5)->create([
            'password' => Hash::make(Str::random(48)),
        ]);

        // Create test category
        $category = Category::create([
            'name' => 'Test Category',
            'description' => 'Test category for demo',
            'status' => 1,
        ]);

        // Create test products
        $products = Product::factory(3)->create([
            'cat_id' => $category->id,
        ]);

        // Create test order
        $order = Order::create([
            'user_id' => $users->first()->id,
            'order_number' => 'ORD-TEST-001',
            'total_amount' => 25.50,
            'status' => 'completed',
            'payment_method' => 'Cash',
            'payment_status' => 'paid',
            'customer_name' => $users->first()->name,
            'customer_email' => $users->first()->email,
        ]);

        // Create order items
        foreach ($products->take(2) as $product) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'quantity' => 1,
                'unit_price' => $product->price,
                'subtotal' => $product->price,
            ]);
        }

        echo "Test data created successfully!\n";
    }
}
?>

