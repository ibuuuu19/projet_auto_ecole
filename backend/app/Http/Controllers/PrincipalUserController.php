<?php

namespace App\Http\Controllers;

use App\Models\User;

class PrincipalUserController extends Controller
{
    public function index()
    {
        $users = User::latest()->paginate(10);

        return view('admin.principal.users.index', compact('users'));
    }

    
}


