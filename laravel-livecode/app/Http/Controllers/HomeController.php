<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    Public function welcome(){
        $name = "Zaid";
        $city = "Amman";

        $cart = ["Zaatar"];
        return view('home', compact('name', 'city', 'cart'));
    }

}
