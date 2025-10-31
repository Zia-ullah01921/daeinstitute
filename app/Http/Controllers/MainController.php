<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MainController extends Controller
{
    public function show(){
        return view('home');
        
    }

    public function partners(){
        return view('partners');
        
    }

    
    public function contact(){
        return view('contact');
        
    }
     
    public function trades(){
        return view('trades');
        
    }

     public function varification(){
        return view('varification');
        
    }
}
