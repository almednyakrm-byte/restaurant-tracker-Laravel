<?php

/**
 * ملف Controller للوحة تحكم المدير (Admin Dashboard Controller)
 *
 * يتعامل مع صفحات وإحصائيات المدير:
 * - عرض لوحة التحكم الرئيسية
 * - إدارة الطلبات
 * - إدارة المندوبين
 *
 * @package App\Http\Controllers\Admin
 * @author Developer
 * @version 1.0
 */

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * عرض لوحة التحكم الرئيسية
     *
     * @return \Illuminate\View\View
     *
     * GET /admin
     */
    public function index()
    {
        // جلب الإحصائيات الرئيسية
        $stats = [
            'total_orders_today' => Order::today()->count(),
            'total_revenue_today' => Order::today()->sum('total_price'),
            'active_orders' => Order::active()->count(),
            'available_drivers' => User::where('role', 'driver')->where('is_available', true)->count(),
            'total_drivers' => User::where('role', 'driver')->count(),
            'total_customers' => User::where('role', 'customer')->count(),
        ];

        // جلب آخر 10 طلبات
        $recentOrders = Order::with('driver')
            ->latest()
            ->take(10)
            ->get();

        // جلب الطلبات حسب الحالة
        $ordersByStatus = DB::table('restaurant_orders')
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->get();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'ordersByStatus'));
    }

    /**
     * عرض صفحة إدارة الطلبات
     *
     * @param Request $request
     * @return \Illuminate\View\View
     *
     * GET /admin/orders
     */
    public function orders(Request $request)
    {
        $query = Order::with('driver');

        // فلترة حسب الحالة
        if ($request->has('status') && $request->status != 'all') {
            $query->where('status', $request->status);
        }

        $orders = $query->latest()->paginate(20);

        return view('admin.orders', compact('orders'));
    }

    /**
     * عرض صفحة إدارة المندوبين
     *
     * @return \Illuminate\View\View
     *
     * GET /admin/drivers
     */
    public function drivers()
    {
        $drivers = User::where('role', 'driver')
            ->withCount('orders')
            ->latest()
            ->paginate(20);

        return view('admin.drivers', compact('drivers'));
    }

    /**
     * عرض تفاصيل مندوب معين
     *
     * @param int $id
     * @return \Illuminate\View\View
     */
    public function driverDetails(int $id)
    {
        $driver = User::where('role', 'driver')->findOrFail($id);
        $orders = Order::forDriver($id)->latest()->take(50)->get();

        return view('admin.driver-details', compact('driver', 'orders'));
    }
}
