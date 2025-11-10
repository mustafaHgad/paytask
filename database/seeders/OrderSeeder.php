<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();


        foreach ($users as $user) {
            // create 3 orders per user
            Order::create([
                'user_id' => $user->id,
                'total_price' => 50.00,
                'status' => 'pending',
            ]);


            Order::create([
                'user_id' => $user->id,
                'total_price' => 120.50,
                'status' => 'pending',
            ]);


            Order::create([
                'user_id' => $user->id,
                'total_price' => 80.00,
                'status' => 'pending',
            ]);
        }
    }
}
