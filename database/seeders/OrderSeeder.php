<?php

namespace Database\Seeders;

use App\Models\Order;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
      Order::factory()->count(20)->create();
    // order::factory()->create([
    //     'customer_name' => 'John Doe',
    //     'total_price' => 150.75,
    //     'status' => 'completed',
    // ]);
    }
}
