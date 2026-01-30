<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Paiement;
use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Checkout\Session as StripeSession;
use Illuminate\Support\Facades\Auth;

class PaiementController extends Controller
{
    // ✅ D17
    public function d17()
    {
        $freelancers = User::where('role','freelancer')->get();
        return view('client.paiement.d17',compact('freelancers'));
    }

    public function storeD17(Request $request)
    {
        $request->validate([
            'freelancer_id' => 'required|exists:users,id',
            'montant' => 'required|numeric|min:1',
            'reference' => 'required'
        ]);

        Paiement::create([
            'client_id' => Auth::id(),
            'freelancer_id' => $request->freelancer_id,
            'montant' => $request->montant,
            'reference' => $request->reference,
            'mode_paiement' => 'd17',
            'statut' => 'en_attente'
        ]);

        return redirect()->back()->with('success','✅ Paiement D17 envoyé avec succès');
    }

    // ✅ Stripe
    public function stripe()
    {
        return view('client.paiement.stripe');
    }

    public function stripePost(Request $request)
    {
        $request->validate([
            'montant' => 'required|numeric|min:1'
        ]);

        Stripe::setApiKey(env('STRIPE_SECRET'));

        $paiement = Paiement::create([
            'client_id' => Auth::id(),
            'montant' => $request->montant,
            'mode_paiement' => 'stripe',
            'statut' => 'en_attente'
        ]);

      $session = \Stripe\Checkout\Session::create([
    'payment_method_types' => ['card'],
    'line_items' => [[
        'price_data' => [
            'currency' => 'usd', // au lieu de 'tnd'
            'product_data' => [
                'name' => 'Paiement commande #'.$paiement->id,
            ],
            'unit_amount' => $request->montant * 100, // montant en cents
        ],
        'quantity' => 1,
    ]],
    'mode' => 'payment',
    'success_url' => route('client.stripe.post').'?success=1&paiement_id='.$paiement->id,
    'cancel_url' => route('client.stripe.post').'?cancel=1&paiement_id='.$paiement->id,
]);
        return redirect($session->url);
    }

    public function stripeWebhook(Request $request)
    {
        // webhook Stripe pour confirmer le paiement
    }
}
