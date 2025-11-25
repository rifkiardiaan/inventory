<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function index()
    {
        return view('home'); // nanti buat file view-nya di resources/views/home.blade.php
    }
}
