<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function contact () {
        $tel="75678";
        return view("contact",compact('tel'));
    }
    //
}
