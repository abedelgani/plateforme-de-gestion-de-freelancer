<?php

namespace App\Http\Controllers;

use App\Models\projet;
use App\Models\avancement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AvancementController extends Controller
{
     public function avancement(){
        $avancement=avancement::all();
        $projet=projet::all();
        return view('freelancer.avancement')->with('avancement',$avancement)->with('projet',$projet);
    }
    public function store(Request $request){
       $avancement = new avancement();
        $avancement->etape = $request->etape;
        $avancement->description = $request->description;
        $avancement->projet_id=$request->projet;
        $avancement->freelancer_id=Auth::user()->id;
            if ($request->hasFile('file')) {

                // Stocker le fichier dans storage/app/public/documents
                $filePath = $request->file('file')->store('documents', 'public');
                // Enregistrer le chemin dans la base
                $avancement->file = $filePath;
            }
                    if($avancement->save()){
                        return redirect()->back()->with('success','avancement ajouter avec success');
                    }else{
                        return redirect()->back()->with('error','error');
                    }
                }
    public function destroy($id){
        $avancement=avancement::find($id);
          if($avancement->delete()){
            return redirect()->back()->with('success','avancement supprimer avec success');
        }else{
             return redirect()->back()->with('error','error');
        }
    }
        public function update(Request $request){
        $id=$request->id_avancement;
       $avancement = avancement::find($id);
        $avancement->etape = $request->etape;
        $avancement->description = $request->description;
        $avancement->projet_id=$request->projet;
        $avancement->freelancer_id=Auth::user()->id;
            if ($request->hasFile('file')) {
                // Stocker le fichier dans storage/app/public/documents
                $filePath = $request->file('file')->store('documents', 'public');
                // Enregistrer le chemin dans la base
                $avancement->file = $filePath;
            }
                    if($avancement->update()){
                        return redirect()->back()->with('success','avancement modifier avec success');
                    }else{
                        return redirect()->back()->with('error','error');
                    }
                }
}
