<?php


namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminProfilController extends Controller
{
    // Affiche la page profil admin
    public function index()
    {
        $admin = Auth::user(); // Récupère l'admin connecté
        return view('admin.profil.index', compact('admin'));
    }

    // Met à jour les infos du profil admin
    public function update(Request $request)
    {
        $admin = Auth::user();

        $request->validate([
            'nom' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,'.$admin->id,
            // Ajoute d'autres règles si besoin
        ]);

        $admin->update([
            'name' => $request->name,
            'email' => $request->email,
            // Autres champs à mettre à jour
        ]);

        return redirect()->back()->with('success', 'Profil mis à jour avec succès.');
    }
}
