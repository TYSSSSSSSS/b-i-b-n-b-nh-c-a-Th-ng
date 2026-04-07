<?php

namespace App\Http\Controllers;

use App\Models\Food;
use Illuminate\Http\Request;

class FoodController extends Controller
{
    public function index()
    {
        $foods = Food::all();
        $categories = [
            'Hoa quả' => $foods->where('category', 'Hoa quả'),
            'Thực phẩm khô' => $foods->where('category', 'Thực phẩm khô'),
            'Rau hữu cơ' => $foods->where('category', 'Rau hữu cơ'),
            'Sản phẩm nổi bật' => $foods->where('category', 'Sản phẩm nổi bật'),
        ];
        return view('foods.index', compact('categories'));
    }

    public function show(Food $food)
    {
        return view('foods.show', compact('food'));
    }
}
