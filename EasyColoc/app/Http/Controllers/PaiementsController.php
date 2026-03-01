<?php

namespace App\Http\Controllers;

use App\Models\Apayer;
use App\Models\Paiements;
use Illuminate\Http\Request;
use Stripe;
use Stripe\Checkout\Session;
class PaiementsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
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
    public function store(Request $request, Apayer $apayer)
    {
        // \Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));
        $session = Session::create([
            'line_items' => [[
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => [
                        'name' => $apayer->depenser->titel
                    ],
                    'unit_amount' => $apayer->montant *100,
                ],
                'quantity' => 1
            ]],
            'mode' => 'payment',
            'success_url' => route('stripe.success',['apayer' => $apayer],true),
            'cancel_url' => route('stripe.cancel',['apayer' => $apayer],true),

        ]); 

        return redirect($session->url); 
    }

   public function success(Apayer $apayer){
      Paiements::create([
        'apayer_id' => $apayer->id,
        'amount' => $apayer->montant
      ]);

      $apayer->status = 'done';
      $apayer->save();

      return redirect()->route('colocation.show',$apayer->depenser->colocation)->with('success','Paiement réussi');
   }

   public function cancel(Apayer $apayer){
     return redirect()->route('colocation.show',$apayer->depenser->colocation)->with('error','Paiement annulé');
   }
}
