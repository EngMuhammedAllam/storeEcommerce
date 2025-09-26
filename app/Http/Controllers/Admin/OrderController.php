<?php

namespace App\Http\Controllers\Admin;

use App\Models\Order;
use App\Models\Delivery;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $orders = Order::all();
        return view('dashboard.orders.index', compact('orders'));
        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $order = Order::findOrFail($id);
        $order->delete();
        return redirect()->back();
    }

   public function confirm(Request $request, $id)
   {

    Order::where('id', $id)->update([
        'status' => $request->status,
        'date' => $request->date,
        'notes' =>  $request->notes,
        'delivery_id' => $request->delivery
        ]);       

       return redirect(route('orders.show'))->with('Success', 'Order has been updated successfully');
   } 

   public function singleOrder($id)
   {
       $order = Order::findOrFail($id);
       $delivery = Delivery::all();

       return view('dashboard.orders.single-order', compact('order', 'delivery'));
   }



}
