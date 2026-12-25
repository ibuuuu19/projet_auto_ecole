<?php

namespace App\Http\Controllers;

use App\Models\Voiture;

class HomeController extends Controller
{
    public function index()
    {
        return view('home', [
            'voitures' => Voiture::where('statut','disponible')->get()
        ]);
    }
}
