<?php

namespace App\Http\Controllers\dashboard;

use App\Models\Cart;
use App\Models\Order;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($id)
    {
        $products = Category::find($id)->products ;
        $category = Category::find($id);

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
        return view('front.products.index', compact('products' , 'category' , 'number' , 'orders'));
    } 

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    } 

}
