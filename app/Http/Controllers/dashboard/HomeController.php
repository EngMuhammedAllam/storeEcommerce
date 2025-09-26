<?php

namespace App\Http\Controllers\dashboard;

use App\Models\Cart;
// use Darryldecode\Cart\Cart;
use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::all();

        $products = Product::orderBy('id', 'desc')->get();
        if(Auth::user())
        {
            $number = Cart::where('user_id' , Auth::user()->id)->count();
            $orders = Order::where('user_id' , Auth::user()->id)->get();

        }
        else
        {
            $number = 0;
            $orders = [];
        }
        return view('front.index' , compact('products' , 'categories', 'number','orders'));

    }

    /**
     * Display the specified resource.
     */
     public function show($id)
    {
        // return 'nokoko';
        $product = Product::find($id);
        $products = Product::all();
        $count = Cart::where('user_id' , Auth::user()->id)->where('product_id' , $id)->count();
        $cart = Cart::where('user_id', Auth::user()->id)->where('product_id' , $id)->first();

        if(Auth::user())
        {
            $number = Cart::where('user_id' , Auth::user()->id)->count();
            $orders = Order::where('user_id' , Auth::user()->id)->get();

        }
        else
        {
            $number = 0;
            $orders = [];
        }
        return view('front.products.single-product' , compact('product' , 'number','orders' ,'products' , 'cart'));

    }


}
