<?php

namespace App\Services;

use App\Models\Order;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\DB;

class OrderService
{
    public function payOrder(Order $order): array
    {
        return DB::transaction(function () use ($order) {
            $user = User::lockForUpdate()->find($order->user_id);

            if (! $user) {
                throw new Exception('User not found');
            }

            // Update order status
            $order->update(['status' => 'paid']);

            // Calculate points
            $pointsToAdd = (int) floor($order->total_price);
            if ($order->total_price >= 100) {
                $pointsToAdd += 10; // bonus points
            }

            // Update user points safely
            $user->increment('points', $pointsToAdd);

            // Refresh instances
            $order->refresh();
            $user->refresh();

            return [
                'order' => $order,
                'user'  => $user,
                'added_points' => $pointsToAdd,
            ];
        });
    }
}
