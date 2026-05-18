<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DriverController extends Controller
{
    /**
     * عرض جميع المناديب
     */
    public function index()
    {
        $drivers = User::where('role', 'driver')->orderBy('created_at', 'desc')->paginate(15);
        return view('admin.drivers.index', compact('drivers'));
    }

    /**
     * إضافة مندوب جديد
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'phone' => 'required|string',
            'password' => 'required|min:8'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'role' => 'driver',
            'is_available' => true
        ]);

        return redirect()->route('admin.drivers')->with('success', 'تم إضافة المندوب بنجاح');
    }

    /**
     * تحديث حالة توفر المندوب
     */
    public function toggleAvailability($id)
    {
        $driver = User::findOrFail($id);
        $driver->is_available = !$driver->is_available;
        $driver->save();

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث حالة المندوب'
        ]);
    }

    /**
     * حذف مندوب
     */
    public function destroy($id)
    {
        $driver = User::findOrFail($id);
        $driver->delete();

        return redirect()->route('admin.drivers')->with('success', 'تم حذف المندوب بنجاح');
    }
}
