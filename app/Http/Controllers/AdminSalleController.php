<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Salle;
use Illuminate\Http\Request;

class AdminSalleController extends Controller
{
    public function index()
    {
        $salles = Salle::all();
        return view('admin.salles.index', compact('salles'));
    }

    public function create()
    {
        return view('admin.salles.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:100',
            'capacite' => 'required|integer|min:1',
            'localisation' => 'required|string|max:255',
            'disponible' => 'required|boolean',
            'statut' => 'required|string|in:disponible,reserve,en_maintenance',
        ]);

        Salle::create($request->all());

        return redirect()->route('admin.salles.index')->with('success', 'Salle créée');
    }

    public function edit(Salle $salle)
    {
        return view('admin.salles.edit', compact('salle'));
    }

    public function update(Request $request, Salle $salle)
    {
        $request->validate([
            'nom' => 'required|string|max:100',
            'capacite' => 'required|integer|min:1',
            'localisation' => 'required|string|max:255',
            'disponible' => 'required|boolean',
            'statut' => 'required|string|in:disponible,reserve,en_maintenance',
        ]);

        $salle->update($request->all());

        return redirect()->route('admin.salles.index')->with('success', 'Salle mise à jour');
    }

    public function destroy(Salle $salle)
    {
        $salle->delete();
        return redirect()->route('admin.salles.index')->with('success', 'Salle supprimée');
    }
}
