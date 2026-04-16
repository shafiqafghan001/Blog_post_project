<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class homeController extends Controller
{
    //This 
  public function home($home){
    return "Welcome $name";
  }
}
