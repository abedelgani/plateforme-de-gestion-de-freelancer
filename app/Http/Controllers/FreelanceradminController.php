<?php

namespace App\Http\Controllers;

use App\Models\freelanceradmin;
use Illuminate\Http\Request;

class FreelanceradminController extends Controller
{
      public function freelancer(){
        $freelancer=freelanceradmin::all();
        return view('admin.freelancer')->with('freelancer',$freelancer);
    }
    public function store(Request $request){
        $freelancer=new freelanceradmin();
        $freelancer->nom=$request->nom;
        $freelancer->prenom=$request->prenom;
        $freelancer->email=$request->email;
        $freelancer->motdepasse=$request->motdepasse;
        $newname=uniqid();
        $image=$request->file('photo');
        $newname.=".".$image->getClientOriginalExtension(); //.jpg
        $destinationPath='uploads';
        $image->move($destinationPath,$newname);
        $freelancer->photo=$newname;
         $freelancer->bio=$request->bio;
        $freelancer->competence=$request->competence;
        $freelancer->experience=$request->experience;
        if($freelancer->save()){
            return redirect()->back()->with('success','freelancer ajouter avec success');
        }else{
             return redirect()->back()->with('error','error');
        }
    }
    public function destroy($id){
        $freelancer=freelanceradmin::find($id);
          if($freelancer->delete()){
            return redirect()->back()->with('success','freelancer supprimer avec success');
        }else{
             return redirect()->back()->with('error','error');
        }
    }
     public function update(Request $request){
        $id=$request->id_freelancer;
        $freelancer=freelanceradmin::find($id);
        $freelancer->nom=$request->nom;
        $freelancer->prenom=$request->prenom;
        $freelancer->email=$request->email;
        $freelancer->motdepasse=$request->motdepasse;
        $newname=uniqid();
        $image=$request->file('photo');
        $newname.=".".$image->getClientOriginalExtension(); //.jpg
        $destinationPath='uploads';
        $image->move($destinationPath,$newname);
        $freelancer->photo=$newname;
         $freelancer->bio=$request->bio;
        $freelancer->competence=$request->competence;
        $freelancer->experience=$request->experience;
        if($freelancer->save()){
            return redirect()->back()->with('success','freelancer ajouter avec success');
        }else{
             return redirect()->back()->with('error','error');
        }
    }

}
