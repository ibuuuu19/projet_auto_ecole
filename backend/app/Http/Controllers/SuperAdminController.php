<?php 

class SuperAdminController extends Controller
{
    public function create()
    {
        return view('super_admin.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'is_admin' => true,
        ]);

        return redirect()
            ->route('super.admin.index')
            ->with('success','Administrateur créé avec succès');
    }
}
