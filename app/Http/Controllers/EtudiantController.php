<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Etudiant;

class EtudiantController extends Controller
{
    public function listetudiant(){
        $etudiant=Etudiant::all();
        return view('listEtudiant',compact('etudiant'));
    }

    public function formajouterEtudiant(){
        return view('ajouter-etudiant');
    }
    public function formmodifierEtudiant($id){

        $etudiant=Etudiant::find($id);
        return view('modifier-etudiant',compact('etudiant'));
    }

    public function ajouterEtudiant(Request $request){
        $request->validate([
            'nom'=>'required',
            'prenom'=>'required',
            'email'=>'required',
            'classe'=>'required'

        ]);
     
        $etudi=new Etudiant();
        $etudi->nom=$request->nom;
        $etudi->prenom=$request->prenom;
        $etudi->email=$request->email;
        $etudi->classe=$request->classe;
        $etudi->save();
        return redirect('ajouteretudiant')->with('status','letudiant a bien ete enregistre');
    }
    public function modifierEtudiant(Request $request){
        $request->validate([
            'nom'=>'required',
            'prenom'=>'required',
            'email'=>'required',
            'classe'=>'required'

        ]);
     
        $etudi=Etudiant::find($request->idEtudiant);
       $etudi->nom=$request->nom;
        $etudi->prenom=$request->prenom;
        $etudi->email=$request->email;
        $etudi->classe=$request->classe;
         $etudi->update();
        return redirect('listEtudiant')->with('status','letudiant a bien ete modifier');
    }
    public function supprimerEtudiant($id){
       
        $etudi=Etudiant::find($id);
    
         $etudi->delete();
        return redirect('listEtudiant')->with('status','letudiant a bien ete supprimer');
    }
    //
}
