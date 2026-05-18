<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * إنشاء طلب جديد
     * POST /api/customer/orders
     */
    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.menu_item_id' => 'required|exists:menu_items,id',
            'items.*.quantity' => 'required|integer|min:1',
            'address' => 'required|string',
            'phone' => 'required|string',
            'notes' => 'nullable|string'
        ]);

        try {
            DB::beginTransaction();

            $subtotal = 0;
            $orderItems = [];

            // حساب المجموع
            foreach ($request->items as $item) {
                $menuItem = MenuItem::find($item['menu_item_id']);
                $price = $menuItem->discount_price ?? $menuItem->price;
                $subtotal += $price * $item['quantity'];

                $orderItems[] = [
                    'menu_item_id' => $item['menu_item_id'],
                    'quantity' => $item['quantity'],
                    'price' => $price,
                    'notes' => $item['notes'] ?? null
                ];
            }

            // إنشاء الطلب
            $order = Order::create([
                'order_number' => Order::generateOrderNumber(),
                'user_id' => Auth::id(),
                'driver_id' => null,
                'status' => Order::STATUS_PENDING,
                'subtotal' => $subtotal,
                'delivery_fee' => 5.00,
                'total' => $subtotal + 5.00,
                'address' => $request->address,
                'phone' => $request->phone,
                'notes' => $request->notes
            ]);

            // إضافة عناصر الطلب
            foreach ($orderItems as $item) {
                $item['order_id'] = $order->id;
                OrderItem::create($item);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'تم إنشاء الطلب بنجاح',
                'data' => $order->load('items.menuItem')
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * عرض جميع طلبات المستخدم
     * GET /api/customer/orders
     */
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())
            ->with('items.menuItem')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $orders
        ]);
    }

    /**
     * عرض تفاصيل طلب محدد
     * GET /api/customer/orders/{id}
     */
    public function show($id)
    {
        $order = Order::where('user_id', Auth::id())
            ->with(['items.menuItem', 'driver'])
            ->find($id);

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'الطلب غير موجود'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $order
        ]);
    }

    /**
     * إلغاء طلب
     * PUT /api/customer/orders/{id}/cancel
     */
    public function cancel($id)
    {
        $order = Order::where('user_id', Auth::id())
            ->whereIn('status', [Order::STATUS_PENDING, Order::STATUS_CONFIRMED])
            ->find($id);

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'لا يمكن إلغاء هذا الطلب'
            ], 400);
        }

        $order->update(['status' => Order::STATUS_CANCELLED]);

        return response()->json([
            'success' => true,
            'message' => 'تم إلغاء الطلب بنجاح'
        ]);
    }
}
