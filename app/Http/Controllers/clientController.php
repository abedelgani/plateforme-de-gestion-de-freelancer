<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Reply;
use App\Models\client;
use App\Models\projet;
use App\Models\reviews;
use App\Models\categorie;
use App\Models\avancement;
use App\Models\proposition;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\PropositionConfirmeeMail;

class clientController extends Controller
{
      public function dashboard()
{
    return view('client.dashboard', [
        'totalCategories'   => categorie::count(),
        'totalProjets'      => projet::count(),
        'totalPropositions' => Proposition::count(),
        'totalAvancements'  => Avancement::count(),
    ]);
}

     public function client(){
        $client=client::all();
        return view('admin.client')->with('client',$client);
    }
    public function store(Request $request){
        $client=new client();
        $client->nom=$request->nom;
        $client->prenom=$request->prenom;
        $client->email=$request->email;
        $client->telephone=$request->telephone;
        $client->adresse=$request->adresse;
        $newname=uniqid();
        $image=$request->file('image');
        $newname.=".".$image->getClientOriginalExtension(); //.jpg
        $destinationPath='uploads';
        $image->move($destinationPath,$newname);
        $client->image=$newname;
        if($client->save()){
            return redirect()->back()->with('success','client ajouter avec success');
        }else{
             return redirect()->back()->with('error','error');
        }
    }
    public function destroy($id){
        $client=client::find($id);
          if($client->delete()){
            return redirect()->back()->with('success','client supprimer avec success');
        }else{
             return redirect()->back()->with('error','error');
        }
    }
     public function update(Request $request){
        $id=$request->id_client;
        $client=client::find($id);
        $client->nom=$request->nom;
        $client->prenom=$request->prenom;
        $client->email=$request->email;
        $client->telephone=$request->telephone;
        $client->adresse=$request->adresse;
        $newname=uniqid();
        $image=$request->file('image');
        $newname.=".".$image->getClientOriginalExtension(); //.jpg
        $destinationPath='uploads';
        $image->move($destinationPath,$newname);
        $client->image=$newname;
        if($client->save()){
            return redirect()->back()->with('success','client modifier avec success');
        }else{
             return redirect()->back()->with('error','error');
        }
    }
    public function addreview(Request $request){
        $review=new reviews();
        $review->rate=$request->rate;
        $review->content=$request->content;
        $review->user_id=Auth::user()->id;
        $review->projet_id=$request->projet;
        if($review->save()){
            return redirect()->back()->with('success','avis ajouter avec success');
        }
    }
    // reply
   public function addReply(Request $request)
{
    $request->validate([
        'review_id' => 'required|exists:reviews,id',
        'content' => 'required',
    ]);

    Reply::create([
        'review_id' => $request->review_id,
        'user_id' => Auth::id(),
        'content' => $request->content,
    ]);

    return redirect()->back()->with('success', 'Réponse ajoutée avec succès.');
}

public function profile(){
    return view('client.profile');
}
public function updateprofile(Request $request){
    Auth::user()->nom=$request->nom;
    Auth::user()->prenom=$request->prenom;
    Auth::user()->email=$request->email;
    Auth::user()->telephone=$request->telephone;
    Auth::user()->adresse=$request->adresse;
    if($request->password){
        Auth::user()->password=Hash::make($request->password);
    }
    Auth::user()->update();
    return redirect()->back()->with('success','profile client modifier avec success');
}

public function listproposition(){
    $proposition=proposition::where('statut','en attente')->get();
    $client=User::where('role','client')->get();
    return view('client.listproposition')->with('proposition',$proposition)->with('client',$client);
}

 public function destroyproposition($id){
        $proposition=proposition::find($id);
          if($proposition->delete()){
            return redirect()->back()->with('success','proposition supprimer avec success');
        }else{
             return redirect()->back()->with('error','error');
        }
    }
     public function updateproposition(Request $request){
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
// public function confirmer($idproposition){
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

public function avancement(){
    $avancement=avancement::all();
    return view('client.avancement')->with('avancement',$avancement);
}
}
