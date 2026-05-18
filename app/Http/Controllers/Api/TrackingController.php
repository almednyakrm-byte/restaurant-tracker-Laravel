<?php

/**
 * ملف Controller خاص بتتبع المواقع (Tracking Controller)
 *
 * يتعامل مع تحديث وجلب مواقع مناديب التوصيل بشكل فوري
 * يستخدم مع WebSocket لتحديث المواقع في الوقت الحقيقي
 *
 * @package App\Http\Controllers\Api
 * @author Developer
 * @version 2.0
 */

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DeliveryTracking;  // ✅ مصحح
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class TrackingController extends Controller
{
    /**
     * تحديث موقع المندوب (يتم استدعاؤها كل 5-10 ثوانٍ من تطبيق المندوب)
     *
     * POST /api/tracking/update
     */
    public function updateLocation(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'order_id' => 'required|exists:orders,id',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ], [
            'order_id.required' => 'رقم الطلب مطلوب',
            'order_id.exists' => 'الطلب غير موجود في النظام',
            'latitude.required' => 'خط العرض مطلوب',
            'latitude.between' => 'خط العرض يجب أن يكون بين -90 و 90 درجة',
            'longitude.required' => 'خط الطول مطلوب',
            'longitude.between' => 'خط الطول يجب أن يكون بين -180 و 180 درجة',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'بيانات الموقع غير صالحة',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $order = Order::find($request->order_id);
            $driver = Auth::user();

            if (!$driver->isDriver()) {
                return response()->json([
                    'success' => false,
                    'message' => 'غير مصرح لك بتحديث الموقع - أنت لست مندوب توصيل'
                ], 403);
            }

            if ($order->driver_id !== $driver->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'هذا الطلب ليس مخصصاً لك، لا يمكنك تحديث موقعه'
                ], 403);
            }

            if (in_array($order->status, ['delivered', 'cancelled'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'لا يمكن تحديث الموقع - الطلب ' . $order->status
                ], 400);
            }

            // حفظ موقع المندوب باستخدام DeliveryTracking ✅
            $tracking = DeliveryTracking::create([
                'order_id' => $order->id,
                'driver_id' => $driver->id,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'recorded_at' => now()
            ]);

            // تحديث موقع المندوب في جدول users
            $driver->updateLocation($request->latitude, $request->longitude);

            // تحديث حالة الطلب إذا كان في مرحلة "جاهز"
            if ($order->status === 'ready') {
                $order->update(['status' => 'on_delivery']);
            }

            return response()->json([
                'success' => true,
                'message' => 'تم تحديث موقع التوصيل بنجاح',
                'data' => [
                    'tracking_id' => $tracking->id,
                    'order_id' => $order->id,
                    'latitude' => $request->latitude,
                    'longitude' => $request->longitude,
                    'recorded_at' => $tracking->recorded_at->toDateTimeString(),
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('Error in TrackingController@updateLocation: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء تحديث موقع التوصيل',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * جلب آخر موقع لطلب معين (للعرض على خريطة العميل)
     * GET /api/tracking/order/{orderId}/location
     */
    public function getOrderLocation(int $orderId): JsonResponse
    {
        try {
            $order = Order::with('driver')->find($orderId);

            if (!$order) {
                return response()->json([
                    'success' => false,
                    'message' => 'الطلب غير موجود'
                ], 404);
            }

            $lastLocation = DeliveryTracking::where('order_id', $orderId)
                ->latest('recorded_at')
                ->first();

            if (!$lastLocation || !$order->driver) {
                return response()->json([
                    'success' => true,
                    'message' => 'لم يتم تسجيل أي موقع بعد، أو لم يتم تعيين مندوب',
                    'data' => null,
                ]);
            }

            $lastUpdateMinutes = $lastLocation->recorded_at->diffInMinutes(now());

            return response()->json([
                'success' => true,
                'data' => [
                    'order_id' => $order->id,
                    'order_status' => $order->status,
                    'driver_name' => $order->driver->name,
                    'driver_phone' => $order->driver->phone,
                    'latitude' => $lastLocation->latitude,
                    'longitude' => $lastLocation->longitude,
                    'recorded_at' => $lastLocation->recorded_at->toDateTimeString(),
                    'last_update_minutes_ago' => $lastUpdateMinutes,
                    'is_recent' => $lastUpdateMinutes <= 5,
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('Error in TrackingController@getOrderLocation: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء جلب موقع الطلب',
            ], 500);
        }
    }

    /**
     * جلب تاريخ مسار التوصيل لطلب معين
     * GET /api/tracking/order/{orderId}/history
     */
    public function getTrackingHistory(int $orderId): JsonResponse
    {
        try {
            $order = Order::with('user')->find($orderId);

            if (!$order) {
                return response()->json([
                    'success' => false,
                    'message' => 'الطلب غير موجود'
                ], 404);
            }

            $trackingHistory = DeliveryTracking::where('order_id', $orderId)
                ->with('driver')
                ->orderBy('recorded_at', 'asc')
                ->get();

            return response()->json([
                'success' => true,
                'data' => [
                    'order' => [
                        'id' => $order->id,
                        'order_number' => $order->order_number,
                        'customer_name' => $order->user->name ?? 'غير معروف',
                        'address' => $order->address,
                        'status' => $order->status,
                    ],
                    'tracking_points' => $trackingHistory,
                    'total_points' => $trackingHistory->count(),
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('Error in TrackingController@getTrackingHistory: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء جلب تاريخ التتبع',
            ], 500);
        }
    }

    /**
     * جلب مسار التوصيل الكامل للخريطة
     * GET /api/tracking/order/{orderId}/path
     */
    public function getDeliveryPath(int $orderId): JsonResponse
    {
        try {
            $order = Order::find($orderId);

            if (!$order) {
                return response()->json([
                    'success' => false,
                    'message' => 'الطلب غير موجود'
                ], 404);
            }

            $locations = DeliveryTracking::where('order_id', $orderId)
                ->orderBy('recorded_at', 'asc')
                ->get(['latitude', 'longitude', 'recorded_at']);

            $path = $locations->map(function ($location) {
                return [
                    'lat' => $location->latitude,
                    'lng' => $location->longitude,
                    'time' => $location->recorded_at->toDateTimeString(),
                ];
            });

            return response()->json([
                'success' => true,
                'data' => [
                    'order_id' => $orderId,
                    'current_point' => $path->last(),
                    'path' => $path,
                    'total_points' => $path->count(),
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء جلب مسار التوصيل',
            ], 500);
        }
    }
}
