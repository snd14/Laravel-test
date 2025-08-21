<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(){
        $name="SINY DIAW";
        return view("layout/dashboard",compact('name'));
    }
    public function show(){
        $name="SINY DIOP";
        return view("welcome",compact('name'));
    }
    //
}
