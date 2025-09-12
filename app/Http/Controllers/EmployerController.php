<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Employer;

class EmployerController extends Controller
{
    public function listemployer(){
        $employer=Employer::all();
            return viewWithLayout('employer.list', compact('employer'));

        //return view('employer.list',compact('employer'));
    }

    public function formajouterEmployer(){
        return view('employer.create');
    }
    public function formmodifierEmployer($id){

        $employer=Employer::find($id);
        return view('employer.modif',compact('employer'));
    }

    public function ajouterEmployer(Request $request){
        $request->validate([
            'nom'=>'required',
            'prenom'=>'required',
            'email'=>'required',
            'departement'=>'required'

        ]);
     
        $etudi=new Employer();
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
