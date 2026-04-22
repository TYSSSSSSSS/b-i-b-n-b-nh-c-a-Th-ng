<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderPlaced;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('home')->with('error', 'Giỏ hàng của bạn đang trống.');
        }

        return view('oilshop.checkout', compact('cart'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'customer_address' => 'required|string|max:255',
            'email' => 'required|email',
        ]);

        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('home')->with('error', 'Giỏ hàng của bạn đang trống.');
        }

        DB::beginTransaction();

        try {
            $totalAmount = 0;
            foreach ($cart as $details) {
                $totalAmount += $details['price'] * $details['quantity'];
            }

            // Dynamic Coupon Logic
            $discount = 0;
            $couponId = null;
            if (session()->has('coupon')) {
                $couponData = session('coupon');
                $coupon = \App\Models\Coupon::where('code', $couponData['code'])->first();
                if ($coupon) {
                    $couponId = $coupon->id;
                    if ($coupon->type == 'percent') {
                        $discount = $totalAmount * ($coupon->value / 100);
                    } else {
                        $discount = $coupon->value;
                    }
                }
            }
            
            $finalAmount = $totalAmount - $discount;

            $order = Order::create([
                'user_id' => Auth::id(),
                'customer_name' => $request->customer_name,
                'customer_phone' => $request->customer_phone,
                'customer_address' => $request->customer_address,
                'email' => $request->email,
                'note' => $request->note,
                'total_amount' => $finalAmount,
                'status' => 'mới',
                'payment_method' => $request->payment_method ?? 'COD',
                'shipping_fee' => 0,
                'coupon_id' => $couponId
            ]);

            foreach ($cart as $id => $details) {
                OrderDetail::create([
                    'order_id' => $order->id,
                    'product_id' => $id,
                    'quantity' => $details['quantity'],
                    'price' => $details['price'],
                ]);
                
                // Update stock
                $product = Product::find($id);
                if ($product) {
                    $product->decrement('stock', $details['quantity']);
                }
            }

            DB::commit();

            // Send Email
            try {
                Mail::to($request->email)->send(new OrderPlaced($order));
            } catch (\Exception $e) {
                // Log error but don't fail the order
                \Log::error("Mail failed: " . $e->getMessage());
            }

            session()->forget('cart');
            session()->forget('coupon');
            return view('oilshop.checkout_success', compact('order'))->with('success', 'Đặt hàng thành công!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Đã xảy ra lỗi khi đặt hàng: ' . $e->getMessage());
        }
    }
}
