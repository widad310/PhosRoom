<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Salle;
use App\Models\Equipment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RoomController extends Controller
{
    // Liste des salles avec recherche et pagination
    
        public function index(Request $request)
{
    $search = $request->input('search');
    $statut = $request->input('statut');

    $rooms = Salle::query()
        ->when($search, function($query) use ($search) {
            $query->where('nom', 'like', '%' . $search . '%');
        })
        ->when($statut, function($query) use ($statut) {
            $query->where('statut', $statut);
        })
        ->orderBy('nom')
        ->paginate();

    return view('admin.rooms.index', compact('rooms'));
}

    

    // Formulaire création
    public function create()
    {
        $equipments = Equipment::all();
        return view('admin.rooms.create', compact('equipments'));
    }

    // Enregistrer nouvelle salle avec image
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'capacite' => 'required|integer|min:1',
            'localisation' => 'required|string|max:255',
            'description' => 'nullable|string',
            'statut' => 'required|in:disponible,reserve,en_maintenance',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'equipments' => 'nullable|array',
            'equipments.*' => 'exists:equipments,id',
        ]);

        // Traitement de l'image
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('salles', 'public');
        }

        $salle = Salle::create($validated);

        // Attacher les équipements sélectionnés
        if ($request->has('equipments')) {
            $equipmentsData = [];
            foreach ($request->equipments as $equipmentId) {
                $equipmentsData[$equipmentId] = ['quantité' => 1];
            }
            $salle->equipments()->attach($equipmentsData);
        }

        return redirect()->route('admin.rooms.index')
            ->with('success', 'Salle créée avec succès.');
    }

    // Formulaire édition
    public function edit($id)
    {
        $room = Salle::with('equipments')->findOrFail($id);
        $equipments = Equipment::all();
        return view('admin.rooms.edit', compact('room', 'equipments'));
    }

    // Mettre à jour salle et image
    public function update(Request $request, $id)
    {
        $room = Salle::findOrFail($id);

        $validated = $request->validate([
            'nom' => 'nullable|string|max:255',
            'capacite' => 'nullable|integer|min:1',
            'localisation' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'statut' => 'required|in:disponible,reserve,en_maintenance',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'equipments' => 'nullable|array',
            'equipments.*' => 'exists:equipments,id',
        ]);

        // Traitement de l'image
        if ($request->hasFile('image')) {
            // Supprimer l'ancienne image si elle existe
            if ($room->image && Storage::disk('public')->exists($room->image)) {
                Storage::disk('public')->delete($room->image);
            }
            $validated['image'] = $request->file('image')->store('salles', 'public');
        } else {
            // Conserver l'image existante si aucune nouvelle image n'est uploadée
            $validated['image'] = $room->image;
        }

        $room->update($validated);

        // Mettre à jour les équipements
        if ($request->has('equipments')) {
            $equipmentsData = [];
            foreach ($request->equipments as $equipmentId) {
                $equipmentsData[$equipmentId] = ['quantité' => 1];
            }
            $room->equipments()->sync($equipmentsData);
        } else {
            $room->equipments()->detach();
        }

        return redirect()->route('admin.rooms.index')
            ->with('success', 'Salle mise à jour avec succès.');
    }

    // Supprimer salle
    public function destroy($id)
    {
        $room = Salle::findOrFail($id);

        // Supprimer l'image si elle existe
        if ($room->image && Storage::disk('public')->exists($room->image)) {
            Storage::disk('public')->delete($room->image);
        }

        $room->delete();

        return redirect()->route('admin.rooms.index')
            ->with('success', 'Salle supprimée avec succès.');
    }
}