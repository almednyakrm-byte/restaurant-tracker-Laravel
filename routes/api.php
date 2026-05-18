<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\TrackingController;
use App\Http\Controllers\Api\DriverController;
use App\Http\Controllers\Api\RestaurantController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| هنا يتم تعريف جميع مسارات API الخاصة بالمشروع
|
| ملاحظات مهمة:
| - المسارات العامة: لا تحتاج إلى توكن مصادقة
| - المسارات المحمية: تحتاج إلى توكن (Bearer Token) عبر Sanctum
| - جميع المسارات تبدأ بـ /api تلقائياً
|
| مثال: http://127.0.0.1:8000/api/login
|
*/

// ================================================================
// 1. مسارات الاختبار (Test Routes)
// ================================================================

/**
 * مسار اختبار بسيط للتأكد من أن API يعمل بشكل صحيح
 * GET /api/test
 *
 * @response {"message": "API is working!"}
 */
Route::get('/test', function () {
    return response()->json([
        'success' => true,
        'message' => 'API is working!',
        'version' => '1.0.0'
    ]);
});


// ================================================================
// 2. مسارات المصادقة (Authentication) - عامة
// ================================================================

/**
 * تسجيل مستخدم جديد
 * POST /api/register
 *
 * @bodyParam name string required اسم المستخدم
 * @bodyParam email string required البريد الإلكتروني (يجب أن يكون فريد)
 * @bodyParam password string required كلمة المرور (حد أدنى 8 محارف)
 * @bodyParam password_confirmation string required تأكيد كلمة المرور
 * @bodyParam phone string required رقم الهاتف
 * @bodyParam address string required العنوان
 *
 * @response {"success": true, "message": "تم إنشاء الحساب بنجاح", "data": {"user": {...}, "token": "..."}}
 */
Route::post('/register', [AuthController::class, 'register']);

/**
 * تسجيل دخول المستخدم
 * POST /api/login
 *
 * @bodyParam email string required البريد الإلكتروني
 * @bodyParam password string required كلمة المرور
 *
 * @response {"success": true, "message": "تم تسجيل الدخول بنجاح", "data": {"user": {...}, "token": "..."}}
 */
Route::post('/login', [AuthController::class, 'login']);


// ================================================================
// 3. مسارات قائمة الطعام (Menu) - عامة
// ================================================================

/**
 * جلب قائمة الطعام الكاملة
 * GET /api/menu
 *
 * @response {"success": true, "data": [{"id": 1, "name": "بيتزا", "price": 25.00, ...}]}
 */
Route::get('/menu', [RestaurantController::class, 'getMenu']);

/**
 * جلب تفاصيل وجبة محددة
 * GET /api/menu/{id}
 *
 * @urlParam id integer required معرف الوجبة
 * @response {"success": true, "data": {"id": 1, "name": "بيتزا", ...}}
 */
Route::get('/menu/{id}', [RestaurantController::class, 'getMenuItem']);

/**
 * جلب جميع التصنيفات
 * GET /api/categories
 *
 * @response {"success": true, "data": [{"id": 1, "name": "بيتزا", "icon": "🍕"}, ...]}
 */
Route::get('/categories', [RestaurantController::class, 'getCategories']);


// ================================================================
// 4. مسارات التتبع (Tracking) - عامة (جلب البيانات فقط)
// ================================================================

/**
 * جلب آخر موقع لطلب معين (للعرض على خريطة العميل)
 * GET /api/tracking/order/{orderId}/location
 *
 * @urlParam orderId integer required معرف الطلب
 * @response {"success": true, "data": {"latitude": 24.7136, "longitude": 46.6753, ...}}
 */
Route::get('/tracking/order/{orderId}/location', [TrackingController::class, 'getOrderLocation']);

/**
 * جلب تاريخ مسار التوصيل الكامل لطلب معين
 * GET /api/tracking/order/{orderId}/history
 *
 * @urlParam orderId integer required معرف الطلب
 * @response {"success": true, "data": {"tracking_points": [...], "total_points": 15}}
 */
Route::get('/tracking/order/{orderId}/history', [TrackingController::class, 'getTrackingHistory']);

/**
 * جلب مسار التوصيل الكامل (لرسم الخريطة)
 * GET /api/tracking/order/{orderId}/path
 *
 * @urlParam orderId integer required معرف الطلب
 * @response {"success": true, "data": {"path": [{"lat": 24.71, "lng": 46.67}, ...]}}
 */
Route::get('/tracking/order/{orderId}/path', [TrackingController::class, 'getDeliveryPath']);

/**
 * البحث عن مناديب قريبين من موقع معين
 * GET /api/tracking/nearby-drivers?lat=24.7136&lng=46.6753&radius_km=5
 *
 * @queryParam lat float required خط العرض
 * @queryParam lng float required خط الطول
 * @queryParam radius_km float optional نصف قطر البحث (افتراضي: 5 كم)
 * @response {"success": true, "data": {"drivers": [...], "count": 3}}
 */
Route::get('/tracking/nearby-drivers', [TrackingController::class, 'getNearbyDrivers']);


// ================================================================
// 5. مسارات محمية (Protected Routes) - تتطلب توكن مصادقة
// ================================================================
// جميع المسارات داخل هذا المجموعة تحتاج إلى إرسال توكن Bearer في الـ Header
// مثال: Authorization: Bearer 1|xxxxxxxxxxxxxxxxxxxx
// ================================================================

Route::middleware('auth:sanctum')->group(function () {

    // ---------- 5.1 مسارات المصادقة المحمية ----------

    /**
     * تسجيل الخروج (إبطال التوكن الحالي)
     * POST /api/logout
     *
     * @middleware auth:sanctum
     * @response {"success": true, "message": "تم تسجيل الخروج بنجاح"}
     */
    Route::post('/logout', [AuthController::class, 'logout']);

    /**
     * جلب بيانات المستخدم الحالي
     * GET /api/user
     *
     * @middleware auth:sanctum
     * @response {"success": true, "data": {"id": 1, "name": "Admin", "email": "...", "role": "admin"}}
     */
    Route::get('/user', [AuthController::class, 'user']);
    Route::post('/driver/update-location', [App\Http\Controllers\Driver\DashboardController::class, 'updateLocation']);

    // ---------- 5.2 مسارات التتبع المحمية (تحديث الموقع) ----------
    // هذه المسارات تحتاج إلى أن يكون المستخدم مندوب (Driver)

    /**
     * تحديث موقع المندوب (يستدعيها تطبيق المندوب كل 5-10 ثوانٍ)
     * POST /api/tracking/update
     *
     * @middleware auth:sanctum
     * @bodyParam order_id integer required معرف الطلب
     * @bodyParam latitude float required خط العرض
     * @bodyParam longitude float required خط الطول
     *
     * @response {"success": true, "message": "تم تحديث موقع التوصيل بنجاح"}
     */
    Route::post('/tracking/update', [TrackingController::class, 'updateLocation']);


    // ---------- 5.3 مسارات العميل (Customer) المحمية ----------
    // هذه المسارات تحتاج إلى أن يكون المستخدم عميل (Customer)

    /**
     * إنشاء طلب جديد
     * POST /api/customer/orders
     *
     * @middleware auth:sanctum
     * @bodyParam items array required قائمة الأطباق المطلوبة
     * @bodyParam address string required عنوان التوصيل
     * @bodyParam phone string required رقم الهاتف
     *
     * @response {"success": true, "message": "تم إنشاء الطلب بنجاح", "data": {...}}
     */
    Route::post('/customer/orders', [OrderController::class, 'store']);

    /**
     * جلب جميع طلبات العميل
     * GET /api/customer/orders
     *
     * @middleware auth:sanctum
     * @response {"success": true, "data": [{"id": 1, "status": "pending", ...}]}
     */
    Route::get('/customer/orders', [OrderController::class, 'index']);

    /**
     * جلب تفاصيل طلب محدد
     * GET /api/customer/orders/{id}
     *
     * @middleware auth:sanctum
     * @urlParam id integer required معرف الطلب
     * @response {"success": true, "data": {...}}
     */
    Route::get('/customer/orders/{id}', [OrderController::class, 'show']);

    /**
     * إلغاء طلب (فقط إذا كان في حالة pending أو confirmed)
     * PUT /api/customer/orders/{id}/cancel
     *
     * @middleware auth:sanctum
     * @urlParam id integer required معرف الطلب
     * @response {"success": true, "message": "تم إلغاء الطلب بنجاح"}
     */
    Route::put('/customer/orders/{id}/cancel', [OrderController::class, 'cancel']);

    /**
     * تتبع طلب محدد (للعميل)
     * GET /api/customer/track/{order_id}
     *
     * @middleware auth:sanctum
     * @urlParam order_id integer required معرف الطلب
     * @response {"success": true, "data": {"order": {...}, "status": "on_delivery", "driver_location": {...}}}
     */
    Route::get('/customer/track/{order_id}', [TrackingController::class, 'trackOrder']);


    // ---------- 5.4 مسارات المندوب (Driver) المحمية ----------
    // هذه المسارات تحتاج إلى أن يكون المستخدم مندوب (Driver)

    /**
     * جلب الطلبات المتاحة للتوصيل
     * GET /api/driver/available-orders
     *
     * @middleware auth:sanctum
     * @response {"success": true, "data": [{"id": 1, "customer_name": "...", "address": "..."}]}
     */
    Route::get('/driver/available-orders', [DriverController::class, 'availableOrders']);

    /**
     * قبول طلب للتوصيل
     * POST /api/driver/accept-order/{order_id}
     *
     * @middleware auth:sanctum
     * @urlParam order_id integer required معرف الطلب
     * @response {"success": true, "message": "تم قبول الطلب"}
     */
    Route::post('/driver/accept-order/{order_id}', [DriverController::class, 'acceptOrder']);

    /**
     * تحديث حالة الطلب (قيد التوصيل / تم التوصيل)
     * PUT /api/driver/update-order-status/{order_id}
     *
     * @middleware auth:sanctum
     * @urlParam order_id integer required معرف الطلب
     * @bodyParam status string required الحالة الجديدة (on_delivery أو delivered)
     * @response {"success": true, "message": "تم تحديث الحالة"}
     */
    Route::put('/driver/update-order-status/{order_id}', [DriverController::class, 'updateOrderStatus']);

    /**
     * جلب طلبات المندوب الحالية
     * GET /api/driver/my-orders
     *
     * @middleware auth:sanctum
     * @response {"success": true, "data": [{"id": 1, "status": "on_delivery", ...}]}
     */
    Route::get('/driver/my-orders', [DriverController::class, 'myOrders']);
});


/*
| ================================================================
| ملخص المسارات (Summary)
| ================================================================
|
| المسارات العامة (لا تحتاج توكن):
| - POST   /api/register
| - POST   /api/login
| - GET    /api/test
| - GET    /api/menu
| - GET    /api/menu/{id}
| - GET    /api/categories
| - GET    /api/tracking/order/{orderId}/location
| - GET    /api/tracking/order/{orderId}/history
| - GET    /api/tracking/order/{orderId}/path
| - GET    /api/tracking/nearby-drivers
|
| المسارات المحمية (تتطلب توكن Bearer):
| - POST   /api/logout
| - GET    /api/user
| - POST   /api/tracking/update
| - POST   /api/customer/orders
| - GET    /api/customer/orders
| - GET    /api/customer/orders/{id}
| - PUT    /api/customer/orders/{id}/cancel
| - GET    /api/customer/track/{order_id}
| - GET    /api/driver/available-orders
| - POST   /api/driver/accept-order/{order_id}
| - PUT    /api/driver/update-order-status/{order_id}
| - GET    /api/driver/my-orders
|
*/
