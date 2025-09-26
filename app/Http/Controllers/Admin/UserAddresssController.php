<?php

namespace App\Http\Controllers\Admin;

use App\Models\UserAddress;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class UserAddresssController extends Controller
{

    /**
     * Display a listing of the resource.
     */

    public function index()
    {
        $userAddress = UserAddress::all();
        return view('dashboard.userAddresss.index', compact('userAddress'));
    }


    public function edit($id)
    {
        $useraddress = UserAddress::findOrFail($id);
        return view('dashboard.userAddresss.edit', compact('useraddress'));
    }

    public function update(Request $request, $id)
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
        $userAddress = UserAddress::findOrFail($id);
        $userAddress->update($request->all());
        return redirect()->back();
    }


    /**
     * Remove the specified resource from storage.
     */

    public function destroy(string $id)
    {
        $userAddress = UserAddress::findOrFail($id);
        $userAddress->delete();
        return redirect()->back();
    }


}
