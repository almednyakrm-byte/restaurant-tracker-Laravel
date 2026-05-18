<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| هنا يتم تعريف جميع مسارات الويب (الصفحات) للمشروع
| المسارات تبدأ تلقائياً بـ: http://127.0.0.1:8000/
|
*/

// ================================================================
// 1. المسارات العامة (لا تحتاج تسجيل دخول)
// ================================================================

/**
 * الصفحة الرئيسية - ترحب بالزائر وتعرض الخدمات
 * GET /
 */
Route::get('/', function () {
    return view('welcome');
})->name('home');

/**
 * صفحة قائمة الطعام - تعرض جميع الأطباق والتصنيفات مع سلة مشتريات
 * GET /menu
 */
Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');

/**
 * صفحة تفاصيل طبق معين - تعرض معلومات كاملة عن الوجبة
 * GET /menu/{id}
 */
Route::get('/menu/{id}', [MenuController::class, 'show'])->name('menu.show');


// ================================================================
// 2. مسارات لوحة التحكم العامة (تتطلب مصادقة)
// ================================================================

/**
 * لوحة التحكم الرئيسية - تظهر للمستخدم بعد تسجيل الدخول
 * GET /dashboard
 * @middleware auth, verified
 */
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


// ================================================================
// 3. مسارات المستخدم المسجل (تتطلب مصادقة)
// ================================================================

Route::middleware('auth')->group(function () {

    /**
     * صفحة الملف الشخصي - تعديل بيانات المستخدم
     * GET /profile         - عرض بيانات المستخدم
     * PATCH /profile       - تحديث بيانات المستخدم
     * DELETE /profile      - حذف حساب المستخدم
     */
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    /**
     * صفحة إتمام الطلب - عرض السلة وإنشاء طلب جديد
     * GET /checkout
     */
    Route::get('/checkout', function () {
        return view('checkout');
    })->name('checkout');

    /**
     * صفحة طلباتي - عرض جميع طلبات المستخدم السابقة والحالية
     * GET /orders
     */
    Route::get('/orders', function () {
        return view('orders.index');
    })->name('orders.index');

    /**
     * صفحة تتبع الطلب - عرض خريطة موقع المندوب المباشر
     * GET /track-order
     */
    Route::get('/track-order', function () {
        return view('track-order');
    })->name('track.order');
});


// ================================================================
// 4. مسارات الأدمن (تتطلب مصادقة ودور admin)
// ================================================================

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // الرئيسية
    Route::get('/', [App\Http\Controllers\Admin\AdminController::class, 'dashboard'])->name('dashboard');

    // إدارة الطلبات
    Route::get('/orders', [App\Http\Controllers\Admin\OrderController::class, 'index'])->name('orders');
    Route::get('/orders/{id}', [App\Http\Controllers\Admin\OrderController::class, 'show'])->name('orders.show');
    Route::put('/orders/{id}/status', [App\Http\Controllers\Admin\OrderController::class, 'updateStatus'])->name('orders.update-status');

    // إدارة المناديب
    Route::get('/drivers', [App\Http\Controllers\Admin\DriverController::class, 'index'])->name('drivers');
    Route::post('/drivers', [App\Http\Controllers\Admin\DriverController::class, 'store'])->name('drivers.store');
    Route::put('/drivers/{id}/toggle', [App\Http\Controllers\Admin\DriverController::class, 'toggleAvailability'])->name('drivers.toggle');
    Route::delete('/drivers/{id}', [App\Http\Controllers\Admin\DriverController::class, 'destroy'])->name('drivers.destroy');

    // إدارة قائمة الطعام
    Route::get('/menu', [App\Http\Controllers\Admin\MenuController::class, 'index'])->name('menu');
    Route::post('/menu', [App\Http\Controllers\Admin\MenuController::class, 'store'])->name('menu.store');
    Route::put('/menu/{id}', [App\Http\Controllers\Admin\MenuController::class, 'update'])->name('menu.update');
    Route::delete('/menu/{id}', [App\Http\Controllers\Admin\MenuController::class, 'destroy'])->name('menu.destroy');

    // إدارة العملاء
    Route::get('/customers', [App\Http\Controllers\Admin\AdminController::class, 'customers'])->name('customers');

    // التقارير
    Route::get('/reports', [App\Http\Controllers\Admin\AdminController::class, 'reports'])->name('reports');

    // إدارة المستخدمين والصلاحيات
    Route::get('/users', [App\Http\Controllers\Admin\AdminController::class, 'users'])->name('users');
    Route::post('/users', [App\Http\Controllers\Admin\AdminController::class, 'storeUser'])->name('users.store');
    Route::put('/users/{id}/role', [App\Http\Controllers\Admin\AdminController::class, 'updateRole'])->name('users.role');
    Route::put('/users/{id}/password', [App\Http\Controllers\Admin\AdminController::class, 'updatePassword'])->name('users.password');
    Route::delete('/users/{id}', [App\Http\Controllers\Admin\AdminController::class, 'destroyUser'])->name('users.destroy');
});


// ================================================================
// 5. مسارات المندوب (تتطلب مصادقة ودور driver)
// ================================================================

Route::middleware(['auth', 'driver'])->prefix('driver')->name('driver.')->group(function () {
    Route::get('/', [App\Http\Controllers\Driver\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/order/{id}', [App\Http\Controllers\Driver\DashboardController::class, 'orderDetails'])->name('order.details');
    Route::post('/order/{id}/accept', [App\Http\Controllers\Driver\DashboardController::class, 'acceptOrder'])->name('order.accept');
    Route::post('/order/{id}/complete', [App\Http\Controllers\Driver\DashboardController::class, 'completeOrder'])->name('order.complete');
    Route::post('/update-location', [App\Http\Controllers\Driver\DashboardController::class, 'updateLocation'])->name('update.location');
    Route::post('/toggle-availability', [App\Http\Controllers\Driver\DashboardController::class, 'toggleAvailability'])->name('toggle.availability');
    Route::get('/profile', [App\Http\Controllers\Driver\DashboardController::class, 'profile'])->name('profile');
    Route::put('/profile', [App\Http\Controllers\Driver\DashboardController::class, 'updateProfile'])->name('profile.update');
    Route::put('/password', [App\Http\Controllers\Driver\DashboardController::class, 'updatePassword'])->name('password.update');
});


// ================================================================
// 6. مسارات المصادقة (تسجيل دخول، تسجيل خروج، تسجيل جديد)
// ================================================================

require __DIR__ . '/auth.php';
