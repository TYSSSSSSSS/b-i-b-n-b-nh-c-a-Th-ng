<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = \App\Models\Order::query();

        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        $orders = $query->orderBy('created_at', 'desc')->get();
        return view('admin.orders.index', compact('orders'));
    }

    public function show(\App\Models\Order $order)
    {
        $order->load(['orderDetails.product', 'user']);
        return view('admin.orders.show', compact('order'));
    }

    public function update(Request $request, \App\Models\Order $order)
    {
        $request->validate([
            'status' => 'required|in:mới,đang giao,đã giao,đã hủy',
        ]);

        $oldStatus = $order->status;
        $newStatus = $request->status;

        // Định nghĩa các luồng trạng thái cho phép
        $allowedTransitions = [
            'mới' => ['mới', 'đang giao', 'đã giao', 'đã hủy'],
            'đang giao' => ['đang giao', 'đã giao', 'đã hủy'],
            'đã giao' => ['đã giao'], // Trạng thái cuối, không thể đổi
            'đã hủy' => ['đã hủy'] // Trạng thái cuối, không thể đổi
        ];

        if (!in_array($newStatus, $allowedTransitions[$oldStatus])) {
            return redirect()->back()->with('error', 'Không thể chuyển đơn hàng từ trạng thái "' . $oldStatus . '" sang "' . $newStatus . '".');
        }

        $order->update(['status' => $newStatus]);

        if ($oldStatus != $newStatus) {
            try {
                \Illuminate\Support\Facades\Mail::to($order->email)->send(new \App\Mail\OrderStatusUpdated($order));
            } catch (\Exception $e) {
                \Log::error("Failed to send order status update email: " . $e->getMessage());
            }
        }

        return redirect()->back()->with('success', 'Cập nhật trạng thái đơn hàng thành công!');
    }

    public function destroy(\App\Models\Order $order)
    {
        $order->delete();
        return redirect()->route('admin.orders.index')->with('success', 'Xóa đơn hàng thành công!');
    }
}
