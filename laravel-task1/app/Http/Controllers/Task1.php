<?php
namespace App\Http\Controllers;

class Task1 extends Controller{
    public function index(){
        $name = "Zaid";
        $colors = ["Red", "Green", "Blue"];
        $products = [
        ['name' => 'product1', 'price' => '90'],
        ['name' => 'product2', 'price' => '80']
    ];
    

    return view ('welcome', compact('name', 'colors', 'products'));
}}
?>