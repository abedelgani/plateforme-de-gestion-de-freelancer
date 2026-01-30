<?php

namespace App\Http\Controllers;

use App\Models\client;
use App\Models\projet;
use App\Models\projetadmin;
use Illuminate\Http\Request;
use App\Models\categorieadmin;

class ProjetadminController extends Controller
{
     public function projet(){
        $projet=projetadmin::all();
        $clients=client::all();
        $categorie=categorieadmin::all();
        return view('admin.listprojet')->with('projet',$projet)->with('categorie',$categorie)->with('clients',$clients);
    }
    public function store(Request $request){
        $projet=new projetadmin();
        $projet->titre=$request->titre;
        $newname=uniqid();
       $image=$request->file('image');
       $newname.=".".$image->getClientOriginalExtension(); //.jpg
       $destinationPath='uploads';
       $image->move($destinationPath,$newname);
       $projet->image=$newname;
       $projet->lien=$request->lien;
       $projet->budget=$request->budget;
       $projet->lieu=$request->lieu;
       $projet->description=$request->description;
       $projet->categorie_id=$request->categorie;
       $projet->client_id=$request->client;
        if($projet->save()){
            return redirect()->back()->with('success','projet ajouter avec success');
        }else{
             return redirect()->back()->with('error','error');
        }
    }
    public function destroy($id){
        $projet=projetadmin::find($id);
          if($projet->delete()){
            return redirect()->back()->with('success','projet supprimer avec success');
        }else{
             return redirect()->back()->with('error','error');
        }
    }
      public function update(Request $request){
        $id=$request->id_projet;
        $projet=projetadmin::find($id);
        $projet->titre=$request->titre;
        $newname=uniqid();
       $image=$request->file('image');
       $newname.=".".$image->getClientOriginalExtension(); //.jpg
       $destinationPath='uploads';
       $image->move($destinationPath,$newname);
       $projet->image=$newname;
       $projet->lien=$request->lien;
       $projet->budget=$request->budget;
       $projet->lieu=$request->lieu;
       $projet->description=$request->description;
       $projet->categorie_id=$request->categorie;
       $projet->client_id=$request->client;
        if($projet->save()){
            return redirect()->back()->with('success','projet modifier avec success');
        }else{
             return redirect()->back()->with('error','error');
        }
    }
    public function projetclient(){
        $projetclient=projet::where('statut','en attente')->get();
        return view('admin.projetclient')->with('projetclient',$projetclient);
    }
    public function confirmer($idprojet){
        $projetclient=projet::find($idprojet);
        $projetclient->statut='publiee';
        if( $projetclient->update()){
            return redirect()->back()->with('success','projet confirmer avec success');
        }else{
            return redirect()->back()->with('error','ilya un probleme');
        }
       
    }
}
