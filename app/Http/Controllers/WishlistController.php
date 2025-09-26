<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RealRashid\SweetAlert\Facades\Alert;

class WishlistController extends Controller
{

    public function index()
    {
        $product = auth()->user()->wishlist;
        // return $product->name ;
        $carts = Cart::with('product')->where('user_id' , Auth::user()->id)->get();
        $number = $carts->count() ;
        return view('front.wishlist.index', compact('product' , 'number'));
    }
    public function store($product_id)
    {
        
        if(! auth()->user()->wishlisthas($product_id)){
            auth()->user()->wishlist()->attach($product_id);
            Alert::success('welcome' , 'The product has been successfully added to the wish list');
            return redirect()->back();
        }else{
            // Alert::success('مرحبا', 'تم اضافة المنتج إلى قائمة الرغبات');
            Alert::error('sorry' , 'This product is already in the wish list');
            return redirect()->back();
        }      
    }


    public function destroy($product_id)
    {
        auth()->user()->wishlist()->detach($product_id);
        Alert::success('welcome' , 'The product has been successfully removed from the wish list');
        return redirect()->back();
    }
}
