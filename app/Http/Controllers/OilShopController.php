<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Slide;
use Illuminate\Support\Str;

class OilShopController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();

        if ($request->has('s') && $request->s != '') {
            $search = $request->s;
            $query->where('name', 'like', '%' . $search . '%');
            $all_products = $query->paginate(12);
            return view('oilshop.search', compact('all_products', 'search'));
        }

        if ($request->has('vehicle_type')) {
            $query->where('vehicle_type', $request->vehicle_type);
        }

        $new_products = Product::where('is_new', true)->take(4)->get();
        $sale_products = Product::where('is_sale', true)->take(4)->get();
        $recommended_products = Product::where('is_featured', true)->take(4)->get();
        $all_products = $query->paginate(12);
        
        $slides = Slide::where('status', true)->get();

        return view('oilshop.index', compact('new_products', 'sale_products', 'recommended_products', 'all_products', 'slides'));
    }

    public function show($id)
    {
        $product = Product::with('reviews.user')->findOrFail($id);
        $related_products = Product::where('category_id', $product->category_id)->where('id', '!=', $id)->take(4)->get();
        return view('oilshop.product', compact('product', 'related_products'));
    }

    public function postReview(Request $request, $id)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:1000',
        ]);

        \App\Models\Review::create([
            'product_id' => $id,
            'user_id' => auth()->id(),
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return redirect()->back()->with('success', 'Cảm ơn bạn đã đánh giá sản phẩm!');
    }

    public function searchSuggestions(Request $request)
    {
        $query = $request->q;
        if (!$query) return response()->json([]);

        $products = Product::where('name', 'like', "%$query%")
            ->take(5)
            ->get(['id', 'name', 'price', 'image']);

        foreach ($products as $product) {
            $product->image = Str::startsWith($product->image, 'http') ? $product->image : asset($product->image);
        }

        return response()->json($products);
    }

    public function recentOrders()
    {
        // Real data from orders table
        $recentOrders = \App\Models\Order::with('orderDetails.product')
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        if ($recentOrders->isEmpty()) {
            return response()->json([]);
        }

        $data = $recentOrders->map(function ($order) {
            $detail = $order->orderDetails->first();
            if (!$detail || !$detail->product) return null;

            return [
                'customer' => $order->customer_name,
                'product' => $detail->product->name,
                'image' => Str::startsWith($detail->product->image, 'http') ? $detail->product->image : asset($detail->product->image),
                'time' => $order->created_at->diffForHumans()
            ];
        })->filter();

        return response()->json($data->values());
    }

    public function oilSelectorData()
    {
        $vehicleTypes = Product::whereNotNull('vehicle_type')->distinct()->pluck('vehicle_type');
        $brands = Product::whereNotNull('brand_slug')->distinct()->pluck('brand_slug');

        return response()->json([
            'types' => $vehicleTypes,
            'brands' => $brands
        ]);
    }

    public function category($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        $products = Product::where('category_id', $category->id)->paginate(12);
        return view('oilshop.category', compact('category', 'products'));
    }

    public function about()
    {
        return view('oilshop.about');
    }

    public function contact()
    {
        return view('oilshop.contact');
    }

    public function postContact(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'subject' => 'required',
            'message' => 'required',
        ]);

        \App\Models\Contact::create($request->all());

        return redirect()->back()->with('success', 'Cảm ơn bạn đã liên hệ. Chúng tôi sẽ phản hồi sớm nhất có thể!');
    }
}
