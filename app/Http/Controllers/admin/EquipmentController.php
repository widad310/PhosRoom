<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Equipment;
use Illuminate\Http\Request;

class EquipmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Equipment::query();

        // Recherche par nom
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('nom', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%");
        }

        // Filtre par quantité
        if ($request->filled('quantity_filter')) {
            $quantityFilter = $request->quantity_filter;
            switch ($quantityFilter) {
                case '1':
                    $query->where('quantité', 1);
                    break;
                case '2-5':
                    $query->whereBetween('quantité', [2, 5]);
                    break;
                case '5+':
                    $query->where('quantité', '>', 5);
                    break;
            }
        }

        $equipments = $query->orderBy('nom')->get();
        return view('admin.equipments.index', compact('equipments'));
    }

    public function create()
    {
        return view('admin.equipments.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'quantité' => 'nullable|integer|min:0',
        ]);

        Equipment::create($request->all());

        return redirect()->route('admin.equipments.index')->with('success', 'Équipement ajouté avec succès.');
    }

    public function edit(Equipment $equipment)
    {
        return view('admin.equipments.edit', compact('equipment'));
    }

    public function update(Request $request, Equipment $equipment)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'quantité' => 'nullable|integer|min:0',
        ]);

        $equipment->update($request->all());

        return redirect()->route('admin.equipments.index')->with('success', 'Équipement mis à jour avec succès.');
    }

    public function destroy(Equipment $equipment)
    {
        $equipment->delete();

        return redirect()->route('admin.equipments.index')->with('success', 'Équipement supprimé avec succès.');
    }
}
