<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Http\Requests\OrderRequest;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(protected OrderService $orderService){}

    function payNow(OrderRequest $request, Order $order): \Illuminate\Http\JsonResponse
    {
        $data = $request->validated();

        //check if the order belongs to user or not
        if ($order->user_id !== (int) $data['user_id']) {
            return response()->json(['message' => 'Order does not belong to the given user.'], 400);
        }

        //check if the order status is pending
        if ($order->status !== 'pending') {
            return response()->json(['message' => 'The order status must be pending to be paid.'], 422);
        }
        //process the payment by service class and handle exceptions
        try {
            $result = $this->orderService->payOrder($order);

            return response()->json([
                'message' => 'Order paid successfully.',
                'data' => $result,
            ]);
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }

}
