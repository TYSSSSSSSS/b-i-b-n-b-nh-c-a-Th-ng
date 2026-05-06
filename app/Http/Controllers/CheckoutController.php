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
        $cart = session()->get('checkout_items', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Vui lòng chọn ít nhất một sản phẩm để thanh toán.');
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

        $cart = session()->get('checkout_items', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Vui lòng chọn ít nhất một sản phẩm để thanh toán.');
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

            // Points Redemption Logic
            $pointsUsed = 0;
            $pointsDiscount = 0;
            if (Auth::check() && $request->has('use_points') && $request->use_points > 0) {
                $user = Auth::user();
                $pointsToUse = min($request->use_points, $user->loyalty_points);
                
                // Max discount from points is 50% of finalAmount
                $maxPointsDiscount = $finalAmount * 0.5;
                $potentialDiscount = $pointsToUse * 10; // 1 point = 10 VND
                
                if ($potentialDiscount > $maxPointsDiscount) {
                    $pointsDiscount = $maxPointsDiscount;
                    $pointsUsed = ceil($pointsDiscount / 10);
                } else {
                    $pointsDiscount = $potentialDiscount;
                    $pointsUsed = $pointsToUse;
                }
                
                $finalAmount -= $pointsDiscount;
            }

            // Calculate Shipping Fee
            $shippingFee = ($finalAmount >= 500000) ? 0 : 30000;
            $finalAmount += $shippingFee;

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
                'shipping_fee' => $shippingFee,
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

            // Update Loyalty Points
            if (Auth::check()) {
                $user = Auth::user();
                // Deduct points used
                if ($pointsUsed > 0) {
                    $user->loyalty_points = $user->loyalty_points - (int)$pointsUsed;
                }
                // Earn points: 1000 VND = 1 point
                $pointsEarned = floor($finalAmount / 1000);
                $user->loyalty_points = $user->loyalty_points + (int)$pointsEarned;
                $user->save();
                
                // Pass to view
                $order->points_earned = $pointsEarned;
                $order->points_used = $pointsUsed;
            }

            DB::commit();

            // Send Email
            try {
                Mail::to($request->email)->send(new OrderPlaced($order));
            } catch (\Exception $e) {
                // Log error but don't fail the order
                \Log::error("Mail failed: " . $e->getMessage());
            }

            // Remove purchased items from main cart
            $mainCart = session()->get('cart', []);
            foreach ($cart as $id => $details) {
                if (isset($mainCart[$id])) {
                    unset($mainCart[$id]);
                }
            }
            session()->put('cart', $mainCart);
            
            // Sync with DB if logged in
            if (Auth::check()) {
                $user = Auth::user();
                $user->cart_data = $mainCart;
                $user->save();
            }

            // Clear checkout session
            session()->forget('checkout_items');
            session()->forget('coupon');
            return view('oilshop.checkout_success', compact('order'))->with('success', 'Đặt hàng thành công! Bạn đã nhận được ' . number_format($pointsEarned ?? 0) . ' điểm tích lũy.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Đã xảy ra lỗi khi đặt hàng: ' . $e->getMessage());
        }
    }
}
