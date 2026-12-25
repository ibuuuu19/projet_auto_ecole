<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class DashboardController extends Controller
{
    public function index()
    {
        $response = Http::get('http://127.0.0.1:8002/stats/revenus')->json();

        return view('dashboard', [
            'mois' => $response['mois'],
            'annee' => $response['annee'],
        ]);
    }
}


