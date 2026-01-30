<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\projet;
use App\Models\contact;

use App\Models\categorie;
use function Ramsey\Uuid\v1;
use Illuminate\Http\Request;

class GuestController extends Controller
{
    public function home(){
        $categorie=categorie::all();
        $projet=projet::where('statut','=','publiee')->get();
        return view('guest.home')->with('categorie',$categorie)->with('projet',$projet);
    }
    public function projetdetails($id){
        $projet=projet::find($id);
        return view('guest.projetdetails')->with('projet',$projet);
    }
// pour voir le categorie de projet
    public function categorieprojet($idcategorie){
       $categorie=categorie::find($idcategorie);
       $projet=projet::where('categorie_id',$idcategorie)->get();
       $categories=categorie::all();
       return view('guest.categorieprojet')->with('categorie',$categorie)->with('projet',$projet)->with('categories',$categories);
    }
    public function freelancers(){
        $freelancer=User::where('role','freelancer')->get();
        return view('guest.freelancers')->with('freelancer',$freelancer);
    }
    public function projet(){
        $categorie=categorie::all();
        $projet=projet::where('statut','=','publiee')->get();
        return view('guest.projet')->with('projet',$projet)->with('categorie',$categorie);
    }

     public function about(){
        return view('guest.about');
    }
// page contact
     public function contact(){
        return view('guest.contact');
    }
    public function store(Request $request){
        $contact=new contact();
        $contact->nom=$request->nom;
        $contact->telephone=$request->telephone;
        $contact->email=$request->email;
        $contact->sujet=$request->sujet;
        $contact->message=$request->message;
        if($contact->save()){
            return redirect()->back()->with('success','message envoyer a administrateur');
        }else{
             return redirect()->back()->with('error','erreur');
        }

    }
}
