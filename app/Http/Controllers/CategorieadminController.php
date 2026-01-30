<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\categorieadmin;

class CategorieadminController extends Controller
{
     public function categorie(){
        $categorie=categorieadmin::all();
        return view('admin.categorie')->with('categorie',$categorie);
    }
    public function store(Request $request){
        $categorie=new categorieadmin();
        $categorie->nom=$request->nom;
        $categorie->description=$request->description;
        if($categorie->save()){
            return redirect()->back()->with('success','categorie ajouter avec success');
        }else{
             return redirect()->back()->with('error','error');
        }
    }
    public function destroy($id){
        $categorie=categorieadmin::find($id);
          if($categorie->delete()){
            return redirect()->back()->with('success','categorie supprimer avec success');
        }else{
             return redirect()->back()->with('error','error');
        }
    }
       public function update(Request $request){
        $id=$request->id_categorie;
        $categorie=categorieadmin::find($id);
        $categorie->nom=$request->nom;
        $categorie->description=$request->description;
        if($categorie->update()){
            return redirect()->back()->with('success','categorie ajouter avec success');
        }else{
             return redirect()->back()->with('error','error');
        }

    }
}
