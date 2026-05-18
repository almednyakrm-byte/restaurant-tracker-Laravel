<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Http\Request;

class RestaurantController extends Controller
{
    /**
     * الحصول على قائمة الطعام الكاملة
     * GET /api/menu
     */
    public function getMenu()
    {
        $menuItems = MenuItem::with('category')->where('is_available', true)->get();

        return response()->json([
            'success' => true,
            'message' => 'قائمة الطعام',
            'data' => $menuItems
        ]);
    }

    /**
     * الحصول على تفاصيل وجبة محددة
     * GET /api/menu/{id}
     */
    public function getMenuItem($id)
    {
        $item = MenuItem::with('category')->find($id);

        if (!$item) {
            return response()->json([
                'success' => false,
                'message' => 'الوجبة غير موجودة'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'تفاصيل الوجبة',
            'data' => $item
        ]);
    }

    /**
     * الحصول على جميع التصنيفات
     * GET /api/categories
     */
    public function getCategories()
    {
        $categories = Category::where('is_active', true)->orderBy('order')->get();

        return response()->json([
            'success' => true,
            'message' => 'تصنيفات الطعام',
            'data' => $categories
        ]);
    }
}
