<?php

namespace App\Http\Controllers;

use App\Models\categorie;
use Illuminate\Http\Request;

class CategorieController extends Controller
{
    public function categorie(){
        $categorie=categorie::all();
        return view('client.categorie')->with('categorie',$categorie);
    }
    public function store(Request $request){
        $categorie=new categorie();
        $categorie->nom=$request->nom;
        $categorie->description=$request->description;
        if($categorie->save()){
            return redirect()->back()->with('success','categorie ajouter avec success');
        }else{
             return redirect()->back()->with('error','error');
        }
    }
    public function destroy($id){
        $categorie=categorie::find($id);
          if($categorie->delete()){
            return redirect()->back()->with('success','categorie supprimer avec success');
        }else{
             return redirect()->back()->with('error','error');
        }
    }
       public function update(Request $request){
        $id=$request->id_categorie;
        $categorie=categorie::find($id);
        $categorie->nom=$request->nom;
        $categorie->description=$request->description;
        if($categorie->update()){
            return redirect()->back()->with('success','categorie ajouter avec success');
        }else{
             return redirect()->back()->with('error','error');
        }

    }
}
