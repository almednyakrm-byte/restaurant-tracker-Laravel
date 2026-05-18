<?php

namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use App\Models\DeliveryTracking;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class DashboardController extends Controller
{
    /**
     * عرض لوحة تحكم المندوب
     */
    public function index()
    {
        $driver = Auth::user();

        // الطلبات المتاحة للتوصيل
        $availableOrders = Order::where('status', 'ready')
            ->whereNull('driver_id')
            ->with('user')
            ->get();

        // طلباتي الحالية
        $myOrders = Order::where('driver_id', $driver->id)
            ->whereIn('status', ['on_delivery'])
            ->with('user')
            ->get();

        // الطلبات المكتملة اليوم
        $completedToday = Order::where('driver_id', $driver->id)
            ->where('status', 'delivered')
            ->whereDate('delivered_at', today())
            ->count();

        // إجمالي الطلبات المكتملة
        $totalCompleted = Order::where('driver_id', $driver->id)
            ->where('status', 'delivered')
            ->count();

        return view('driver.dashboard', compact(
            'driver',
            'availableOrders',
            'myOrders',
            'completedToday',
            'totalCompleted'
        ));
    }

    /**
     * عرض تفاصيل طلب محدد
     */
    public function orderDetails($id)
    {
        $driver = Auth::user();

        $order = Order::where('driver_id', $driver->id)
            ->orWhere(function ($q) use ($id) {
                $q->where('id', $id)->where('status', 'ready')->whereNull('driver_id');
            })
            ->with(['user', 'items.menuItem'])
            ->findOrFail($id);

        return view('driver.order-details', compact('order'));
    }

    /**
     * قبول طلب
     */
    public function acceptOrder($id)
    {
        $driver = Auth::user();

        $order = Order::where('status', 'ready')
            ->whereNull('driver_id')
            ->find($id);

        if (!$order) {
            return redirect()->back()->with('error', 'الطلب غير متاح للتوصيل');
        }

        $order->update([
            'driver_id' => $driver->id,
            'status' => 'on_delivery'
        ]);

        return redirect()->route('driver.dashboard')->with('success', 'تم قبول الطلب بنجاح');
    }

    /**
     * تحديث موقع المندوب
     */
    public function updateLocation(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric'
        ]);

        $driver = Auth::user();

        DeliveryTracking::create([
            'order_id' => $request->order_id,
            'driver_id' => $driver->id,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'recorded_at' => now()
        ]);

        // تحديث موقع المندوب الحالي
        $driver->updateLocation($request->latitude, $request->longitude);

        return response()->json(['success' => true]);
    }

    /**
     * تغيير حالة الطلب إلى تم التوصيل
     */
    public function completeOrder($id)
    {
        $driver = Auth::user();

        $order = Order::where('driver_id', $driver->id)
            ->where('status', 'on_delivery')
            ->find($id);

        if (!$order) {
            return redirect()->back()->with('error', 'لا يمكن إكمال هذا الطلب');
        }

        $order->update([
            'status' => 'delivered',
            'delivered_at' => now()
        ]);

        return redirect()->route('driver.dashboard')->with('success', 'تم تسليم الطلب بنجاح');
    }

    /**
     * تبديل حالة التوفر
     */
    public function toggleAvailability()
    {
        $driver = Auth::user();
        $driver->is_available = !$driver->is_available;
        $driver->save();

        $status = $driver->is_available ? 'متفرغ' : 'غير متفرغ';
        return redirect()->back()->with('success', "تم تغيير حالتك إلى: $status");
    }
    public function profile()
    {
        return view('driver.profile');
    }

    public function updateProfile(Request $request)
    {
        $driver = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string',
            'address' => 'nullable|string'
        ]);

        $driver->update($request->only('name', 'phone', 'address'));

        return redirect()->back()->with('success', 'تم تحديث الملف الشخصي بنجاح');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:8|confirmed'
        ]);

        $driver = Auth::user();

        if (!Hash::check($request->current_password, $driver->password)) {
            return back()->with('error', 'كلمة المرور الحالية غير صحيحة');
        }

        $driver->password = Hash::make($request->password);
        $driver->save();

        return redirect()->back()->with('success', 'تم تغيير كلمة المرور بنجاح');
    }
}
