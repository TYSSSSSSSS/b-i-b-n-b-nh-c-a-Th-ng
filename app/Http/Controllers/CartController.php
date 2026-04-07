<?php

namespace App\Http\Controllers;

use App\Models\Food;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        return view('cart.index', compact('cart'));
    }

    public function add(Request $request, $id)
    {
        $food = Food::findOrFail($id);
        $cart = session()->get('cart', []);
        $quantity = $request->input('quantity', 1);

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] += $quantity;
        } else {
            $cart[$id] = [
                "name" => $food->name,
                "quantity" => $quantity,
                "price" => $food->price,
                "image" => $food->image
            ];
        }

        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Đã thêm món ăn vào giỏ hàng!');
    }

    public function remove(Request $request, $id)
    {
        if ($id) {
            $cart = session()->get('cart');
            if (isset($cart[$id])) {
                unset($cart[$id]);
                session()->put('cart', $cart);
            }
            return redirect()->back()->with('success', 'Đã xóa món ăn khỏi giỏ hàng!');
        }
    }

    public function update(Request $request, $id)
    {
        if($id && $request->quantity){
            $cart = session()->get('cart');
            $cart[$id]["quantity"] = $request->quantity;
            session()->put('cart', $cart);
            return redirect()->back()->with('success', 'Giỏ hàng đã được cập nhật thành công!');
        }
        return redirect()->back();
    }
    
    public function clear()
    {
        session()->forget('cart');
        return redirect()->route('cart.index')->with('success', 'Đã xóa toàn bộ giỏ hàng!');
    }

    public function buyNow(Request $request, $id)
    {
        $food = Food::findOrFail($id);
        $quantity = $request->input('quantity', 1);

        $cart = [
            $id => [
                "name" => $food->name,
                "quantity" => $quantity,
                "price" => $food->price,
                "image" => $food->image
            ]
        ];

        session()->put('cart', $cart);
        
        return redirect()->route('checkout.index');
    }
}
