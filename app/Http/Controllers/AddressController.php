<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\User;
use App\Models\Order;
use App\Models\Product;
use App\Models\UserAddress;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class AddressController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function addPage()
    {
        $cart = Cart::where('user_id', Auth::user()->id)->get();
        $products = Product::orderBy('id', 'desc')->get();
        $useraddress = UserAddress::where('user_id' , Auth::user()->id)->first();
        $count = UserAddress::where('user_id' , Auth::user()->id)->count();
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

        if($count == 0){
             return view('front.users.addresscreate' , compact('products' , 'number' , 'orders' , 'cart'));
        }else
        {
            return view('front.users.addressedite' , compact('products' , 'number' , 'orders' , 'cart' , 'useraddress'));
        } 

    }

    public function storeAddress(Request $request)
    {
        $request->validate([
            'name'         => 'required',
            'email'        => 'required|email',
            'phone'        => 'required',
            'country'      => 'required',
            'governorate'  => 'required',
            'city'         => 'required',
            'street'       => 'required',
            'floor_number'      => 'required',
            'apartment_number'  => 'required',
            'Building_number'   => 'required',
            'notes'             => 'required',
        ]);
         
        UserAddress::create($request->all());
        $carts = Cart::with('product')->where('user_id' , Auth::user()->id)->get();
        $number = $carts->count() ;
        $totalPrice = $carts->sum('price') ;
        // $totalPrice = $amount;
        if($request->payment_method == 2)
            return redirect()->route('payment.cash');
        else
             return view('cart.Checkout', compact('carts' , 'number' , 'totalPrice'))->with('success' , 'Added Successfully');

    }

    /**
     * Show the form for creating a new resource.
     */
    public function updateAddress(Request $request)
    {
        // return $request ;
        $request->validate([
            'name'         => 'required',
            'email'        => 'required|email',
            'phone'        => 'required',
            'country'      => 'required',
            'governorate'  => 'required',
            'city'         => 'required',
            'street'       => 'required',
            'floor_number'      => 'required',
            'apartment_number'  => 'required',
            'Building_number'   => 'required',
            'notes'             => 'required',
        ]);

        $userAddress = UserAddress::where('user_id' , Auth::user()->id);
        $userAddress->update([
            'name'         => $request->name,
            'email'        => $request->email,
            'phone'        => $request->phone,
            'country'      => $request->country,
            'governorate'  => $request->governorate,
            'city'         => $request->city,
            'street'       => $request->street,
            'floor_number'      => $request->floor_number,
            'apartment_number'  => $request->apartment_number,
            'Building_number'   => $request->Building_number,
            'notes'             => $request->notes,
        ]);
        $carts = Cart::with('product')->where('user_id' , Auth::user()->id)->get();
        $number = $carts->count() ;
        $totalPrice = $carts->sum('price') ;
        // $totalPrice = $amount;

        if($request->payment_method == 1)
            return view('cart.Checkout', compact('carts' , 'number' , 'totalPrice'))->with('success' , 'Added Successfully');
        else
           return redirect()->route('payment.cash');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
