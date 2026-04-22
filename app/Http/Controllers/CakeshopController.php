<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Food;

class CakeshopController extends Controller
{
    public function index(Request $request)
    {
        $query = Food::query();

        if ($request->has('s') && $request->s != '') {
            $search = $request->s;
            $query->where('name', 'like', '%' . $search . '%');
            $new_products = $query->orderBy('id', 'desc')->get();
            $top_products = collect([]); // Or keep them, but usually search returns one list
        } else {
            $new_products = Food::orderBy('id', 'desc')->take(4)->get();
            $top_products = Food::where('old_price', '>', 0)->take(4)->get();
        }

        return view('cakeshop.index', compact('new_products', 'top_products'));
    }

    public function show($id)
    {
        $product = Food::findOrFail($id);
        $related_products = Food::where('category', $product->category)->where('id', '!=', $id)->take(3)->get();
        $top_products = Food::inRandomOrder()->take(4)->get();
        return view('cakeshop.product', compact('product', 'related_products', 'top_products'));
    }

    public function category($name)
    {
        $products = Food::where('category', $name)->paginate(12);
        return view('cakeshop.category', compact('products', 'name'));
    }
}
