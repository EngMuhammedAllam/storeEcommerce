<?php

namespace App\Http\Controllers\dashboard;

use App\Models\Cart;
use App\Models\Order;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {  
        if(Auth::user())
        {
            $number = Cart::where('user_id' , Auth::user()->id)->count();

            $confirm = Order::with('delivery')->where('user_id' , Auth::user()->id)->where('status' , 'confirm')->orderBy('created_at', 'desc')->get();
            $reject = Order::with('delivery')->where('user_id' , Auth::user()->id)->where('status' , 'reject')->orderBy('created_at', 'desc')->get();
            $pending = Order::with('delivery')->where('user_id' , Auth::user()->id)->where('status' , 'pending')->orderBy('created_at', 'desc')->get();

        }else
        {
            $number = 0;
            // $orders = [];
        }
        return view('front.orders.index' , compact('number' , 'confirm' , 'reject' , 'pending'));
        
    } 


}
