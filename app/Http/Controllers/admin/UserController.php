<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Utilisateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{

        public function index()
{
    $users = Utilisateur::withCount('reservations')->latest()->get();
    return view('admin.users.index', compact('users'));
}

        
    

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
{
    $request->validate([
        'nom' => 'required|string|max:255',
        'prenom' => 'required|string|max:255',
        'email' => 'required|email|unique:users',
        'mot_de_passe' => 'required|string|min:6',
    ]);

    User::create([
        'nom' => $request->nom,
        'prenom' => $request->prenom,
        'email' => $request->email,
        'mot_de_passe' => Hash::make($request->mot_de_passe),
    ]);

    return redirect()->route('admin.users.index')->with('success', 'Utilisateur ajouté.');
}


    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'nom'      => 'required|string|max:255',
            'prenom'   => 'required|string|max:255',
            'email'    => 'required|email|unique:utilisateurs,email,' . $user->id,
            'is_admin' => 'required|boolean',
        ]);
        
        
        $user->update([
            'nom'      => $request->nom,
            'prenom'   => $request->prenom,
            'email'    => $request->email,
            'is_admin' => $request->is_admin,
        ]);
        
    }        

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'Utilisateur supprimé.');
    }
}
