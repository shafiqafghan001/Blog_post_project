<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class formController extends Controller
{
    //subnit 
    // public function submit(Request $request){
    //     $name=$request->name;
    //     $email=$request->email;
    // }
    //  After Validation
    public function submit(Request $request){
        $request->validate([
            'name'=>'required|min:3',
            'email'=>'required|email',
        ]);
        return "Validation passed";
    }
}
