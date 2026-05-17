<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function home()
    {
        return view('home', [
            'title' => 'Home'
        ]);
    }

    public function portfolio()
    {
        return view('portfolio', [
            'title' => 'Portofolio'
        ]);
    }

}