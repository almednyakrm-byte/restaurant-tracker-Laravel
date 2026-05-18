<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        $menuItems = MenuItem::with('category')->orderBy('category_id')->paginate(20);
        return view('admin.menu.index', compact('menuItems', 'categories'));
    }

    /**
     * إضافة صنف جديد مع رفع الصورة
     */
    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048'  // التحقق من الصورة
        ]);

        $data = $request->all();

        // رفع الصورة إذا وجدت
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads/menu'), $filename);
            $data['image'] = 'uploads/menu/' . $filename;
        }

        MenuItem::create($data);

        return redirect()->route('admin.menu')->with('success', 'تم إضافة الصنف بنجاح');
    }

    /**
     * تحديث صنف مع رفع صورة جديدة
     */
    public function update(Request $request, $id)
    {
        $item = MenuItem::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            if ($item->image && file_exists(public_path($item->image))) {
                unlink(public_path($item->image));
            }
            $image = $request->file('image');
            $filename = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('uploads/menu'), $filename);
            $data['image'] = 'uploads/menu/' . $filename;
        }

        $item->update($data);

        // ✅ أضف هذا السطر بدلاً من return json
        return redirect()->route('admin.menu')->with('success', 'تم تحديث الصنف بنجاح');
    }

    /**
     * حذف صنف مع حذف صورته
     */
    public function destroy($id)
    {
        $item = MenuItem::findOrFail($id);

        // حذف الصورة إذا وجدت
        if ($item->image && file_exists(public_path($item->image))) {
            unlink(public_path($item->image));
        }

        $item->delete();

        return redirect()->route('admin.menu')->with('success', 'تم حذف الصنف بنجاح');
    }
}
