<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class AdminDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Seed Categories - Cafe Shop
        $categories = [
            ['name' => 'Coffee', 'description' => 'Premium coffee beans and grounds', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Tea', 'description' => 'Various tea selections', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Pastries', 'description' => 'Fresh baked pastries', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Cold Drinks', 'description' => 'Iced coffees and beverages', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Snacks', 'description' => 'Cafe snacks and light bites', 'created_at' => now(), 'updated_at' => now()],
        ];
        
        DB::table('categories')->insert($categories);
        
        // Seed Products - Cafe Items
        $products = [
            ['name' => 'Espresso', 'price' => 3.50, 'qty' => 100, 'description' => 'Single shot espresso', 'img' => 'https://images.unsplash.com/photo-1510707577719-ae7c14805e3a?auto=format&fit=crop&w=800&q=80', 'cat_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Cappuccino', 'price' => 4.50, 'qty' => 80, 'description' => 'Classic cappuccino with foam', 'img' => 'https://images.unsplash.com/photo-1572442388796-11668a67e53d?auto=format&fit=crop&w=800&q=80', 'cat_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Latte', 'price' => 4.50, 'qty' => 75, 'description' => 'Smooth latte with milk', 'img' => 'https://images.unsplash.com/photo-1570968915860-54d5c301fa9f?auto=format&fit=crop&w=800&q=80', 'cat_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Green Tea', 'price' => 3.00, 'qty' => 50, 'description' => 'Organic green tea', 'img' => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?auto=format&fit=crop&w=800&q=80', 'cat_id' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Earl Grey', 'price' => 3.50, 'qty' => 45, 'description' => 'Premium Earl Grey tea', 'img' => 'https://images.unsplash.com/photo-1594631252845-29fc4cc8cde9?auto=format&fit=crop&w=800&q=80', 'cat_id' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Croissant', 'price' => 3.00, 'qty' => 25, 'description' => 'Fresh baked butter croissant', 'img' => 'https://images.unsplash.com/photo-1555507036-ab1f4038808a?auto=format&fit=crop&w=800&q=80', 'cat_id' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Blueberry Muffin', 'price' => 3.50, 'qty' => 15, 'description' => 'Homemade blueberry muffin', 'img' => 'https://images.unsplash.com/photo-1607958996333-41aef7caefaa?auto=format&fit=crop&w=800&q=80', 'cat_id' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Iced Coffee', 'price' => 4.00, 'qty' => 60, 'description' => 'Cold brew iced coffee', 'img' => 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?auto=format&fit=crop&w=800&q=80', 'cat_id' => 4, 'created_at' => now(), 'updated_at' => now()],
        ];
        
        DB::table('tbl_product')->insert($products);
        
        // Seed Users (Customers)
        $users = [
            ['name' => 'John Smith', 'email' => 'john@example.com', 'password' => bcrypt(Str::random(48)), 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Sarah Chen', 'email' => 'sarah@example.com', 'password' => bcrypt(Str::random(48)), 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Mike Johnson', 'email' => 'mike@example.com', 'password' => bcrypt(Str::random(48)), 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Lisa Wong', 'email' => 'lisa@example.com', 'password' => bcrypt(Str::random(48)), 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'David Kim', 'email' => 'david@example.com', 'password' => bcrypt(Str::random(48)), 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Emma Wilson', 'email' => 'emma@example.com', 'password' => bcrypt(Str::random(48)), 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Tom Hardy', 'email' => 'tom@example.com', 'password' => bcrypt(Str::random(48)), 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'James Bond', 'email' => 'james@example.com', 'password' => bcrypt(Str::random(48)), 'created_at' => now(), 'updated_at' => now()],
        ];
        
        DB::table('users')->insert($users);
        
        // Seed Orders
        $orders = [
            ['user_id' => 1, 'order_number' => 'ORD-2847', 'total_amount' => 12.50, 'status' => 'completed', 'payment_method' => 'Cash', 'payment_status' => 'paid', 'created_at' => Carbon::now()->subDays(1), 'updated_at' => Carbon::now()->subDays(1)],
            ['user_id' => 2, 'order_number' => 'ORD-2846', 'total_amount' => 8.00, 'status' => 'processing', 'payment_method' => 'Card', 'payment_status' => 'paid', 'created_at' => Carbon::now()->subDays(1), 'updated_at' => Carbon::now()->subDays(1)],
            ['user_id' => 3, 'order_number' => 'ORD-2845', 'total_amount' => 9.50, 'status' => 'pending', 'payment_method' => 'Card', 'payment_status' => 'unpaid', 'created_at' => Carbon::now()->subDays(2), 'updated_at' => Carbon::now()->subDays(2)],
            ['user_id' => 4, 'order_number' => 'ORD-2844', 'total_amount' => 7.00, 'status' => 'completed', 'payment_method' => 'Mobile Pay', 'payment_status' => 'paid', 'created_at' => Carbon::now()->subDays(2), 'updated_at' => Carbon::now()->subDays(2)],
            ['user_id' => 5, 'order_number' => 'ORD-2843', 'total_amount' => 6.50, 'status' => 'cancelled', 'payment_method' => 'Cash', 'payment_status' => 'refunded', 'created_at' => Carbon::now()->subDays(3), 'updated_at' => Carbon::now()->subDays(3)],
            ['user_id' => 6, 'order_number' => 'ORD-2842', 'total_amount' => 15.00, 'status' => 'completed', 'payment_method' => 'Card', 'payment_status' => 'paid', 'created_at' => Carbon::now()->subDays(3), 'updated_at' => Carbon::now()->subDays(3)],
            ['user_id' => 1, 'order_number' => 'ORD-2841', 'total_amount' => 11.00, 'status' => 'completed', 'payment_method' => 'Cash', 'payment_status' => 'paid', 'created_at' => Carbon::now()->subDays(4), 'updated_at' => Carbon::now()->subDays(4)],
            ['user_id' => 2, 'order_number' => 'ORD-2840', 'total_amount' => 9.00, 'status' => 'completed', 'payment_method' => 'Mobile Pay', 'payment_status' => 'paid', 'created_at' => Carbon::now()->subDays(5), 'updated_at' => Carbon::now()->subDays(5)],
        ];
        
        DB::table('orders')->insert($orders);
        
        // Seed Order Items
        $orderItems = [
            ['order_id' => 1, 'product_id' => 1, 'quantity' => 2, 'unit_price' => 3.50, 'subtotal' => 7.00, 'created_at' => now(), 'updated_at' => now()],
            ['order_id' => 1, 'product_id' => 6, 'quantity' => 1, 'unit_price' => 3.00, 'subtotal' => 3.00, 'created_at' => now(), 'updated_at' => now()],
            ['order_id' => 2, 'product_id' => 8, 'quantity' => 2, 'unit_price' => 4.00, 'subtotal' => 8.00, 'created_at' => now(), 'updated_at' => now()],
            ['order_id' => 3, 'product_id' => 2, 'quantity' => 1, 'unit_price' => 4.50, 'subtotal' => 4.50, 'created_at' => now(), 'updated_at' => now()],
            ['order_id' => 3, 'product_id' => 7, 'quantity' => 1, 'unit_price' => 3.50, 'subtotal' => 3.50, 'created_at' => now(), 'updated_at' => now()],
            ['order_id' => 4, 'product_id' => 3, 'quantity' => 1, 'unit_price' => 4.50, 'subtotal' => 4.50, 'created_at' => now(), 'updated_at' => now()],
            ['order_id' => 4, 'product_id' => 6, 'quantity' => 1, 'unit_price' => 3.00, 'subtotal' => 3.00, 'created_at' => now(), 'updated_at' => now()],
            ['order_id' => 5, 'product_id' => 4, 'quantity' => 2, 'unit_price' => 3.00, 'subtotal' => 6.00, 'created_at' => now(), 'updated_at' => now()],
            ['order_id' => 6, 'product_id' => 2, 'quantity' => 2, 'unit_price' => 4.50, 'subtotal' => 9.00, 'created_at' => now(), 'updated_at' => now()],
            ['order_id' => 6, 'product_id' => 7, 'quantity' => 2, 'unit_price' => 3.50, 'subtotal' => 7.00, 'created_at' => now(), 'updated_at' => now()],
            ['order_id' => 7, 'product_id' => 8, 'quantity' => 2, 'unit_price' => 4.00, 'subtotal' => 8.00, 'created_at' => now(), 'updated_at' => now()],
            ['order_id' => 8, 'product_id' => 1, 'quantity' => 2, 'unit_price' => 3.50, 'subtotal' => 7.00, 'created_at' => now(), 'updated_at' => now()],
        ];
        
        DB::table('order_items')->insert($orderItems);
        
        // Seed Services - Cafe Services
        $services = [
            ['user_id' => 7, 'service_type' => 'reservation', 'description' => 'Table reservation for 4 people', 'price' => 0, 'status' => 'in_progress', 'scheduled_date' => Carbon::today(), 'scheduled_time' => '10:00:00', 'created_at' => now(), 'updated_at' => now()],
            ['user_id' => 6, 'service_type' => 'catering', 'description' => 'Catering for office meeting - 20 people', 'price' => 150, 'status' => 'pending', 'scheduled_date' => Carbon::today(), 'scheduled_time' => '14:00:00', 'created_at' => now(), 'updated_at' => now()],
            ['user_id' => 8, 'service_type' => 'event', 'description' => 'Birthday party setup', 'price' => 200, 'status' => 'pending', 'scheduled_date' => Carbon::today(), 'scheduled_time' => '16:00:00', 'created_at' => now(), 'updated_at' => now()],
            ['user_id' => 1, 'service_type' => 'reservation', 'description' => 'VIP table reservation', 'price' => 25, 'status' => 'pending', 'scheduled_date' => Carbon::today(), 'scheduled_time' => '19:00:00', 'created_at' => now(), 'updated_at' => now()],
            ['user_id' => 3, 'service_type' => 'wifi', 'description' => 'Meeting room with WiFi', 'price' => 15, 'status' => 'completed', 'scheduled_date' => Carbon::yesterday(), 'scheduled_time' => '09:00:00', 'created_at' => Carbon::yesterday(), 'updated_at' => Carbon::yesterday()],
            ['user_id' => 4, 'service_type' => 'takeaway', 'description' => 'Large takeaway order', 'price' => 35, 'status' => 'completed', 'scheduled_date' => Carbon::yesterday(), 'scheduled_time' => '12:00:00', 'created_at' => Carbon::yesterday(), 'updated_at' => Carbon::yesterday()],
        ];
        
        DB::table('services')->insert($services);
        
        $this->command->info('Admin data seeded successfully!');
        $this->command->info('Categories: ' . count($categories));
        $this->command->info('Products: ' . count($products));
        $this->command->info('Users: ' . count($users));
        $this->command->info('Orders: ' . count($orders));
        $this->command->info('Order Items: ' . count($orderItems));
        $this->command->info('Services: ' . count($services));
    }
}

