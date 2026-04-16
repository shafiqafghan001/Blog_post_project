<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    //This 
    public function hello(){
        return 'Hello from controller';
    }
    public function page(){
        return view('page');
    }
    public function user($name)
    {
    return "Welcome $name";
    }
//    public function user($name)
//    {
//    return view('user', ['name' => $name]);
//    }
   public function show($id){
    return "Users ID is  $id";
   }


 
}
