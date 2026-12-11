<?php

namespace App\Http\Controllers\Users;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    // Affiche le profil utilisateur
    public function show()
{
    $user = Auth::user(); // Récupère l'utilisateur connecté
    return view('users.profile', compact('user')); // Passe $user à la vue
}

    // Affiche le formulaire d'édition du profil
    public function edit()
    {
        $user = Auth::user();
        return view('users.profile_edit', compact('user'));
    }

    // Met à jour les données du profil
    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'prenom' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:utilisateurs,email,' . $user->id],
            'mot_de_passe' => ['nullable', 'confirmed', 'min:6'],
        ]);

        $user->nom = $request->nom;
        $user->prenom = $request->prenom;
        $user->email = $request->email;

        if ($request->filled('mot_de_passe')) {
            $user->mot_de_passe = Hash::make($request->mot_de_passe);
        }

        $user->save();

        return redirect()->route('users.profile')->with('success', 'Profil mis à jour avec succès.');
    }
   
}
