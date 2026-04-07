<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Food;
use App\Http\Requests\StoreFoodValidation;
use Illuminate\Http\Request;

class FoodController extends Controller
{
    public function index()
    {
        $foods = Food::all();
        return view('admin.foods.index', compact('foods'));
    }

    public function create()
    {
        return view('admin.foods.create');
    }

    public function store(StoreFoodValidation $request)
    {
        Food::create($request->validated());
        return redirect()->route('admin.foods.index')->with('success', 'Thêm món ăn thành công!');
    }

    public function edit(Food $food)
    {
        return view('admin.foods.edit', compact('food'));
    }

    public function update(StoreFoodValidation $request, Food $food)
    {
        $food->update($request->validated());
        return redirect()->route('admin.foods.index')->with('success', 'Cập nhật món ăn thành công!');
    }

    public function destroy(Food $food)
    {
        $food->delete();
        return redirect()->route('admin.foods.index')->with('success', 'Xóa món ăn thành công!');
    }
}
