<?php

namespace App\Http\Controllers\dashboard;

use App\Models\Cart;
use App\Models\User;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;
use Cartalyst\Stripe\Laravel\Facades\Stripe;

class CartController extends Controller
{


     public function addToCartFahd(Request $request, $id) {

        $product = Product::where('id', $id)->first();
        if(!$product){
            abort(404);
        }

        $data = [
            "qty" => 1,
            "user_id" => Auth::user()->id,
            "product_id" => $id,
            "price" => $product->price
        ];

        if(Cart::where('user_id' , Auth::user()->id)->where('product_id' , $id)->exists()){
            Cart::where('user_id' , Auth::user()->id)->where('product_id' , $id)->update([
                'qty' => Cart::where('user_id' , Auth::user()->id)->where('product_id' , $id)->first()->qty + 1 ,
                'price' => Cart::where('user_id' , Auth::user()->id)->where('product_id' , $id)->first()->price + $product->price
            ]);
            Alert::success('Welcome', 'The product has been added to the wish list');
            return redirect()->back();
        }else
        {
            Cart::create($data);
            Alert::success('Welcome', 'The product has been added to the wish list');
            return redirect()->back();
        }
    }
    public function ShowCart ()
    {
        // $user = User::where('id' , Auth::user()->id)->first();
        // $carts = Cart::with('product')->where('user_id' , $user->id)->get();
        $carts = Cart::with('product')->where('user_id' , Auth::user()->id)->get();
        $number = $carts->count() ;
        $totalPrice = $carts->sum('price') ;
        return view('front.cart.show' , compact( 'carts' , 'number' , 'totalPrice'));
    }

    public function deleteCart(string $id)
    {
        Cart::where('id' , $id)->delete();
        return redirect()->back();
    }

    public function charge(Request $request) {

        $charge = Stripe::charges()->create([
            'currency' => 'USD',
            'source' => $request->stripeToken,
            'amount'   => $request->totalPrice,
            'description' => 'Test from laravel new app'
        ]);

        $chargeId = $charge['id'];
        $cart = Cart::where('user_id' , Auth::user()->id)->get();

        if ($chargeId) {
            $user=Auth::user()->id;
            foreach($cart as $c){
               Order::create([
                    "user_id" =>$user,
                    "product_id" => $c->product_id,
                    "qty" => $c->qty,
                    "price" => $c->price,
                    'product_name'=> $c->product->name ,
                    'charge_id' => $chargeId,
                    'payment_method' => 'stripe',

                ]);

            }
            // clearn cart
            Cart::where('user_id' , Auth::user()->id)->delete();
            Alert::success('Welcome', 'The payment was completed successfully');
            return redirect()->route('home');
        } else {
            return redirect()->back();
        }
    }

    public function cash()
    {
        $cart = Cart::where('user_id' , Auth::user()->id)->get();
        $user=Auth::user()->id;
        foreach($cart as $c){
           Order::create([
                "user_id" =>$user,
                "product_id" => $c->product_id,
                "qty" => $c->qty,
                "price" => $c->price,
                'product_name'=> $c->product->name ,
                'charge_id' => null,
                'payment_method' => 'cash',
            ]);
        }
        // clearn cart
        Cart::where('user_id' , Auth::user()->id)->delete();
        Alert::success('Welcome', 'All has been sent Your order');
        return redirect()->route('home');
    }

    public function getCart() {
        $model = Order::all();
        return view('front.orders.index', ['model' => $model]);

    }


    public function cartIncrement($id){

        $cart = Cart::where('user_id' , Auth::user()->id)->where('product_id' , $id)->first();
        $Addprice = $cart->product->price ;

        if(Cart::where('user_id' , Auth::user()->id)->where('product_id' , $id)->exists()){
            Cart::where('user_id' , Auth::user()->id)->where('product_id' , $id)->update([
                'qty' => $cart->qty + 1 ,
                'price' => $cart->price + $Addprice
            ]);
            return redirect()->back();


        }else
        {
            Alert::success('error', 'Sorry the product is not exist');
            return redirect()->back();
        }


    }


    public function cartDecrement($id){

        $cart = Cart::where('user_id' , Auth::user()->id)->where('product_id' , $id)->first();
        $Addprice = $cart->product->price ;

        if(Cart::where('user_id' , Auth::user()->id)->where('product_id' , $id)->exists()){
            if($cart->qty > 1)
            {
                Cart::where('user_id' , Auth::user()->id)->where('product_id' , $id)->update([
                    'qty' => $cart->qty - 1 ,
                    'price' => $cart->price - $Addprice
                    
                    ]);
            };
            return redirect()->back();


        }else
        {
            Alert::success('error', 'Sorry the product is not exist');
            return redirect()->back();
        }


    }



    public function cartAddMuh(Request $request)
    {
        return 'hellolllll';
        $productId = $request->input('product_id');
        $quantity = $request->input('quantity');
        $price = $request->input('product_price');
        
        Cart::create([
            'user_id' => Auth::user()->id,
            'product_id' => $productId,
            'qty' => $quantity,
            'price' => $price,
        ]);
        return redirect()->back();
    }


}
