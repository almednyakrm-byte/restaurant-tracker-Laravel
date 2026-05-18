<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\OrderItem;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        // طلب للعميل customer@restaurant.com (user_id = 3)
        $order = Order::create([
            'order_number' => 'ORD-' . strtoupper(uniqid()),
            'user_id' => 3, // Sara Customer
            'driver_id' => 2, // Ahmed Driver
            'status' => 'on_delivery',
            'subtotal' => 43.00,
            'delivery_fee' => 5.00,
            'total' => 48.00,
            'address' => 'الرياض، حي الملقا، شارع الأمير محمد',
            'phone' => '0500000003',
            'notes' => 'يرجى الاتصال قبل الوصول',
        ]);

        // إضافة عناصر الطلب
        OrderItem::create([
            'order_id' => $order->id,
            'menu_item_id' => 1, // بيتزا مارغريتا
            'quantity' => 1,
            'price' => 25.00,
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'menu_item_id' => 7, // كوكا كولا
            'quantity' => 2,
            'price' => 5.00,
        ]);

        $this->command->info('✅ تم إضافة طلب تجريبي بنجاح!');
    }
}
