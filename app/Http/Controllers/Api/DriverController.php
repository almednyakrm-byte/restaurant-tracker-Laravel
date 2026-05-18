<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class DriverController extends Controller
{
    /**
     * قبول طلب للتوصيل
     */
    public function acceptOrder($order_id)
    {
        try {
            $driver = auth()->user();

            if (!$driver->isDriver()) {
                return response()->json(['success' => false, 'message' => 'غير مصرح'], 403);
            }

            // التحقق من أن الطلب لم يتم قبوله من قبل مندوب آخر
            $order = Order::where('status', 'ready')
                ->whereNull('driver_id')
                ->find($order_id);

            if (!$order) {
                return response()->json([
                    'success' => false,
                    'message' => 'الطلب غير متاح للتوصيل (تم قبوله من قبل مندوب آخر أو غير موجود)'
                ], 400);
            }

            // تعيين المندوب (هنا فقط يتم التعيين)
            $order->update([
                'driver_id' => $driver->id,
                'status' => 'on_delivery'
            ]);

            return response()->json([
                'success' => true,
                'message' => 'تم قبول الطلب بنجاح',
                'data' => $order
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * طلبات المندوب الحالية
     */
    public function myOrders(): JsonResponse
    {
        try {
            $driver = auth()->user();

            if (!$driver->isDriver()) {
                return response()->json([
                    'success' => false,
                    'message' => 'غير مصرح'
                ], 403);
            }

            $orders = Order::where('driver_id', $driver->id)
                ->whereIn('status', ['on_delivery'])
                ->get();

            return response()->json([
                'success' => true,
                'data' => $orders
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ'
            ], 500);
        }
    }
}
