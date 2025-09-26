<?php

namespace App\Http\Controllers\dashboard;

use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;
use Cartalyst\Stripe\Laravel\Facades\Stripe;

class ProductController extends Controller
{

    public function index() {
        $products = Product::all();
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
        return view('front.products.products' , compact('products', 'number','orders'));
    }
   public function addToCart(Product $product) {

       if (session()->has('cart')) {
           $cart = new Cart(session()->get('cart'));
       } else {
           $cart = new Cart();
       }
       $cart->add($product);
       // dd($cart);
       session()->put('cart', $cart);
       Alert::success('مرحبا', 'تم أضافة المنتج الي العربة بنجاح');
       return redirect()->back();

   }


   public function showCart() {

       if (session()->has('cart')) {
           $cart = new Cart(session()->get('cart'));
       } else {
           $cart = null;
       }
       // dd($cart);
       return view('cart.show', compact('cart'));
   }

    public function Chekout($amount) {
        $carts = Cart::with('product')->where('user_id' , Auth::user()->id)->get();

        $number = $carts->count() ;
//        $totalPrice = $carts->sum('price') ;
        $totalPrice = $amount;
        return view('cart.Checkout', compact('carts' , 'number' , 'totalPrice'));
    }


    public function cartProduct(){
        $orders = Order::where('user_id' , Auth::user()->id)->get();
        return $orders ;
    }






}
