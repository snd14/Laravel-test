<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;

use Illuminate\Http\Request;
use App\Http\Requests\Authrequest;


class AuthController extends Controller
{
     public function login () {
        return view("login");
    }
    public function handlelogin (Authrequest $request) {
        //dd($request->only(['email','password']));
        //return view("layout/dashboard");
        $credential=$request->only(['email','password']);
        if (Auth::Attempt($credential) ) {
            return redirect("/dashboard");
            # code...
        }else{
           return redirect('/login')->with("error_msg","parametre non reconnu");
        }
    }
    //
}
