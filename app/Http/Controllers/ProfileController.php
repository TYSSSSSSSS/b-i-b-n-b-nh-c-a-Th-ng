<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Order;
use App\Models\Favorite;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('oilshop.profile', compact('user'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        $user = Auth::user();
        $user->name = $request->name;
        $user->phone = $request->phone;
        $user->address = $request->address;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->back()->with('success', 'Cập nhật thông tin thành công!');
    }

    public function orders()
    {
        $orders = Order::where('user_id', Auth::id())->orderBy('created_at', 'desc')->get();
        return view('oilshop.order_history', compact('orders'));
    }

    public function orderDetail($id)
    {
        $order = Order::where('id', $id)->where('user_id', Auth::id())->with('orderDetails.product')->firstOrFail();
        return view('oilshop.order_detail', compact('order'));
    }

    public function favorites()
    {
        $user = Auth::user();
        $favorites = $user->favorites()->with('product.category')->get();
        return view('oilshop.favorites', compact('favorites'));
    }

    public function toggleFavorite($productId)
    {
        $userId = Auth::id();
        $favorite = Favorite::where('user_id', $userId)->where('product_id', $productId)->first();

        if ($favorite) {
            $favorite->delete();
        } else {
            Favorite::create([
                'user_id' => $userId,
                'product_id' => $productId,
            ]);
        }

        return redirect()->back();
    }
    public function destroy()
    {
        $user = Auth::user();
        
        if ($user->is_admin) {
            return redirect()->back()->with('error', 'Quản trị viên không thể tự xóa tài khoản tại đây.');
        }

        Auth::logout();
        $user->delete();

        session()->invalidate();
        session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Tài khoản của bạn đã được xóa thành công.');
    }
}
