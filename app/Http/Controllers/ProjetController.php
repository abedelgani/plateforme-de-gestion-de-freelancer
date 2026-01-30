<?php

namespace App\Http\Controllers;

use App\Models\categorie;
use App\Models\projet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjetController extends Controller
{
     public function projet(){
        $projet=projet::all();
        $categorie=categorie::all();
        return view('client.listprojet')->with('projet',$projet)->with('categorie',$categorie);
    }
    public function store(Request $request){
        $projet=new projet();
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
       $projet->client_id=Auth::user()->id;
        if($projet->save()){
            return redirect()->back()->with('success','projet ajouter avec success');
        }else{
             return redirect()->back()->with('error','error');
        }
    }
    public function destroy($id){
        $projet=projet::find($id);
          if($projet->delete()){
            return redirect()->back()->with('success','projet supprimer avec success');
        }else{
             return redirect()->back()->with('error','error');
        }
    }
      public function update(Request $request){
        $id=$request->id_projet;
        $projet=projet::find($id);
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
       $projet->client_id=Auth::user()->id;
        if($projet->save()){
            return redirect()->back()->with('success','projet modifier avec success');
        }else{
             return redirect()->back()->with('error','error');
        }
    }
}
