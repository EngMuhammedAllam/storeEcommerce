<?php

namespace App\Http\Controllers\dashboard;


// use Illuminate\Http\Request;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
// use Srmklive\PayPal\Facades\PayPalFacade ;
use Srmklive\PayPal\Services\ExpressCheckout;



class PayPalController extends Controller
{
    /**
     * Display a listing of the resource.
     */

     public function goPayment(){

        return view('Payment.payment');

     }
     public function payment(Request $request)
     {
         $data = [];
         $data['items'] = [
             [
                 'name' => $request->name,
                 'price' => $request->price,
                 'desc'  => $request->description,
                 'qty' => $request->qty ,
             ]
         ];

         $data['invoice_id'] = 1;
         $data['invoice_description'] = "Order #{$data['invoice_id']} Invoice";
         $data['return_url'] = route('payment.success');
         $data['cancel_url'] = route('payment.cancel');
         $data['total'] = 100;

         $provider = new ExpressCheckout;

         $response = $provider->setExpressCheckout($data);

         $response = $provider->setExpressCheckout($data, true);

         return redirect($response['paypal_link']);
     }

     public function cancel()
     {
         dd('Your payment is canceled.');
     }

    public function success(Request $request)
    {
        $provider = new ExpressCheckout;
        $response = $provider->getExpressCheckoutDetails($request->token);

        if (in_array(strtoupper($response['ACK']), ['SUCCESS', 'SUCCESSWITHWARNING'])) {
            dd('Your payment was successfully.');
        }

        dd('Please try again later.');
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
