<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('welcome', [
            'nama' => 'Firman',
            'nim' => '2306107'
        ]);
    }

    public function store(){

    }
}
