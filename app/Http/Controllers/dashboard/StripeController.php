<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Session;
use Stripe;
use Stripe\Stripe as StripeStripe;
use Stripe\StripeClient;
class StripeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
     public function stripe()
     {
         return view('stripe.stripe');
     }
 
     public function stripePost(Request $request)
     {

         try {

            $stripe = new \Stripe\StripeClient(env('STRIPE_SECRET'));

            $stripe->paymentIntents->create([
                'amount' => 99 * 100,
                'currency' => 'usd',
                'payment_method' => $request->payment_method,
                'description' => 'Demo payment with stripe',
                'confirm' => true,
                'receipt_email' => $request->email
            ]);
        } catch (CardException $th) {
            throw new Exception("There was a problem processing your payment", 1);
        }

        return back()->withSuccess('Payment done.');
     }


}
