<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function stats()
    {
        return response()->json([
            'success' => true,
            'data' => [
                'total_orders' => Order::count(),
                'pending_orders' => Order::where('status', 'pending')->count(),
                'delivery_orders' => Order::where('status', 'on_delivery')->count(),
                'completed_orders' => Order::where('status', 'delivered')->count(),
            ]
        ]);
    }

    public function recentOrders()
    {
        $orders = Order::with(['user', 'driver'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get()
            ->map(function ($order) {
                return [
                    'id' => $order->id,
                    'order_number' => $order->order_number,
                    'customer_name' => $order->user->name ?? 'غير معروف',
                    'total' => $order->total,
                    'status' => $order->status,
                    'created_at' => $order->created_at
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $orders
        ]);
    }
}
