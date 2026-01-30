<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\proposition;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\PropositionConfirmeeMail;

class PropositionController extends Controller
{
     public function proposition(){
        $proposition=proposition::all();
        $client=User::where('role','client')->get();
        return view('freelancer.proposition')->with('proposition',$proposition)->with('client',$client);
    }
    public function store(Request $request){
        $proposition=new proposition();
        $proposition->montant=$request->montant;
        $proposition->duree=$request->duree;
        $proposition->description=$request->description;
        $proposition->freelancer_id=Auth::user()->id;
        $proposition->client_id=$request->client;
        if($proposition->save()){
            return redirect()->back()->with('success','proposition ajouter avec success');
        }else{
             return redirect()->back()->with('error','error');
        }
    }
    public function destroy($id){
        $proposition=proposition::find($id);
          if($proposition->delete()){
            return redirect()->back()->with('success','proposition supprimer avec success');
        }else{
             return redirect()->back()->with('error','error');
        }
    }
     public function update(Request $request){
        $id=$request->id_proposition;
        $proposition=proposition::find($id);
        $proposition->montant=$request->montant;
        $proposition->duree=$request->duree;
        $proposition->description=$request->description;
        $proposition->freelancer_id=Auth::user()->id;
        $proposition->client_id=$request->client;
        if($proposition->save()){
            return redirect()->back()->with('success','proposition modifier avec success');
        }else{
             return redirect()->back()->with('error','error');
        }
    }

//     public function confirmer($idproposition){
//     $proposition=proposition::find($idproposition);
//     $proposition->statut='publiee';
//     $proposition->update();
//     return redirect()->back()->with('success','proposition confirmer avec success');
// }

public function confirmer($idproposition)
{
    $proposition = proposition::findOrFail($idproposition);

    // Change le statut
    $proposition->statut = 'publiee';
    $proposition->save();

    // Récupération des utilisateurs
    $freelancer = User::find($proposition->freelancer_id);
    $client = User::find($proposition->client_id);

    // Envoi email au freelancer
    if($freelancer){
        Mail::to($freelancer->email)
            ->send(new PropositionConfirmeeMail($proposition, $freelancer, $client));
    }

    // Envoi email au client
    if($client){
        Mail::to($client->email)
            ->send(new PropositionConfirmeeMail($proposition, $freelancer, $client));
    }

    return redirect()->back()->with('success', 'Proposition confirmée avec succès');
}

}
