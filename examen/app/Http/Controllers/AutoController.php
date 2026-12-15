<?php

namespace App\Http\Controllers;

use App\Models\Auto;

class AutoController extends Controller
{
    public function index()
    {
        $autos = Auto::orderBy('id')->get();

        return view('autos.index', compact('autos'));
    }
}