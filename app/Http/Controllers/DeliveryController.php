<?php

namespace App\Http\Controllers;

use App\Models\Delivery;
use Illuminate\Http\Request;

class DeliveryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $delivery = Delivery::all();
        return view('dashboard.delivery.index' , compact('delivery'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $delivery = new Delivery();
        $delivery->name = $request->name;
        $delivery->phone = $request->phone;
        $delivery->email = $request->email;
        $delivery->address = $request->address;
        $delivery->national_id = $request->national_id;
        $delivery->type_car = $request->type_car;
        $delivery->car_number = $request->car_number;
        $delivery->save();
        return redirect()->back() ->with('success' , ' Delivery Added Successfully');

     }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Delivery $delivery)
    {

        // return $request;
        $delivery = Delivery::find($request->up_id);
        $delivery->name = $request->up_name;
        $delivery->phone = $request->up_phone;
        $delivery->email = $request->up_email;
        $delivery->address = $request->up_address;
        $delivery->national_id = $request->up_national_id;
        $delivery->type_car = $request->up_type_car;
        $delivery->car_number = $request->up_car_number;
        $delivery->save();

        return redirect()->back() ->with('success' , ' Delivery Updated Successfully');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $delivery = Delivery::find($id);
        $delivery->delete();
        return redirect()->back() ->with('success' , ' Delivery Deleted Successfully');

    }
}
