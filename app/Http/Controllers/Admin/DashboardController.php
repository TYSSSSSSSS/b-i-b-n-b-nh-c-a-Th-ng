<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use App\Models\Category;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'users' => \App\Models\User::count(),
            'products' => \App\Models\Product::count(),
            'orders' => \App\Models\Order::count(),
            'revenue' => \App\Models\Order::where('status', 'đã giao')->sum('total_amount'),
            'categories' => \App\Models\Category::count(),
        ];

        $latest_orders = \App\Models\Order::orderBy('created_at', 'desc')->take(5)->get();

        return view('admin.index', compact('stats', 'latest_orders'));
    }
}
