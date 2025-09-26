<?php

namespace App\Http\Controllers\dashboard;

use App\Models\Cart;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function profile()
    {
        $user = User::find(Auth::user()->id);
        $carts = Cart::with('product')->where('user_id' , Auth::user()->id)->get();
        $number = $carts->count() ;
        return view('front.profile' , compact('user' , 'number'));
    } 

    public function profileEdit($id)
    {
        $user = User::findOrfail($id);
        $carts = Cart::with('product')->where('user_id' , Auth::user()->id)->get();
        $number = $carts->count() ;
        return view('front.profile-edit' , compact('user' , 'number'));
    }

    public function updateProfile(Request $request, $id)
    {        

        $data = User::findOrfail($id) ;
        if($request->password == $request->passwordConfirm){
            $data->update([
                'name' => $request->name,
                'email' => $request->email,
                'password' => bcrypt($request->password),

            ]);
            return  redirect()->back()->with("success" , "تم تعديل المستخدم بنجاح ");
        }else{
            return  redirect()->back()->with("fail" , "كلمة المرور غير متطابقة ");
        }
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
