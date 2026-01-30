<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\projet;
use App\Models\contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
   public function dashboard()
{
    return view('admin.dashboard', [
        'totalFreelancers' => User::where('role', 'freelancer')->count(),
        'totalClients'     => User::where('role', 'client')->count(),
        'totalContacts'    => Contact::count(),
        'totalProjets'     => Projet::count(),
    ]);
}

    public function utilisateur(){
        $clients=User::where('role','client')->get();
        $freelancer=User::where('role','freelancer')->get();
        return view('admin.utilisateurs')->with('clients',$clients)->with('freelancer',$freelancer);
    }
    // modifier et supprimer freelancer
      public function destroy($id){
        $freelancer=User::find($id);
          if($freelancer->delete()){
            return redirect()->back()->with('success','freelancer supprimer avec success');
        }else{
             return redirect()->back()->with('error','error');
        }
    }
     public function update(Request $request){
        $id=$request->id_freelancer;
        $freelancer=user::find($id);
        $freelancer->nom=$request->nom;
        $freelancer->prenom=$request->prenom;
        $freelancer->email=$request->email;
        $freelancer->password=$request->password;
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
            return redirect()->back()->with('success','freelancer modifier avec success');
        }else{
             return redirect()->back()->with('error','error');
        }
    }

     // modifier et supprimer freelancer
      public function destroyclient($id){
        $clients=User::find($id);
          if($clients->delete()){
            return redirect()->back()->with('success','client supprimer avec success');
        }else{
             return redirect()->back()->with('error','error');
        }
    }
     public function updateclient(Request $request){
        $id=$request->id_client;
        $clients=user::find($id);
        $clients->nom=$request->nom;
        $clients->prenom=$request->prenom;
        $clients->email=$request->email;
        $clients->password=$request->password;
        $newname=uniqid();
        $image=$request->file('photo');
        $newname.=".".$image->getClientOriginalExtension(); //.jpg
        $destinationPath='uploads';
        $image->move($destinationPath,$newname);
        $clients->photo=$newname;
        $clients->telephone=$request->telephone;
        $clients->adresse=$request->adresse;
        if($clients->save()){
            return redirect()->back()->with('success','clients modifier avec success');
        }else{
             return redirect()->back()->with('error','error');
        }
    }
// modification profile utilisateur
public function profile(){
    return view('admin.profile');
}

public function updateprofile(Request $request){
    $request->validate([
        'nom'=>'required',
        'prenom'=>'required',
        'email'=>'required',
        'password'=>'required',
    ]);
Auth::user()->nom=$request->nom;
Auth::user()->prenom=$request->prenom;
Auth::user()->email=$request->email;
if($request->password){
   Auth::user()->password=Hash::make($request->password);
}
Auth::user()->update();
return redirect()->back()->with('success','profile admin modifier avec success');
}

// pour affichage de page contact
public function contact(){
    $contact=contact::all();
    return view('admin.contact')->with('contact',$contact);
}

public function details($id){
    $contact=contact::find($id);
    return view('admin.contactdetails')->with('contact',$contact);
}


}
