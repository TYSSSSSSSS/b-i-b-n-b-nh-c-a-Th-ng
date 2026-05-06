<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    private function syncCartWithDatabase()
    {
        if (auth()->check()) {
            $user = auth()->user();
            $user->cart_data = session()->get('cart', []);
            $user->save();
        }
    }

    public function index()
    {
        $cart = session()->get('cart', []);
        return view('oilshop.cart', compact('cart'));
    }

    public function add(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $cart = session()->get('cart', []);
        $quantity = $request->input('quantity', 1);

        $price = $product->discount_price ?? $product->price;

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] += $quantity;
        } else {
            $cart[$id] = [
                "name" => $product->name,
                "quantity" => $quantity,
                "price" => $price,
                "image" => $product->image
            ];
        }

        session()->put('cart', $cart);
        $this->syncCartWithDatabase();
        return redirect()->back()->with('success', 'Đã thêm sản phẩm vào giỏ hàng!');
    }

    public function remove(Request $request, $id)
    {
        if ($id) {
            $cart = session()->get('cart');
            if (isset($cart[$id])) {
                unset($cart[$id]);
                session()->put('cart', $cart);
                $this->syncCartWithDatabase();
            }
            return redirect()->back()->with('success', 'Đã xóa sản phẩm khỏi giỏ hàng!');
        }
    }

    public function update(Request $request, $id)
    {
        if($id && $request->quantity){
            $cart = session()->get('cart');
            $cart[$id]["quantity"] = $request->quantity;
            session()->put('cart', $cart);
            $this->syncCartWithDatabase();
            return redirect()->back()->with('success', 'Giỏ hàng đã được cập nhật thành công!');
        }
        return redirect()->back();
    }
    
    public function clear()
    {
        session()->forget('cart');
        $this->syncCartWithDatabase();
        return redirect()->route('cart.index')->with('success', 'Đã xóa toàn bộ giỏ hàng!');
    }

    public function buyNow(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $quantity = $request->input('quantity', 1);
        $price = $product->discount_price ?? $product->price;

        $cart = session()->get('cart', []);
        
        if (isset($cart[$id])) {
            $cart[$id]['quantity'] += $quantity;
        } else {
            $cart[$id] = [
                "name" => $product->name,
                "quantity" => $quantity,
                "price" => $price,
                "image" => $product->image
            ];
        }

        session()->put('cart', $cart);
        $this->syncCartWithDatabase();
        
        return redirect()->route('cart.index');
    }

    public function applyCoupon(Request $request)
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Vui lòng đăng nhập để sử dụng mã giảm giá.');
        }

        $code = $request->coupon_code;
        $coupon = \App\Models\Coupon::where('code', $code)->first();

        if (!$coupon) {
            return redirect()->back()->with('error', 'Mã giảm giá không tồn tại.');
        }

        if (\Carbon\Carbon::parse($coupon->expiry_date)->isPast()) {
            return redirect()->back()->with('error', 'Mã giảm giá đã hết hạn.');
        }

        session()->put('coupon', [
            'code' => $coupon->code,
            'type' => $coupon->type,
            'value' => $coupon->value,
        ]);

        return redirect()->back()->with('success', 'Đã áp dụng mã giảm giá thành công!');
    }

    public function removeCoupon()
    {
        session()->forget('coupon');
        return redirect()->back()->with('success', 'Đã xóa mã giảm giá.');
    }

    public function checkoutSelection(Request $request)
    {
        $selected_ids = $request->input('selected_items', []);
        
        if (empty($selected_ids)) {
            return redirect()->back()->with('error', 'Vui lòng chọn ít nhất một sản phẩm để thanh toán.');
        }

        $cart = session()->get('cart', []);
        $checkout_items = [];

        foreach ($selected_ids as $id) {
            if (isset($cart[$id])) {
                $checkout_items[$id] = $cart[$id];
            }
        }

        if (empty($checkout_items)) {
            return redirect()->back()->with('error', 'Sản phẩm đã chọn không hợp lệ hoặc không có trong giỏ hàng.');
        }

        session()->put('checkout_items', $checkout_items);
        return redirect()->route('checkout.index');
    }
}
