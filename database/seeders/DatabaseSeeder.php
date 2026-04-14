<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
public function run(): void
{
    
    $supplier = \App\Models\User::create([
        'name' => 'ABC Supplies',
        'email' => 'supplier@scm.com',
        'password' => bcrypt('password'),
        'role' => 'supplier',
    ]);

    
    $customer = \App\Models\User::create([
        'name' => 'Ahmed Mohamed',
        'email' => 'customer@scm.com',
        'password' => bcrypt('password'),
        'role' => 'customer', 
    ]);

    // 3. إنشاء 10 منتجات وهمية مربوطة بالمورد
    for ($i = 1; $i <= 10; $i++) {
        \App\Models\Product::create([
            'user_id' => $supplier->id,
            'name' => 'product ' . $i,
            'sku' => 'SKU-' . str_pad($i, 3, '0', STR_PAD_LEFT),
            'category' => ['Electronics', 'Furniture', 'Clothing'][rand(0, 2)],
            'stock_quantity' => rand(5, 50),
            'price' => rand(100, 1000),
            'sold_count' => rand(10, 50)
        ]);
    }

    // 4. إنشاء 20 طلب وهمي مربوطة بالعميل وبالمنتجات
    for ($i = 1; $i <= 20; $i++) {
        \App\Models\Order::create([
            'user_id' => $customer->id, 
            'product_id' => rand(1, 10),
            'quantity' => rand(1, 5),
            'total_price' => rand(500, 5000),
            'status' => ['pending', 'processing', 'shipped', 'delivered'][rand(0, 3)],
            'created_at' => now()->subDays(rand(1, 30))
        ]);
    }
}
}
