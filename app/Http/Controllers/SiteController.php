<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SiteController extends Controller
{
    public function index(){
        $name = 'Heder';
        $habits = ['ler', 'correr', 'dar a bunda'];

        return view('home', compact('name', 'habits'));
    }

    public function dashboard(){
        return view ('dashboard');
    }
}
