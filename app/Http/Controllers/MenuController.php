<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        $categories = Category::where('is_active', true)->orderBy('order')->get();
        $menuItems = MenuItem::where('is_available', true)->with('category')->get();

        return view('menu.index', compact('categories', 'menuItems'));
    }

    public function show($id)
    {
        $item = MenuItem::with('category')->findOrFail($id);
        return view('menu.show', compact('item'));
    }
}
