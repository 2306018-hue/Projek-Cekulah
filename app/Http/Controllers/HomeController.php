<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('welcome', [
            'nama' => 'Bagas sjw',
            'nim' => '2306018' // Atau gunakan 'nim' => '2306018'
        ]);
    }

    public function store(){

    }
}
